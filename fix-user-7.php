<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "=== FIX USER ID 7 ===\n";

$user = User::find(7);
if (!$user) {
    echo "❌ User ID 7 not found\n";
    exit;
}

echo "✅ User found: {$user->name} ({$user->email})\n";

$newPassword = 'password123'; // Simple password for testing
$user->password = Hash::make($newPassword);
$user->email_verified_at = now();
$user->save();

echo "✅ Password reset!\n";
echo "   Email: {$user->email}\n";
echo "   New Password: $newPassword\n";
echo "   Role: {$user->role}\n";

echo "\n🔍 Test hash: " . (Hash::check($newPassword, $user->password) ? '✅ VALID' : '❌ INVALID') . "\n";

echo "\n🎯 TRY LOGIN NOW:\n";
echo "   URL: http://localhost:8000\n";
echo "   Email: {$user->email}\n";
echo "   Password: $newPassword\n";
