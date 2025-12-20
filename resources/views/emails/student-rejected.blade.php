<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Enrollment Application Update</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #ef4444, #b91c1c); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
        .content { background: #f8fafc; padding: 30px; border-radius: 0 0 10px 10px; }
        .footer { text-align: center; margin-top: 30px; color: #666; font-size: 14px; }
        .notice { background: #fee2e2; padding: 15px; border-radius: 8px; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Enrollment Application Update</h1>
            <p>Nabua National High School</p>
        </div>

        <div class="content">
            <h2>Dear {{ $student->first_name }},</h2>

            <p>
                Thank you for your interest in enrolling at Nabua National High School.
            </p>

            <div class="notice">
                <p>
                    After careful review, we regret to inform you that your enrollment
                    application for the Academic Year {{ now()->year }}-{{ now()->year + 1 }}
                    has <strong>not been approved</strong>.
                </p>
            </div>

            <div style="background: white; padding: 20px; border-radius: 8px; margin: 20px 0;">
                <h3>Applicant Details:</h3>
                <ul>
                    <li><strong>Student Name:</strong> {{ $student->first_name }} {{ $student->last_name }}</li>
                    <li><strong>LRN:</strong> {{ $student->LRN }}</li>
                </ul>
            </div>

            <p>
                This decision may be due to limited slots, eligibility requirements,
                or incomplete documentation.
            </p>

            <p>
                You may contact the enrollment office for clarification or guidance
                on future enrollment opportunities.
            </p>

            <p>
                📧 <strong>Email:</strong> nnhsenrollment@nnhs.edu.ph<br>
                ☎️ <strong>Phone:</strong> (054) 288-1234
            </p>

            <p>
                We appreciate your interest in our institution and encourage you
                to apply again in the future.
            </p>

            <p>
                Sincerely,<br>
                <strong>Admissions Office</strong><br>
                Nabua National High School
            </p>
        </div>

        <div class="footer">
            <p>© {{ now()->year }} Nabua National High School - SpenSys Enrollment System</p>
            <p>San Miguel, Nabua, Camarines Sur, Philippines</p>
        </div>
    </div>
</body>
</html>
