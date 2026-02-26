<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\KnowledgeBase;
use App\Models\User;

echo "=== TEST UPLOAD CONNAISSANCE ===\n\n";

// Vérifier l'utilisateur 10
$user = User::find(10);
if (!$user) {
    echo "❌ Utilisateur 10 non trouvé\n";
    exit;
}

echo "✅ Utilisateur: {$user->name} ({$user->email})\n\n";

// Créer une entrée de test pour vérifier que l'insertion fonctionne
try {
    $knowledge = KnowledgeBase::create([
        'user_id' => 10,
        'content' => 'Ceci est un test de contenu pour la base de connaissances',
        'filename' => 'test.txt',
        'filepath' => 'knowledge_files/test.txt',
        'source' => 'Test manuel'
    ]);
    
    echo "✅ Insertion réussie !\n";
    echo "   ID: {$knowledge->id}\n";
    echo "   Content: " . substr($knowledge->content, 0, 50) . "...\n";
    echo "   Filename: {$knowledge->filename}\n";
    echo "   Created: {$knowledge->created_at}\n";
    
} catch (\Exception $e) {
    echo "❌ Erreur lors de l'insertion: " . $e->getMessage() . "\n";
    echo "   Code: " . $e->getCode() . "\n";
}

echo "\n📋 Base de connaissances actuelle:\n";
$knowledges = KnowledgeBase::where('user_id', 10)->get();
foreach ($knowledges as $k) {
    echo "   {$k->id} - {$k->filename} - " . substr($k->content, 0, 30) . "...\n";
}

echo "\n🎯 L'upload devrait maintenant fonctionner !\n";
