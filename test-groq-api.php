<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Crypt;

echo "=== TEST DIRECT API GROQ ===\n\n";

// Récupérer un utilisateur avec clé Groq
$user = User::where('ai_provider', 'groq')
    ->whereNotNull('groq_api_key_encrypted')
    ->first();

if (!$user) {
    echo "❌ Aucun utilisateur avec clé Groq trouvé\n";
    exit;
}

echo "Utilisateur: {$user->name} ({$user->email})\n";
echo "Model: {$user->selected_model}\n\n";

try {
    $apiKey = Crypt::decrypt($user->groq_api_key_encrypted);
    echo "Clé API: " . substr($apiKey, 0, 10) . "...\n";
    echo "Longueur: " . strlen($apiKey) . "\n\n";
    
    // Test avec différents modèles
    $models = [
        'llama-3.3-70b-versatile',
        'llama-3.1-70b-versatile',
        'mixtral-8x7b-32768'
    ];
    
    foreach ($models as $model) {
        echo "🧪 Test avec modèle: $model\n";
        
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'Content-Type' => 'application/json',
        ])->timeout(10)->post('https://api.groq.com/openai/v1/chat/completions', [
            'model' => $model,
            'messages' => [
                [
                    'role' => 'user',
                    'content' => 'Bonjour, réponds simplement "test"'
                ]
            ],
            'max_tokens' => 10,
        ]);
        
        echo "   Status: " . $response->status() . "\n";
        echo "   Successful: " . ($response->successful() ? '✅' : '❌') . "\n";
        
        if ($response->successful()) {
            $data = $response->json();
            echo "   Réponse: " . ($data['choices'][0]['message']['content'] ?? 'No content') . "\n";
        } else {
            echo "   Erreur: " . $response->body() . "\n";
        }
        echo "\n";
    }
    
} catch (\Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
}

echo "=== CONCLUSION ===\n";
echo "Si tous les tests échouent avec 'field format is invalid',\n";
echo "vérifiez:\n";
echo "1. La clé API est valide et active\n";
echo "2. Le compte Groq n'est pas suspendu\n";
echo "3. Les quotas ne sont pas dépassés\n";
