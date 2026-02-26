<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\ChatbotController;
use App\Models\User;
use Illuminate\Http\Request;

echo "=== TEST CHATBOT AVEC UTILISATEUR RÉEL ===\n\n";

// Récupérer un utilisateur avec clé Groq
$user = User::where('ai_provider', 'groq')
    ->whereNotNull('groq_api_key_encrypted')
    ->first();

if (!$user) {
    echo "❌ Aucun utilisateur avec clé Groq trouvé\n";
    exit;
}

echo "Utilisateur: {$user->name} (ID: {$user->id})\n";
echo "Email: {$user->email}\n";
echo "AI Provider: {$user->ai_provider}\n";
echo "Selected Model: " . ($user->selected_model ?: 'Auto') . "\n\n";

// Simuler une requête chatbot
$controller = new ChatbotController();

$request = new Request([
    'userId' => $user->id,
    'message' => 'Bonjour, comment ça va ?',
    'context' => 'Ceci est un test du chatbot.'
]);

echo "🧪 Test de requête chatbot...\n";
echo "Message: " . $request->message . "\n";
echo "Context: " . $request->context . "\n\n";

try {
    $response = $controller->reply($request);
    echo "✅ SUCCÈS !\n";
    echo "Réponse: " . $response . "\n";
} catch (\Exception $e) {
    echo "❌ ERREUR !\n";
    echo "Message: " . $e->getMessage() . "\n";
    echo "Code: " . $e->getCode() . "\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n";
    
    // Afficher la trace complète
    echo "\n📋 Trace complète:\n";
    echo $e->getTraceAsString() . "\n";
}

echo "\n=== INFORMATIONS UTILISATEUR ===\n";
echo "Clé configurée: " . ($user->groq_api_key_encrypted ? '✅' : '❌') . "\n";
echo "Email vérifié: " . ($user->email_verified_at ? '✅' : '❌') . "\n";
echo "Clé expirée: " . ($user->isApiKeyExpired() ? '❌ OUI' : '✅ NON') . "\n";
echo "Clé expire bientôt: " . ($user->isApiKeyExpiringSoon() ? '⚠️ OUI' : '✅ NON') . "\n";
