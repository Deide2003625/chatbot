<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

$user = User::find(3);

echo 'User ID 3: ' . $user->name . ' (' . $user->email . ')' . PHP_EOL;
echo 'Has Groq Key: ' . (!empty($user->groq_api_key_encrypted) ? 'YES' : 'NO') . PHP_EOL;
echo 'AI Provider: ' . ($user->ai_provider ?? 'null') . PHP_EOL;
echo 'Groq Key Masked: ' . ($user->groq_api_key ?? 'null') . PHP_EOL;

if ($user->groq_api_key_encrypted) {
    try {
        $decrypted = Illuminate\Support\Facades\Crypt::decrypt($user->groq_api_key_encrypted);
        echo 'Groq Key Decrypted: ' . substr($decrypted, 0, 20) . '...' . PHP_EOL;
    } catch (Exception $e) {
        echo 'ERROR decrypting: ' . $e->getMessage() . PHP_EOL;
    }
}
