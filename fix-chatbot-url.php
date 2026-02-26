<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== DÉTECTION AUTOMATIQUE URL SERVEUR ===\n\n";

// Détecter l'URL du serveur actuel
$serverUrl = config('app.url');
$host = $_SERVER['HTTP_HOST'] ?? '127.0.0.1:8000';
$scheme = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';

echo "URL config: $serverUrl\n";
echo "Host détecté: $host\n";
echo "Scheme: $scheme\n";

$detectedUrl = "$scheme://$host";
echo "URL détectée: $detectedUrl\n\n";

// Mettre à jour le widget avec l'URL détectée
$widgetPath = public_path('chatbot/chatbot-widget.js');
$widgetContent = file_get_contents($widgetPath);

// Remplacer l'URL dans le widget
$oldUrl = 'const CHATBOT_URL = "http://127.0.0.1:8000/chatbot/reply";';
$newUrl = 'const CHATBOT_URL = "' . $detectedUrl . '/chatbot/reply";';

if (strpos($widgetContent, $oldUrl) !== false) {
    $widgetContent = str_replace($oldUrl, $newUrl, file_put_contents($widgetPath, str_replace($oldUrl, $newUrl, $widgetContent)));
    echo "✅ URL du widget mise à jour: $newUrl\n";
} else {
    echo "⚠️  URL du widget déjà différente ou non trouvée\n";
}

// Mettre à jour la page de login
$loginPath = resource_path('views/auth/login.blade.php');
$loginContent = file_get_contents($loginPath);

$oldLoginUrl = 'script.src = "http://127.0.0.1:8000/chatbot/chatbot-widget.js";';
$newLoginUrl = 'script.src = "' . $detectedUrl . '/chatbot/chatbot-widget.js";';

if (strpos($loginContent, $oldLoginUrl) !== false) {
    file_put_contents($loginPath, str_replace($oldLoginUrl, $newLoginUrl, $loginContent));
    echo "✅ URL de la page login mise à jour: $newLoginUrl\n";
} else {
    echo "⚠️  URL de la page login déjà différente ou non trouvée\n";
}

echo "\n🎯 URLs configurées:\n";
echo "- Widget: $detectedUrl/chatbot/reply\n";
echo "- Script: $detectedUrl/chatbot/chatbot-widget.js\n";

echo "\n✅ Configuration terminée ! Le chatbot devrait maintenant fonctionner.\n";
