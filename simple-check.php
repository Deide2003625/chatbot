<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

echo "Users count: " . User::count() . "\n";
User::all()->each(function($u) { 
    echo $u->id . ' - ' . $u->name . ' - ' . $u->email . "\n"; 
});
