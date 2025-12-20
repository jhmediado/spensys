<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Services\BrevoMailer;

try {
    $brevoMailer = new BrevoMailer();
    
    $result = $brevoMailer->send(
        'spensys2025@gmail.com',
        'Account Verified - Nabua National High School',
        '
        <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; background: #f8f9fa; padding: 20px;">
            <div style="background: white; border-radius: 10px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <div style="text-align: center; margin-bottom: 30px;">
                    <img src="https://nnhs.edu.ph/assets/images/nnhs-logo.png" alt="NNHS Logo" style="width: 80px; height: 80px; border-radius: 50%; border: 3px solid #2E6B3A;">
                    <h1 style="color: #2E6B3A; margin: 15px 0 5px 0; font-size: 24px;">Nabua National High School</h1>
                    <p style="color: #666; margin: 0; font-size: 14px;">Senior High School Department</p>
                </div>
                
                <div style="background: #e8f5e8; padding: 20px; border-radius: 8px; border-left: 4px solid #2E6B3A; margin: 20px 0;">
                    <h2 style="color: #2E6B3A; margin: 0 0 10px 0; font-size: 20px;">Account Verified Successfully</h2>
                    <p style="color: #333; margin: 0; line-height: 1.6;">Dear Student/Faculty Member,</p>
                    <p style="color: #333; margin: 10px 0; line-height: 1.6;">Your SpenSys account has been verified and approved by the school administrator. You may now access the enrollment system and all available features.</p>
                </div>
                
                <div style="text-align: center; margin: 30px 0;">
                    <a href="http://localhost" style="background: #2E6B3A; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; font-weight: bold;">Access SpenSys Portal</a>
                </div>
                
                <div style="border-top: 1px solid #eee; padding-top: 20px; text-align: center; color: #666; font-size: 12px;">
                    <p>Nabua National High School - Senior High School Department</p>
                    <p>San Miguel, Nabua, Camarines Sur | (054) 288-1234</p>
                    <p style="margin-top: 10px;">© 2025 SpenSys Enrollment System. All rights reserved.</p>
                </div>
            </div>
        </div>
        '
    );
    
    echo "Verification email sent to spensys2025@gmail.com\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}