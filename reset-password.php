<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

echo "=== RÉINITIALISATION MOT DE PASSE ===\n";

echo "Entrez l'email de l'utilisateur: ";
$handle = fopen("php://stdin", "r");
$email = trim(fgets($handle));

$user = User::where('email', $email)->first();

if (!$user) {
    echo " Utilisateur non trouvé: $email\n";
    exit;
}

echo " Utilisateur trouvé: {$user->name}\n";

echo "Entrez le nouveau mot de passe: ";
$newPassword = trim(fgets($handle));

if (strlen($newPassword) < 8) {
    echo " Le mot de passe doit faire au moins 8 caractères\n";
    exit;
}

$user->password = \Illuminate\Support\Facades\Hash::make($newPassword);
$user->save();

echo " Mot de passe réinitialisé avec succès !\n";
echo "   Email: {$user->email}\n";
echo "   Nom: {$user->name}\n";
echo "   Role: {$user->role}\n";
echo "   Vérifié: " . ($user->email_verified_at ? 'OUI' : 'NON') . "\n";

echo "\n🎯 L'utilisateur peut maintenant se connecter avec:\n";
echo "   Email: {$user->email}\n";
echo "   Mot de passe: $newPassword\n";
