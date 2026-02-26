<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

echo "=== UTILISATEURS INSCRITS ===\n";
$users = User::orderBy('created_at', 'desc')->take(5)->get();

foreach ($users as $user) {
    echo "ID: {$user->id} | Nom: {$user->name} | Email: {$user->email} | Role: {$user->role} | Created: {$user->created_at->format('d/m/Y H:i')}\n";
}

echo "\n=== TEST CONNEXION ===\n";
echo "Entrez l'email de la personne qui ne peut pas se connecter: ";
$handle = fopen("php://stdin", "r");
$email = trim(fgets($handle));

$user = User::where('email', $email)->first();

if (!$user) {
    echo "❌ Aucun utilisateur trouvé avec cet email: $email\n";
    exit;
}

echo "✅ Utilisateur trouvé:\n";
echo "   ID: {$user->id}\n";
echo "   Nom: {$user->name}\n";
echo "   Email: {$user->email}\n";
echo "   Role: {$user->role}\n";
echo "   Email vérifié: " . ($user->email_verified_at ? 'OUI (' . $user->email_verified_at->format('d/m/Y H:i') . ')' : 'NON') . "\n";
echo "   Created: {$user->created_at->format('d/m/Y H:i')}\n";

echo "\n=== TEST MOT DE PASSE ===\n";
echo "Entrez le mot de passe à tester: ";
$password = trim(fgets($handle));

if (\Illuminate\Support\Facades\Hash::check($password, $user->password)) {
    echo "✅ Le mot de passe est CORRECT\n";
} else {
    echo "❌ Le mot de passe est INCORRECT\n";
}

echo "\n=== INFORMATIONS DE DÉBOGAGE ===\n";
echo "Password hash: " . substr($user->password, 0, 20) . "...\n";
echo "User status: " . ($user->email_verified_at ? 'Vérifié' : 'Non vérifié') . "\n";
