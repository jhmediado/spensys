<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Enrollment Approved</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #3b82f6, #1d4ed8); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
        .content { background: #f8fafc; padding: 30px; border-radius: 0 0 10px 10px; }
        .button { display: inline-block; background: #3b82f6; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; margin: 20px 0; }
        .footer { text-align: center; margin-top: 30px; color: #666; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎉 Enrollment Approved!</h1>
            <p>Nabua National High School</p>
        </div>
        
        <div class="content">
            <h2>Congratulations, {{ $student->first_name }}!</h2>
            
            <p>We are pleased to inform you that your enrollment application has been <strong>approved</strong> for the Academic Year {{ now()->year }}-{{ now()->year + 1 }}.</p>
            
            <div style="background: white; padding: 20px; border-radius: 8px; margin: 20px 0;">
                <h3>Enrollment Details:</h3>
                <ul>
                    <li><strong>Student Name:</strong> {{ $student->first_name }} {{ $student->last_name }}</li>
                    <li><strong>LRN:</strong> {{ $student->LRN }}</li>
                    <li><strong>Track:</strong> {{ $student->track->name ?? 'N/A' }}</li>
                    <li><strong>Strand:</strong> {{ $student->cluster->name ?? 'N/A' }}</li>
                </ul>
            </div>
            
            <p>Please log in to your SpenSys account to view your enrollment status and complete any remaining requirements.</p>
            
            <a href="{{ route('login') }}" class="button">Login to SpenSys</a>
            
            <p><strong>Next Steps:</strong></p>
            <ol>
                <li>Log in to your student dashboard</li>
                <li>Check for any additional requirements</li>
                <li>Wait for section assignment notification</li>
            </ol>
            
            <p>If you have any questions, please contact our enrollment office at <strong>nnhsenrollment@nnhs.edu.ph</strong> or call <strong>(054) 288-1234</strong>.</p>
        </div>
        
        <div class="footer">
            <p>© {{ now()->year }} Nabua National High School - SpenSys Enrollment System</p>
            <p>San Miguel, Nabua, Camarines Sur, Philippines</p>
        </div>
    </div>
</body>
</html>