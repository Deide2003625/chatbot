<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\ChatbotController;
use App\Models\User;
use Illuminate\Http\Request;

echo "=== TEST DIRECT CHATBOT REPLY ===\n\n";

// Récupérer un utilisateur avec clé Groq
$user = User::where('ai_provider', 'groq')
    ->whereNotNull('groq_api_key_encrypted')
    ->first();

if (!$user) {
    echo "❌ Aucun utilisateur avec clé Groq trouvé\n";
    exit;
}

echo "Utilisateur: {$user->name} (ID: {$user->id})\n";
echo "AI Provider: {$user->ai_provider}\n";
echo "Selected Model: " . ($user->selected_model ?: 'Auto') . "\n\n";

// Créer une requête exactement comme le widget l'envoie
$request = new Request([
    'user_id' => $user->id,
    'query' => 'Bonjour, test simple'
]);

echo "🧪 Requête exacte comme le widget:\n";
echo "user_id: " . $request->input('user_id') . "\n";
echo "query: " . $request->input('query') . "\n\n";

$controller = new ChatbotController();

try {
    // Capturer la réponse
    $response = $controller->reply($request);
    
    echo "✅ Réponse du contrôleur:\n";
    if ($response instanceof \Illuminate\Http\JsonResponse) {
        echo "Status: " . $response->getStatusCode() . "\n";
        echo "Content-Type: " . $response->headers->get('Content-Type') . "\n";
        echo "Body: " . $response->getContent() . "\n";
    } else {
        echo "Response: " . $response . "\n";
    }
    
} catch (\Exception $e) {
    echo "❌ ERREUR CAPTURÉE:\n";
    echo "Message: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n";
    
    // Afficher les logs récents
    echo "\n📋 Logs récents:\n";
    $logFile = storage_path('logs/laravel.log');
    if (file_exists($logFile)) {
        $logs = file_get_contents($logFile);
        $recentLogs = substr($logs, -2000); // Derniers 2000 caractères
        echo $recentLogs . "\n";
    }
}
