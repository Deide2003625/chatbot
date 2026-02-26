<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

echo "=== FINAL FIX - CORRECT HASH ===\n";

$user = User::find(7);
echo "User: {$user->name} ({$user->email})\n";

// CORRECT: Don't hash manually, let the model do it
$password = 'password123';
$user->password = $password; // The model will hash it automatically
$user->email_verified_at = now();
$user->save();

echo "✅ Password saved (auto-hashed by model)\n";

// Test the result
$freshUser = User::find(7);
$isValid = \Illuminate\Support\Facades\Hash::check($password, $freshUser->password);

echo "Hash check: " . ($isValid ? '✅ VALID' : '❌ INVALID') . "\n";

echo "\n🎯 LOGIN DETAILS:\n";
echo "   URL: http://localhost:8000\n";
echo "   Email: {$freshUser->email}\n";
echo "   Password: $password\n";
echo "   Role: {$freshUser->role}\n";

echo "\n✅ MAINTENANT ÇA DOIT FONCTIONNER !\n";
