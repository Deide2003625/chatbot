<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

echo "=== VÉRIFICATION UTILISATEUR ID 10 ===\n";

$user = User::find(10);

if (!$user) {
    echo "❌ Utilisateur ID 10 non trouvé\n";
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

echo "\n📚 Base de connaissances:\n";
$knowledgeCount = $user->knowledgeBases()->count();
echo "   Entrées: $knowledgeCount\n";

if ($knowledgeCount > 0) {
    echo "   Contenu disponible pour le chatbot: ✅\n";
} else {
    echo "   ⚠️  Aucune connaissance - le chatbot répondra avec un message par défaut\n";
}

echo "\n🎯 CONCLUSION:\n";
if ($user->ai_provider && $user->{$user->ai_provider . '_api_key_encrypted'}) {
    echo "✅ L'utilisateur 10 peut utiliser le chatbot\n";
    echo "   Provider: {$user->ai_provider}\n";
    echo "   Connaissances: " . ($knowledgeCount > 0 ? 'Disponibles' : 'À ajouter') . "\n";
} else {
    echo "❌ L'utilisateur 10 doit configurer une clé API\n";
    echo "   Solution: Aller dans le dashboard client et ajouter une clé API\n";
}
