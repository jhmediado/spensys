<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Verified Successfully</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Times New Roman', Times, serif;
            line-height: 1.6;
            color: #2c3e50;
            background-color: #f8fafc;
        }
        
        .email-container {
            max-width: 600px;
            margin: 40px auto;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }
        
        .school-name {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }
        
        .department {
            font-size: 16px;
            opacity: 0.9;
            font-weight: 300;
        }
        
        .content {
            padding: 40px 30px;
        }
        
        .success-badge {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            padding: 16px 24px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 30px;
            font-size: 20px;
            font-weight: 600;
        }
        
        .greeting {
            font-size: 18px;
            margin-bottom: 20px;
            color: #1f2937;
        }
        
        .message {
            font-size: 16px;
            color: #4b5563;
            margin-bottom: 30px;
            line-height: 1.7;
        }
        
        .cta-button {
            display: inline-block;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
            padding: 16px 32px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
        }
        
        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
        }
        
        .footer {
            background: #f8fafc;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #e5e7eb;
        }
        
        .school-info {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 8px;
        }
        
        .contact-info {
            color: #9ca3af;
            font-size: 13px;
            margin-bottom: 15px;
        }
        
        .copyright {
            color: #9ca3af;
            font-size: 12px;
            font-weight: 500;
        }
        
        @media (max-width: 600px) {
            .email-container {
                margin: 20px;
                border-radius: 8px;
            }
            
            .header, .content, .footer {
                padding: 25px 20px;
            }
            
            .school-name {
                font-size: 20px;
            }
            
            .cta-button {
                display: block;
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <div class="school-name">Nabua National High School</div>
            <div class="department">Senior High School Department</div>
        </div>
        
        <div class="content">
            <div class="success-badge">
                ✓ Account Verified Successfully
            </div>
            
            <div class="greeting">
                Dear Student/Faculty Member,
            </div>
            
            <div class="message">
                Your SpenSys account has been verified and approved by the school administrator. You may now access the enrollment system and all available features.
            </div>
            
            <div style="text-align: center; margin: 30px 0;">
                <a href="https://spensys.site" class="cta-button">
                    Access SpenSys Portal
                </a>
            </div>
        </div>
        
        <div class="footer">
            <div class="school-info">
                <strong>Nabua National High School - Senior High School Department</strong>
            </div>
            <div class="contact-info">
                San Miguel, Nabua, Camarines Sur | (054) 288-1234
            </div>
            <div class="copyright">
                © 2025 SpenSys Enrollment System. All rights reserved.
            </div>
        </div>
    </div>
</body>
</html>