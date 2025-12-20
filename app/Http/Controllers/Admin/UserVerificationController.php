<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\BrevoMailer;
use Illuminate\Http\Request;

class UserVerificationController extends Controller
{
    public function index()
    {
        $unverifiedUsers = User::whereNull('email_verified_at')
            ->with(['employee', 'student'])
            ->get();
            
        return view('admin.user-verification', compact('unverifiedUsers'));
    }

    public function testEmail()
    {
        $testEmail = 'teofiloharry69@gmail.com';
        
        try {
            $brevoMailer = new BrevoMailer();
            $result = $brevoMailer->send(
                $testEmail,
                'Test Email - Nabua National High School',
                '<h1>Test Email</h1><p>This is a test email from SpenSys. If you receive this, email is working!</p>'
            );
            
            return redirect()->back()->with('success', 'Test email sent to ' . $testEmail . ' successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to send test email: ' . $e->getMessage());
        }
    }

    public function verify(User $user)
    {
        $user->markEmailAsVerified();
        
        // Send notification to user
        $brevoMailer = new BrevoMailer();
        $brevoMailer->send(
            $user->email,
            'Account Verified - Nabua National High School',
            '
            <div style="font-family: Georgia, serif; max-width: 650px; margin: 0 auto; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); padding: 30px;">
                <div style="background: white; border-radius: 15px; padding: 40px; box-shadow: 0 8px 25px rgba(46, 107, 58, 0.15); border-top: 5px solid #2E6B3A;">
                    <div style="text-align: center; margin-bottom: 40px; border-bottom: 2px solid #f1f3f4; padding-bottom: 25px;">
                        <h1 style="color: #2E6B3A; margin: 0 0 8px 0; font-size: 32px; font-weight: bold; letter-spacing: -0.5px;">NABUA NATIONAL HIGH SCHOOL</h1>
                        <p style="color: #6c757d; margin: 0; font-size: 16px; font-style: italic; text-transform: uppercase; letter-spacing: 1px;">Senior High School Department</p>
                    </div>
                    
                    <div style="background: linear-gradient(135deg, #e8f5e8 0%, #d4edda 100%); padding: 30px; border-radius: 12px; border-left: 6px solid #2E6B3A; margin: 30px 0; box-shadow: 0 3px 10px rgba(46, 107, 58, 0.1);">
                        <h2 style="color: #2E6B3A; margin: 0 0 15px 0; font-size: 24px; font-weight: bold;">✓ Account Verified Successfully</h2>
                        <p style="color: #495057; margin: 0 0 15px 0; line-height: 1.7; font-size: 16px;">Dear Student/Faculty Member,</p>
                        <p style="color: #495057; margin: 0; line-height: 1.7; font-size: 16px;">Your SpenSys account has been <strong>verified and approved</strong> by the school administrator. You may now access the enrollment system and all available features.</p>
                    </div>
                    
                    <div style="text-align: center; margin: 40px 0;">
                        <a href="https://spensys.site" style="background: linear-gradient(135deg, #2E6B3A 0%, #245B30 100%); color: white; padding: 15px 40px; text-decoration: none; border-radius: 8px; font-weight: bold; font-size: 16px; box-shadow: 0 4px 15px rgba(46, 107, 58, 0.3); display: inline-block; transition: all 0.3s ease;">🌐 Access SpenSys Portal</a>
                    </div>
                    
                    <div style="border-top: 2px solid #f1f3f4; padding-top: 25px; text-align: center; color: #6c757d; font-size: 13px; line-height: 1.6;">
                        <p style="margin: 0 0 8px 0; font-weight: bold; color: #495057;">Nabua National High School - Senior High School Department</p>
                        <p style="margin: 0 0 8px 0;">📍 San Miguel, Nabua, Camarines Sur | 📞 (054) 288-1234</p>
                        <p style="margin: 15px 0 0 0; font-size: 12px; color: #868e96;">© '.date('Y').' SpenSys Enrollment System. All rights reserved.</p>
                    </div>
                </div>
            </div>
            '
        );
        
        return redirect()->back()->with('success', 'User verified and notified successfully!');
    }
}