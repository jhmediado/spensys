<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Services\BrevoMailer;

try {
    $brevoMailer = new BrevoMailer();
    
    $result = $brevoMailer->send(
        'spensys2025@gmail.com',
        'Email Verification Test',
        '<h1>Email Verification Fixed!</h1><p>Your email verification system is now working properly. Registration emails will be sent to this address.</p>'
    );
    
    echo "Test email sent to spensys2025@gmail.com\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}