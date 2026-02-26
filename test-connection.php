<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

echo "=== TEST COMPLET DE CONNEXION ===\n\n";

echo "1. TEST DIRECT HASH:\n";
$testPassword = 'test123';
$hashed = Hash::make($testPassword);
echo "   Password original: $testPassword\n";
echo "   Password hashé: " . substr($hashed, 0, 30) . "...\n";
echo "   Vérification: " . (Hash::check($testPassword, $hashed) ? '✅ OK' : '❌ FAIL') . "\n\n";

echo "2. UTILISATEURS DISPONIBLES:\n";
$users = User::all();
foreach ($users as $user) {
    echo "   ID: {$user->id} | {$user->name} | {$user->email} | Role: {$user->role}\n";
}

echo "\n3. TEST CONNEXION UTILISATEUR:\n";
echo "   Entrez l'email: ";
$handle = fopen("php://stdin", "r");
$email = trim(fgets($handle));

$user = User::where('email', $email)->first();
if (!$user) {
    echo "   ❌ Utilisateur non trouvé\n";
    exit;
}

echo "   Entrez le mot de passe: ";
$password = trim(fgets($handle));

echo "\n   --- DÉTAILS UTILISATEUR ---\n";
echo "   ID: {$user->id}\n";
echo "   Nom: {$user->name}\n";
echo "   Email: {$user->email}\n";
echo "   Role: {$user->role}\n";
echo "   Email vérifié: " . ($user->email_verified_at ? 'OUI' : 'NON') . "\n";
echo "   Password hash: " . substr($user->password, 0, 30) . "...\n";

echo "\n   --- TESTS ---\n";
echo "   Test Hash::check(): " . (Hash::check($password, $user->password) ? '✅ CORRECT' : '❌ INCORRECT') . "\n";

// Test avec la méthode Laravel Auth
echo "\n4. TEST LARAVEL AUTH:\n";
$credentials = [
    'email' => $email,
    'password' => $password
];

echo "   Credentials: " . json_encode($credentials) . "\n";

// Simuler la tentative de connexion
if (Auth::attempt($credentials)) {
    echo "   ✅ Auth::attempt() RÉUSSI\n";
    $authUser = Auth::user();
    echo "   Utilisateur auth: {$authUser->name} ({$authUser->role})\n";
    
    // Test redirection
    $redirect = $authUser->role === 'admin' ? 'admin.dashboard' : 'client.dashboard';
    echo "   Redirection vers: $redirect\n";
} else {
    echo "   ❌ Auth::attempt() ÉCHOUÉ\n";
    
    // Debug pourquoi ça échoue
    echo "\n   --- DEBUG ÉCHEC ---\n";
    $testUser = User::where('email', $email)->first();
    if ($testUser) {
        echo "   Utilisateur trouvé: OUI\n";
        echo "   Password match: " . (Hash::check($password, $testUser->password) ? 'OUI' : 'NON') . "\n";
        echo "   Email vérifié: " . ($testUser->email_verified_at ? 'OUI' : 'NON') . "\n";
    } else {
        echo "   Utilisateur trouvé: NON\n";
    }
}

echo "\n5. TEST CRÉATION NOUVEAU PASSWORD:\n";
echo "   Voulez-vous créer un nouveau mot de passe pour cet utilisateur? (y/n): ";
$choice = trim(fgets($handle));

if (strtolower($choice) === 'y') {
    echo "   Entrez le nouveau mot de passe: ";
    $newPassword = trim(fgets($handle));
    
    $user->password = Hash::make($newPassword);
    $user->save();
    
    echo "   ✅ Nouveau mot de passe enregistré\n";
    echo "   Test du nouveau mot de passe: " . (Hash::check($newPassword, $user->password) ? '✅ OK' : '❌ FAIL') . "\n";
}
