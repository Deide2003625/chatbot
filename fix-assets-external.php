<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== DIAGNOSTIC ASSETS EXTERNES ===\n\n";

echo "1. CONFIGURATION ACTUELLE:\n";
echo "   APP_URL: " . config('app.url') . "\n";
echo "   ASSET_URL: " . (config('app.asset_url') ?: 'Non défini') . "\n";

echo "\n2. URLS GÉNÉRÉES PAR VITE:\n";
// Simuler ce que @vite génère
$viteUrl = config('app.url') . '/build/assets/app.css';
echo "   CSS: $viteUrl\n";

echo "\n3. TEST D'ACCÈS AUX ASSETS:\n";
$cssPath = public_path('build/assets/app.css');
if (file_exists($cssPath)) {
    echo "   ✅ Fichier CSS existe: $cssPath\n";
} else {
    echo "   ❌ Fichier CSS manquant: $cssPath\n";
    
    // Chercher les fichiers CSS disponibles
    $buildDir = public_path('build');
    if (is_dir($buildDir)) {
        echo "   📁 Fichiers dans build/:\n";
        $files = glob($buildDir . '/**/*.css');
        foreach ($files as $file) {
            echo "      - " . basename($file) . "\n";
        }
    }
}

echo "\n4. SOLUTIONS POSSIBLES:\n";
echo "   Option 1: Utiliser ASSET_URL dans .env\n";
echo "   Option 2: URLs absolues dans les vues\n";
echo "   Option 3: CORS pour les assets\n";

echo "\n5. TEST CORS ACTUEL:\n";
echo "   Middleware CORS actif: " . (class_exists('App\Http\Middleware\Cors') ? '✅' : '❌') . "\n";

echo "\n🎯 RECOMMANDATION:\n";
echo "Ajoutez dans votre .env:\n";
echo "ASSET_URL=http://192.168.100.54:8000\n";
echo "\nPuis lancez: php artisan config:clear\n";
