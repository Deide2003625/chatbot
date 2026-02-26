<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Crypt;

echo "=== DEBUG CLÉ API GROQ ===\n\n";

echo "1. UTILISATEURS AVEC CLÉ GROQ:\n";
$users = User::whereNotNull('groq_api_key_encrypted')->get();

foreach ($users as $user) {
    echo "\nUtilisateur: {$user->name} (ID: {$user->id})\n";
    echo "Email: {$user->email}\n";
    echo "AI Provider: {$user->ai_provider}\n";
    echo "Selected Model: {$user->selected_model}\n";
    
    if ($user->groq_api_key_encrypted) {
        try {
            $decryptedKey = Crypt::decrypt($user->groq_api_key_encrypted);
            echo "Clé déchiffrée: " . substr($decryptedKey, 0, 10) . "...\n";
            echo "Longueur clé: " . strlen($decryptedKey) . " caractères\n";
            echo "Format valide: " . (preg_match('/^gsk_/', $decryptedKey) ? '✅' : '❌') . "\n";
            echo "Commence par gsk_: " . (str_starts_with($decryptedKey, 'gsk_') ? '✅' : '❌') . "\n";
            
            // Test format Groq
            if (strlen($decryptedKey) < 20) {
                echo "⚠️  ATTENTION: La clé semble trop courte\n";
            }
            if (!preg_match('/^[a-zA-Z0-9_]+$/', $decryptedKey)) {
                echo "⚠️  ATTENTION: La clé contient des caractères invalides\n";
            }
            
        } catch (\Exception $e) {
            echo "❌ Erreur déchiffrement: " . $e->getMessage() . "\n";
        }
    } else {
        echo "❌ Pas de clé chiffrée trouvée\n";
    }
}

echo "\n2. FORMAT ATTENDU CLÉ GROQ:\n";
echo "   - Doit commencer par: gsk_\n";
echo "   - Longueur: ~56 caractères\n";
echo "   - Exemple: gsk_xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx\n";

echo "\n3. TEST API GROQ (si clé valide):\n";
echo "   Pour tester: utilisez une clé valide et testez via le chatbot\n";

echo "\n4. SOLUTIONS POSSIBLES:\n";
echo "   - Vérifier que la clé commence bien par 'gsk_'\n";
echo "   - S'assurer qu'il n'y a pas d'espaces avant/après\n";
echo "   - Regénérer une nouvelle clé depuis le dashboard Groq\n";
