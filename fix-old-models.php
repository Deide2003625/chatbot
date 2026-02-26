<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

echo "=== CORRECTION MODÈLES OBSOLÈTES ===\n\n";

// Modèles obsolètes Groq
$obsoleteModels = [
    'llama-3.1-70b-versatile',
    'mixtral-8x7b-32768',
    'llama-3.1-8b-instant',
    'gemma-7b-it'
];

$usersUpdated = 0;

foreach ($obsoleteModels as $obsoleteModel) {
    $users = User::where('selected_model', $obsoleteModel)->get();
    
    foreach ($users as $user) {
        echo "Utilisateur: {$user->name} ({$user->email})\n";
        echo "   Ancien modèle: {$user->selected_model}\n";
        
        // Mettre à jour vers le modèle par défaut
        $user->selected_model = 'llama-3.3-70b-versatile';
        $user->save();
        
        echo "   ✅ Mis à jour vers: {$user->selected_model}\n\n";
        $usersUpdated++;
    }
}

echo "=== RÉSULTAT ===\n";
echo "Utilisateurs mis à jour: $usersUpdated\n";

if ($usersUpdated > 0) {
    echo "\n✅ Tous les utilisateurs avec modèles obsolètes ont été corrigés\n";
    echo "   Nouveau modèle par défaut: llama-3.3-70b-versatile\n";
} else {
    echo "\n✅ Aucun utilisateur avec modèle obsolète trouvé\n";
}

echo "\n=== MODÈLES GROQ VALIDES ===\n";
echo "✅ llama-3.3-70b-versatile (Recommandé)\n";
echo "✅ llama-3.1-8b-instant (si disponible)\n";
echo "❌ llama-3.1-70b-versatile (Obsolète)\n";
echo "❌ mixtral-8x7b-32768 (Obsolète)\n";
