<?php
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$users = App\Models\User::whereNull('email_verified_at')->get(['id', 'email']);

echo "Unverified users:\n";
foreach ($users as $user) {
    echo "ID: {$user->id} - Email: {$user->email}\n";
}