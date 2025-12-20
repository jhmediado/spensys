<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

try {
    $user = User::where('email', 'spensys2025@gmail.com')->first();
    
    if (!$user) {
        echo "User not found with email spensys2025@gmail.com\n";
        exit;
    }
    
    $user->email_verified_at = null;
    $user->save();
    
    $user->sendEmailVerificationNotification();
    
    echo "Email verification sent to: spensys2025@gmail.com\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}