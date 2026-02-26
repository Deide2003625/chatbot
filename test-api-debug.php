<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Test direct de la base de données
use App\Models\User;

echo "=== DEBUG API KEY ===\n";

// Récupérer le premier utilisateur
$user = User::first();

if ($user) {
    echo "User ID: " . $user->id . "\n";
    echo "AI Provider: " . ($user->ai_provider ?? 'null') . "\n";
    echo "Groq Key (masked): " . ($user->groq_api_key ?? 'null') . "\n";
    echo "Groq Key Encrypted: " . (!empty($user->groq_api_key_encrypted) ? 'YES' : 'NO') . "\n";
    echo "OpenAI Key (masked): " . ($user->openai_api_key ?? 'null') . "\n";
    echo "OpenAI Key Encrypted: " . (!empty($user->openai_api_key_encrypted) ? 'YES' : 'NO') . "\n";
    echo "Anthropic Key (masked): " . ($user->anthropic_api_key ?? 'null') . "\n";
    echo "Anthropic Key Encrypted: " . (!empty($user->anthropic_api_key_encrypted) ? 'YES' : 'NO') . "\n";
    echo "Selected Model: " . ($user->selected_model ?? 'null') . "\n";
    
    // Test de déchiffrement
    if ($user->groq_api_key_encrypted) {
        try {
            $decrypted = Illuminate\Support\Facades\Crypt::decrypt($user->groq_api_key_encrypted);
            echo "Groq Key Decrypted: " . substr($decrypted, 0, 10) . "...\n";
        } catch (Exception $e) {
            echo "ERROR decrypting Groq key: " . $e->getMessage() . "\n";
        }
    }
} else {
    echo "No user found in database!\n";
}

echo "\n=== END DEBUG ===\n";
