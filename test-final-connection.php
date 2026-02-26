<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Http;

echo "=== TEST FINAL CONNEXION CHATBOT ===\n\n";

// Test avec l'URL configurée dans le widget
$chatbotUrl = "http://192.168.100.54:8000/chatbot/reply";

echo "URL testée: $chatbotUrl\n\n";

// Test 1: Vérifier que le serveur répond
echo "🧪 Test 1: Vérification serveur...\n";
try {
    $response = Http::timeout(5)->get("http://192.168.100.54:8000");
    echo "   Status: " . $response->status() . "\n";
    echo "   Serveur accessible: " . ($response->successful() ? '✅' : '❌') . "\n";
} catch (\Exception $e) {
    echo "   ❌ Erreur: " . $e->getMessage() . "\n";
}

echo "\n🧪 Test 2: Requête chatbot...\n";
try {
    $response = Http::withHeaders([
        'Content-Type' => 'application/json',
        'Accept' => 'application/json'
    ])->post($chatbotUrl, [
        'user_id' => 3,
        'query' => 'Test final connexion'
    ]);

    echo "   Status: " . $response->status() . "\n";
    echo "   Success: " . ($response->successful() ? '✅' : '❌') . "\n";
    
    if ($response->successful()) {
        $data = $response->json();
        echo "   Réponse: " . substr($data['answer'] ?? 'Pas de réponse', 0, 100) . "...\n";
    } else {
        echo "   Erreur: " . $response->body() . "\n";
    }
} catch (\Exception $e) {
    echo "   ❌ Exception: " . $e->getMessage() . "\n";
}

echo "\n🎯 CONCLUSION:\n";
echo "Si les tests ci-dessus sont ✅, alors:\n";
echo "1. Le serveur Laravel fonctionne sur http://192.168.100.54:8000\n";
echo "2. L'API chatbot répond correctement\n";
echo "3. Le widget devrait fonctionner dans le navigateur\n";
echo "\nSinon, vérifiez:\n";
echo "- Que le serveur Laravel est bien démarré\n";
echo "- L'URL http://192.168.100.54:8000 est accessible depuis votre navigateur\n";
echo "- Aucun firewall ne bloque la connexion\n";
