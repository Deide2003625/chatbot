<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

echo "=== TOUS LES UTILISATEURS ===\n";

$users = User::all();

foreach ($users as $user) {
    echo "\n--- User ID: " . $user->id . " ---\n";
    echo "Name: " . $user->name . "\n";
    echo "Email: " . $user->email . "\n";
    echo "AI Provider: " . ($user->ai_provider ?? 'null') . "\n";
    echo "Has Groq Key: " . (!empty($user->groq_api_key_encrypted) ? 'YES' : 'NO') . "\n";
    echo "Has OpenAI Key: " . (!empty($user->openai_api_key_encrypted) ? 'YES' : 'NO') . "\n";
    echo "Has Anthropic Key: " . (!empty($user->anthropic_api_key_encrypted) ? 'YES' : 'NO') . "\n";
    echo "Selected Model: " . ($user->selected_model ?? 'null') . "\n";
}

echo "\n=== FIN ===\n";
