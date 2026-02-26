<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

echo "=== TEST EXPIRATION API KEY ===\n";

// Récupérer l'utilisateur connecté (ou le premier utilisateur)
$user = User::find(3); // User ID 3 = Société

if (!$user) {
    echo "Aucun utilisateur trouvé !\n";
    exit;
}

echo "Utilisateur : " . $user->name . " (" . $user->email . ")\n";
echo "Fournisseur : " . ($user->ai_provider ?? 'null') . "\n";
echo "Type clé : " . ($user->api_key_type ?? 'null') . "\n";

if ($user->api_key_expires_at) {
    echo "Date d'expiration : " . $user->api_key_expires_at->format('d/m/Y H:i') . "\n";
    echo "Jours restants : " . $user->getDaysUntilExpiration() . "\n";
    echo "Expire bientôt : " . ($user->isApiKeyExpiringSoon() ? 'OUI' : 'NON') . "\n";
    echo "Déjà expirée : " . ($user->isApiKeyExpired() ? 'OUI' : 'NON') . "\n";
} else {
    echo "❌ Pas de date d'expiration configurée\n";
}

echo "\n=== OPTIONS DE TEST ===\n";
echo "1. Mettre l'expiration à demain\n";
echo "2. Mettre l'expiration à dans 2 jours\n";
echo "3. Mettre l'expiration à hier (expirée)\n";
echo "4. Mettre l'expiration à 1 an (normal)\n";
echo "5. Quitter\n";

echo "\nChoisissez une option (1-5): ";
$handle = fopen("php://stdin", "r");
$choice = trim(fgets($handle));

switch ($choice) {
    case '1':
        $user->api_key_expires_at = now()->addDay();
        echo "✅ Expiration fixée à demain\n";
        break;
    case '2':
        $user->api_key_expires_at = now()->addDays(2);
        echo "✅ Expiration fixée à dans 2 jours\n";
        break;
    case '3':
        $user->api_key_expires_at = now()->subDay();
        echo "✅ Expiration fixée à hier (expirée)\n";
        break;
    case '4':
        $user->api_key_expires_at = now()->addDays(365);
        echo "✅ Expiration fixée à 1 an\n";
        break;
    case '5':
        echo "👋 Au revoir !\n";
        exit;
    default:
        echo "❌ Option invalide\n";
        exit;
}

$user->save();

echo "\n=== RÉSULTAT APRÈS MODIFICATION ===\n";
echo "Date d'expiration : " . $user->api_key_expires_at->format('d/m/Y H:i') . "\n";
echo "Jours restants : " . $user->getDaysUntilExpiration() . "\n";
echo "Expire bientôt : " . ($user->isApiKeyExpiringSoon() ? 'OUI' : 'NON') . "\n";
echo "Déjà expirée : " . ($user->isApiKeyExpired() ? 'OUI' : 'NON') . "\n";

echo "\n🎯 Allez dans votre dashboard pour voir les alertes !\n";
