<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

echo "=== DIAGNOSTIC CONNEXION ===\n\n";

// 1. Vérifier tous les utilisateurs
echo "1. TOUS LES UTILISATEURS:\n";
$users = User::all();
foreach ($users as $user) {
    $status = $user->email_verified_at ? '✅ Vérifié' : '❌ Non vérifié';
    echo "   ID: {$user->id} | {$user->name} | {$user->email} | Role: {$user->role} | {$status}\n";
}

echo "\n2. TEST DE CONNEXION:\n";

// Simuler une tentative de connexion
echo "   Entrez l'email à tester: ";
$handle = fopen("php://stdin", "r");
$email = trim(fgets($handle));

$user = User::where('email', $email)->first();

if (!$user) {
    echo "   ❌ ERREUR: Utilisateur '$email' non trouvé dans la base de données\n";
    echo "\n   Emails disponibles:\n";
    foreach ($users as $u) {
        echo "      - {$u->email}\n";
    }
    exit;
}

echo "   ✅ Utilisateur trouvé: {$user->name} (ID: {$user->id})\n";
echo "   📧 Email: {$user->email}\n";
echo "   👤 Role: {$user->role}\n";
echo "   🔐 Vérifié: " . ($user->email_verified_at ? 'OUI' : 'NON') . "\n";

echo "\n3. TEST MOT DE PASSE:\n";
echo "   Entrez le mot de passe: ";
$password = trim(fgets($handle));

if (\Illuminate\Support\Facades\Hash::check($password, $user->password)) {
    echo "   ✅ MOT DE PASSE CORRECT\n";
    
    echo "\n4. SIMULATION REDIRECTION:\n";
    if ($user->role === 'admin') {
        echo "   → Redirection vers: /admin/dashboard\n";
    } elseif ($user->role === 'client') {
        echo "   → Redirection vers: /client/dashboard\n";
    } else {
        echo "   → Erreur: Rôle non reconnu '{$user->role}'\n";
    }
} else {
    echo "   ❌ MOT DE PASSE INCORRECT\n";
    echo "\n   💡 Solutions possibles:\n";
    echo "      - Vérifier la casse (majuscules/minuscules)\n";
    echo "      - Vérifier les espaces avant/après\n";
    echo "      - Demander à l'utilisateur de réinitialiser son mot de passe\n";
}

echo "\n=== INFORMATIONS SYSTÈME ===\n";
echo "   URL Login: " . route('login') . "\n";
echo "   URL Register: " . route('register') . "\n";
echo "   Middleware 'auth': " . (class_exists(\App\Http\Middleware\Authenticate::class) ? '✅' : '❌') . "\n";
echo "   Middleware 'client': " . (class_exists(\App\Http\Middleware\ClientMiddleware::class) ? '✅' : '❌') . "\n";
