<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Test de validation
echo "=== TEST VALIDATION ===\n";

$testKey = 'gsk_abc123def456ghi789jkl012mno345pqr678stu901vwx234yz';

echo "Test Key: " . $testKey . "\n";
echo "Length: " . strlen($testKey) . "\n";

// Test regex Groq
$pattern = '/^gsk_[a-zA-Z0-9_-]+$/';
if (preg_match($pattern, $testKey)) {
    echo "✅ Regex Groq: VALID\n";
} else {
    echo "❌ Regex Groq: INVALID\n";
}

// Test regex OpenAI
$pattern2 = '/^sk-[a-zA-Z0-9_-]+$/';
if (preg_match($pattern2, 'sk-abc123def456')) {
    echo "✅ Regex OpenAI: VALID\n";
} else {
    echo "❌ Regex OpenAI: INVALID\n";
}

// Test regex Anthropic
$pattern3 = '/^sk-ant-[a-zA-Z0-9_-]+$/';
if (preg_match($pattern3, 'sk-ant-abc123def456')) {
    echo "✅ Regex Anthropic: VALID\n";
} else {
    echo "❌ Regex Anthropic: INVALID\n";
}

echo "\n=== FIN TEST ===\n";
