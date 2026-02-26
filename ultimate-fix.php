<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

echo "=== ULTIMATE FIX ===\n\n";

// 1. Test direct SQL update (bypass model)
echo "1. DIRECT SQL UPDATE:\n";
$email = 'user@example.com';
$password = 'test123';
$hashedPassword = Hash::make($password);

$updated = DB::table('users')
    ->where('email', $email)
    ->update([
        'password' => $hashedPassword,
        'email_verified_at' => now()
    ]);

echo "   Updated rows: $updated\n";

// 2. Verify with direct query
echo "\n2. VERIFY WITH DIRECT QUERY:\n";
$user = DB::table('users')->where('email', $email)->first();
echo "   User found: " . ($user ? 'YES' : 'NO') . "\n";
if ($user) {
    echo "   Email: {$user->email}\n";
    echo "   Role: {$user->role}\n";
    echo "   Hash: " . substr($user->password, 0, 30) . "...\n";
    
    $check = Hash::check($password, $user->password);
    echo "   Hash check: " . ($check ? '✅ VALID' : '❌ INVALID') . "\n";
}

// 3. Test Laravel Auth with fresh credentials
echo "\n3. TEST LARAVEL AUTH:\n";
try {
    $credentials = ['email' => $email, 'password' => $password];
    
    // Create a new request-like array
    $attempt = \Illuminate\Support\Facades\Auth::attempt($credentials);
    echo "   Auth::attempt(): " . ($attempt ? '✅ SUCCESS' : '❌ FAILED') . "\n";
    
    if ($attempt) {
        $authUser = \Illuminate\Support\Facades\Auth::user();
        echo "   Auth user: {$authUser->name} ({$authUser->role})\n";
        \Illuminate\Support\Facades\Auth::logout();
    }
} catch (Exception $e) {
    echo "   Error: " . $e->getMessage() . "\n";
}

echo "\n4. LOGIN DETAILS:\n";
echo "   URL: http://localhost:8000\n";
echo "   Email: $email\n";
echo "   Password: $password\n";

echo "\n5. DEBUG INFO:\n";
echo "   Laravel version: " . app()->version() . "\n";
echo "   Database: " . DB::connection()->getDatabaseName() . "\n";
echo "   Hash driver: " . config('hashing.driver') . "\n";
