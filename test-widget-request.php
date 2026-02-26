<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

echo "=== TEST REQUÊTE WIDGET EXACTE ===\n\n";

// Simuler exactement la requête du widget
$url = 'http://192.168.100.54:8000/chatbot/reply';
$payload = [
    'user_id' => 3,
    'query' => 'Bonjour, test depuis widget'
];

echo "URL: $url\n";
echo "Payload: " . json_encode($payload) . "\n\n";

echo "🧪 Envoi de la requête HTTP exacte comme le widget...\n";

try {
    $response = Http::withHeaders([
        'Content-Type' => 'application/json',
        'Accept' => 'application/json'
    ])->post($url, $payload);

    echo "✅ Réponse reçue:\n";
    echo "Status: " . $response->status() . "\n";
    echo "Headers: " . json_encode($response->headers()) . "\n";
    echo "Body: " . $response->body() . "\n";

    if ($response->successful()) {
        $data = $response->json();
        echo "\n📝 Réponse parsée:\n";
        echo "Status: " . ($data['status'] ?? 'N/A') . "\n";
        echo "Answer: " . ($data['answer'] ?? 'N/A') . "\n";
    } else {
        echo "\n❌ Erreur HTTP: " . $response->status() . "\n";
    }

} catch (\Exception $e) {
    echo "❌ Exception: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n";
}

echo "\n=== VÉRIFICATION SERVEUR ===\n";
echo "Serveur Laravel actif: " . (app()->runningInConsole() ? '❌ Console' : '✅ Web') . "\n";
echo "URL base: " . config('app.url') . "\n";
