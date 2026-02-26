<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "=== DEBUG HASH ISSUE ===\n";

$user = User::find(7);
echo "User: {$user->name}\n";
echo "Current hash: " . substr($user->password, 0, 50) . "...\n";

$password = 'password123';
echo "Testing password: $password\n";

// Test 1: Hash::check
$result1 = Hash::check($password, $user->password);
echo "Hash::check(): " . ($result1 ? '✅ TRUE' : '❌ FALSE') . "\n";

// Test 2: Create new hash and test
$newHash = Hash::make($password);
echo "New hash: " . substr($newHash, 0, 50) . "...\n";

$result2 = Hash::check($password, $newHash);
echo "Hash::check() with new hash: " . ($result2 ? '✅ TRUE' : '❌ FALSE') . "\n";

// Test 3: Update and test immediately
$user->password = $newHash;
$user->save();

// Re-fetch to test
$freshUser = User::find(7);
$result3 = Hash::check($password, $freshUser->password);
echo "Hash::check() after save: " . ($result3 ? '✅ TRUE' : '❌ FALSE') . "\n";

echo "\n🎯 FINAL TEST:\n";
echo "   Email: {$freshUser->email}\n";
echo "   Password: $password\n";
echo "   Hash valid: " . ($result3 ? 'YES' : 'NO') . "\n";
