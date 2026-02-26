<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "=== QUICK FIX - RÉINITIALISATION MOT DE PASSE ===\n\n";

echo "Liste des utilisateurs:\n";
$users = User::all();
foreach ($users as $user) {
    echo "   {$user->id} - {$user->name} - {$user->email}\n";
}

echo "\nEntrez l'ID de l'utilisateur à réinitialiser: ";
$handle = fopen("php://stdin", "r");
$userId = trim(fgets($handle));

$user = User::find($userId);
if (!$user) {
    echo "❌ Utilisateur ID $userId non trouvé\n";
    exit;
}

echo "Utilisateur trouvé: {$user->name} ({$user->email})\n";

echo "Entrez le nouveau mot de passe (min 8 caractères): ";
$newPassword = trim(fgets($handle));

if (strlen($newPassword) < 8) {
    echo "❌ Mot de passe trop court\n";
    exit;
}

// Réinitialiser le mot de passe
$user->password = Hash::make($newPassword);
$user->email_verified_at = now(); // S'assurer que l'email est vérifié
$user->save();

echo "✅ Mot de passe réinitialisé avec succès!\n";
echo "   Email: {$user->email}\n";
echo "   Nouveau mot de passe: $newPassword\n";
echo "   Role: {$user->role}\n";

echo "\n🎯 TESTEZ MAINTENANT LA CONNEXION:\n";
echo "   1. Allez sur: http://localhost:8000\n";
echo "   2. Email: {$user->email}\n";
echo "   3. Mot de passe: $newPassword\n";

// Test immédiat du hash
echo "\n🔍 Vérification du hash:\n";
echo "   Hash check: " . (Hash::check($newPassword, $user->password) ? '✅ VALID' : '❌ INVALID') . "\n";
