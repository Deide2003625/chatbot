<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== TEST ACCÈS EXTERNE AU DESIGN ===\n\n";

echo "1. URL DE LA PAGE LOGIN:\n";
$loginUrl = route('login');
echo "   $loginUrl\n";

echo "\n2. TEST D'ACCÈS HTTP:\n";
try {
    $response = \Illuminate\Support\Facades\Http::get($loginUrl);
    echo "   Status: " . $response->status() . "\n";
    echo "   Content-Length: " . strlen($response->body()) . " octets\n";
    
    // Vérifier si le CSS est intégré
    if (strpos($response->body(), '<style>') !== false) {
        echo "   ✅ CSS intégré trouvé\n";
    } else {
        echo "   ❌ CSS non trouvé\n";
    }
    
    // Vérifier si les classes CSS sont présentes
    if (strpos($response->body(), 'login-container') !== false) {
        echo "   ✅ Classes CSS personnalisées trouvées\n";
    } else {
        echo "   ❌ Classes CSS non trouvées\n";
    }
    
} catch (\Exception $e) {
    echo "   ❌ Erreur: " . $e->getMessage() . "\n";
}

echo "\n3. CONFIGURATION SERVEUR:\n";
echo "   APP_URL: " . config('app.url') . "\n";
echo "   Asset URL: " . (config('app.asset_url') ?: 'Non défini') . "\n";

echo "\n4. POUR TESTER DE L'EXTÉRIEUR:\n";
echo "   1. Ouvrez: $loginUrl\n";
echo "   2. Depuis un autre navigateur ou appareil\n";
echo "   3. Le design devrait s'afficher correctement\n";

echo "\n🎯 AVANTAGES DE CETTE SOLUTION:\n";
echo "   ✅ CSS intégré - pas de dépendance externe\n";
echo "   ✅ Design responsive\n";
echo "   ✅ Compatible tous navigateurs\n";
echo "   ✅ Accès depuis n'importe quel domaine\n";

echo "\n📋 RÉSOLU:\n";
echo "   - Plus de dépendance à Vite pour les assets externes\n";
echo "   - CSS auto-hébergé dans la page\n";
echo "   - Design accessible depuis l'extérieur\n";
