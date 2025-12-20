<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Official Student Profile - {{ $student->first_name }} {{ $student->last_name }}</title>
    <style>
        @page {
            margin: 20mm;
            size: A4;
        }
        
        body {
            font-family: 'Times New Roman', serif;
            font-size: 10pt;
            color: #000;
            margin: 0;
            padding: 0;
            line-height: 1.3;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        /* Official Header */
        .document-header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #000;
            padding-bottom: 15px;
        }

        .school-info {
            margin-bottom: 10px;
        }

        .school-name {
            font-size: 16pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 5px 0;
        }

        .school-address {
            font-size: 10pt;
            margin: 3px 0;
        }

        .document-title {
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            margin: 15px 0 10px 0;
            letter-spacing: 0.5px;
        }

        /* Document Info */
        .document-info {
            margin: 20px 0;
            border: 1px solid #000;
            padding: 15px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin: 8px 0;
            border-bottom: 1px dotted #666;
            padding-bottom: 5px;
        }

        .info-label {
            font-weight: bold;
            width: 30%;
        }

        .info-value {
            width: 65%;
            text-align: left;
        }

        /* Section Headers */
        .section-header {
            background: #000;
            color: #fff;
            padding: 8px 12px;
            font-weight: bold;
            font-size: 11pt;
            text-transform: uppercase;
            margin: 20px 0 5px 0;
            letter-spacing: 0.5px;
        }

        /* Profile Section */
        .profile-section {
            border: 1px solid #000;
            padding: 15px;
            margin: 15px 0;
        }

        .profile-header {
            text-align: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #000;
        }

        .student-name {
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            margin: 10px 0;
        }

        .student-lrn {
            font-size: 11pt;
            font-family: 'Courier New', monospace;
            margin: 5px 0;
        }

        .enrollment-status {
            display: inline-block;
            background: #f0f0f0;
            color: #000;
            padding: 4px 8px;
            font-size: 9pt;
            font-weight: bold;
            text-transform: uppercase;
            border: 1px solid #000;
        }

        /* Data Sections */
        .data-section {
            margin: 15px 0;
            border: 1px solid #000;
            padding: 10px;
        }

        .section-title {
            background: #000;
            color: #fff;
            padding: 5px 10px;
            font-weight: bold;
            font-size: 10pt;
            text-transform: uppercase;
            margin: -10px -10px 10px -10px;
        }

        /* Tables */
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
            font-size: 9pt;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #f0f0f0;
            font-weight: bold;
            font-size: 9pt;
            width: 35%;
        }

        td {
            font-size: 9pt;
        }

        /* Document Footer */
        .document-footer {
            margin-top: 30px;
            border-top: 1px solid #000;
            padding-top: 15px;
            text-align: center;
            font-size: 8pt;
        }

        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }

        .signature-box {
            width: 30%;
            text-align: center;
        }

        .signature-line {
            border-bottom: 1px solid #000;
            margin: 25px 0 5px 0;
            height: 1px;
        }

        .signature-label {
            font-size: 8pt;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <!-- Official Document Header -->
    <div class="document-header">
        <div class="school-info">
            <div class="school-name">Nabua National High School</div>
            <div class="school-address">Senior High School Department</div>
            <div class="school-address">San Miguel, Nabua, Camarines Sur</div>
        </div>
        <div class="document-title">Official Student Profile</div>
    </div>

    <!-- Document Information -->
    <div class="document-info">
        <div class="info-row">
            <span class="info-label">Document Type:</span>
            <span class="info-value">Official Student Information Record</span>
        </div>
        <div class="info-row">
            <span class="info-label">Academic Year:</span>
            <span class="info-value">{{ optional($student->currentEnrollment->academicYear ?? $student->enrollments->first()?->academicYear)->year ?? now()->year }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Document Generated:</span>
            <span class="info-value">{{ now()->format('F j, Y \a\t g:i A') }}</span>
        </div>
    </div>

    <!-- Student Profile Summary -->
    <div class="profile-section">
        <div class="profile-header">
            <div class="student-name">{{ $student->first_name }} {{ $student->middle_name }} {{ $student->last_name }} {{ $student->suffix }}</div>
            <div class="student-lrn">LRN: {{ $student->LRN ?? 'N/A' }}</div>
            <div class="enrollment-status">{{ $student->is_passed ? 'OFFICIALLY ENROLLED' : 'PENDING ENROLLMENT' }}</div>
        </div>
        
        <table>
            <tr><th>Grade Level</th><td>{{ $student->current_grade_level ?? 'N/A' }}</td></tr>
            <tr><th>Track</th><td>{{ optional($student->currentEnrollment->track ?? $student->enrollments->first()?->track)->name ?? 'N/A' }}</td></tr>
            <tr><th>Strand/Cluster</th><td>{{ optional($student->currentEnrollment->cluster ?? $student->enrollments->first()?->cluster)->name ?? 'N/A' }}</td></tr>
            <tr><th>Email Address</th><td>{{ optional($student->user)->email ?? 'N/A' }}</td></tr>
        </table>
    </div>

    <!-- Personal Information -->
    <div class="data-section">
        <div class="section-title">Personal Information</div>
        <table>
            <tr><th>Sex</th><td>{{ $student->sex ?? 'N/A' }}</td></tr>
            <tr><th>Date of Birth</th><td>{{ $student->date_of_birth ?? 'N/A' }}</td></tr>
            <tr><th>Age</th><td>{{ $student->age ?? 'N/A' }}</td></tr>
            <tr><th>Place of Birth</th><td>{{ $student->place_of_birth ?? 'N/A' }}</td></tr>
            <tr><th>Religion</th><td>{{ $student->religion ?? 'N/A' }}</td></tr>
            <tr><th>Contact Number</th><td>{{ $student->contact_number ?? 'N/A' }}</td></tr>
        </table>
    </div>

    <!-- Address Information -->
    <div class="data-section">
        <div class="section-title">Address Information</div>
        <table>
            <tr><th>House Address</th><td>{{ $student->house_address ?? 'N/A' }}</td></tr>
            <tr><th>Barangay</th><td>{{ $student->barangay ?? 'N/A' }}</td></tr>
            <tr><th>City/Municipality</th><td>{{ $student->city ?? 'N/A' }}</td></tr>
            <tr><th>Province</th><td>{{ $student->province ?? 'N/A' }}</td></tr>
            <tr><th>Zipcode</th><td>{{ $student->zipcode ?? 'N/A' }}</td></tr>
        </table>
    </div>

    <!-- Academic Background -->
    <div class="data-section">
        <div class="section-title">Junior High School Background</div>
        <table>
            <tr><th>School ID</th><td>{{ $student->jhs_school_id ?? 'N/A' }}</td></tr>
            <tr><th>School Name</th><td>{{ $student->jhs_school_name ?? 'N/A' }}</td></tr>
            <tr><th>School Type</th><td>{{ $student->jhs_type ?? 'N/A' }}</td></tr>
            <tr><th>School Address</th><td>{{ $student->jhs_address ?? 'N/A' }}</td></tr>
            <tr><th>General Average</th><td>{{ $student->jhs_average ?? 'N/A' }}</td></tr>
            <tr><th>Completion Date</th><td>{{ $student->jhs_completion ?? 'N/A' }}</td></tr>
            <tr><th>Last School Year</th><td>{{ $student->jhs_last_school_year_attended ?? 'N/A' }}</td></tr>
        </table>
    </div>

    <!-- Parent/Guardian Information -->
    <div class="data-section">
        <div class="section-title">Parent/Guardian Information</div>
        <table>
            <tr><th>Father's Name</th><td>{{ $student->parents?->fa_full_name ?? 'N/A' }}</td></tr>
            <tr><th>Father's Contact</th><td>{{ $student->parents?->fa_contact_num ?? 'N/A' }}</td></tr>
            <tr><th>Father's Occupation</th><td>{{ $student->parents?->fa_occupation ?? 'N/A' }}</td></tr>
            <tr><th>Mother's Maiden Name</th><td>{{ $student->parents?->ma_maiden_name ?? 'N/A' }}</td></tr>
            <tr><th>Mother's Contact</th><td>{{ $student->parents?->ma_contact_number ?? 'N/A' }}</td></tr>
            <tr><th>Mother's Occupation</th><td>{{ $student->parents?->ma_occupation ?? 'N/A' }}</td></tr>
            <tr><th>Guardian's Name</th><td>{{ $student->parents?->guardian ?? 'N/A' }}</td></tr>
            <tr><th>Relationship</th><td>{{ $student->parents?->relationship_w_guardian ?? 'N/A' }}</td></tr>
            <tr><th>Guardian's Contact</th><td>{{ $student->parents?->guardian_contact_num ?? 'N/A' }}</td></tr>
        </table>
    </div>

    <!-- Document Footer -->
    <div class="document-footer">
        <div class="signature-section">
            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-label">Prepared By<br>Registrar</div>
            </div>
            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-label">Verified By<br>Academic Coordinator</div>
            </div>
            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-label">Approved By<br>School Principal</div>
            </div>
        </div>

        <div style="margin-top: 20px; font-size: 8pt; color: #666;">
            Document ID: NNHS-PROFILE-{{ strtoupper(substr(md5($student->LRN . now()), 0, 8)) }}<br>
            Generated on {{ now()->format('F j, Y \a\t g:i A') }} | SpenSys Enrollment System v1.0<br>
            This is an official document of Nabua National High School
        </div>
    </div>
</body>
</html>
