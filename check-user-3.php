<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

echo "=== VÉRIFICATION UTILISATEUR ID 3 ===\n";

$user = User::find(3);

if (!$user) {
    echo "❌ Utilisateur ID 3 non trouvé\n";
    exit;
}

echo "✅ Utilisateur trouvé:\n";
echo "   Nom: {$user->name}\n";
echo "   Email: {$user->email}\n";
echo "   Role: {$user->role}\n";
echo "   AI Provider: {$user->ai_provider}\n";
echo "   Selected Model: " . ($user->selected_model ?: 'Auto') . "\n";

echo "\n🔑 Clés API:\n";
echo "   Groq: " . ($user->groq_api_key_encrypted ? '✅ Configurée' : '❌ Manquante') . "\n";
echo "   OpenAI: " . ($user->openai_api_key_encrypted ? '✅ Configurée' : '❌ Manquante') . "\n";
echo "   Anthropic: " . ($user->anthropic_api_key_encrypted ? '✅ Configurée' : '❌ Manquante') . "\n";

echo "\n📅 Statut:\n";
echo "   Email vérifié: " . ($user->email_verified_at ? '✅' : '❌') . "\n";
echo "   Clé expirée: " . ($user->isApiKeyExpired() ? '❌ OUI' : '✅ NON') . "\n";
echo "   Expire bientôt: " . ($user->isApiKeyExpiringSoon() ? '⚠️ OUI' : '✅ NON') . "\n";

if ($user->api_key_expires_at) {
    echo "   Date expiration: " . $user->api_key_expires_at->format('d/m/Y') . "\n";
}

echo "\n🎯 CONCLUSION:\n";
if ($user->ai_provider === 'groq' && $user->groq_api_key_encrypted) {
    echo "✅ L'utilisateur 3 peut utiliser le chatbot avec Groq\n";
} elseif ($user->ai_provider === 'openai' && $user->openai_api_key_encrypted) {
    echo "✅ L'utilisateur 3 peut utiliser le chatbot avec OpenAI\n";
} elseif ($user->ai_provider === 'anthropic' && $user->anthropic_api_key_encrypted) {
    echo "✅ L'utilisateur 3 peut utiliser le chatbot avec Anthropic\n";
} else {
    echo "❌ L'utilisateur 3 n'a pas de clé API configurée pour son fournisseur\n";
    echo "   Provider: {$user->ai_provider}\n";
    echo "   Solution: Configurer une clé API dans le dashboard\n";
}
