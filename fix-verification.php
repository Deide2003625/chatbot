<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

echo "=== CORRECTION EMAIL VERIFICATION ===\n";

$users = User::whereNull('email_verified_at')->get();

if ($users->isEmpty()) {
    echo "✅ Tous les utilisateurs ont déjà leur email vérifié\n";
    exit;
}

echo "Utilisateurs à corriger: " . $users->count() . "\n\n";

foreach ($users as $user) {
    echo "Correction de: {$user->name} ({$user->email})\n";
    $user->email_verified_at = now();
    $user->save();
}

echo "\n✅ Correction terminée !\n";

echo "\n=== VÉRIFICATION ===\n";
$allUsers = User::all();
foreach ($allUsers as $user) {
    $status = $user->email_verified_at ? '✅ Vérifié' : '❌ Non vérifié';
    echo "   {$user->email} | {$status}\n";
}
