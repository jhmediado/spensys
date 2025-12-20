<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Official Student Profile Report</title>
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

        /* Profile Section */
        .profile-section {
            margin: 20px 0;
            border: 1px solid #000;
            padding: 15px;
        }

        .profile-layout {
            display: flex;
            gap: 20px;
        }

        .profile-photo-container {
            width: 100px;
            text-align: center;
        }

        .profile-photo {
            width: 80px;
            height: 80px;
            border: 2px solid #000;
            object-fit: cover;
        }

        .profile-details {
            flex: 1;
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
            vertical-align: middle;
        }

        th {
            background: #f0f0f0;
            font-weight: bold;
            width: 35%;
        }

        .status-badge {
            display: inline-block;
            padding: 2px 8px;
            border: 1px solid #000;
            font-weight: bold;
            text-transform: uppercase;
        }

        .enrolled {
            background: #e8f5e8;
        }

        .pending {
            background: #fff3cd;
        }

        /* Document Footer */
        .document-footer {
            margin-top: 30px;
            border-top: 1px solid #000;
            padding-top: 15px;
        }

        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
        }

        .signature-box {
            width: 30%;
            text-align: center;
        }

        .signature-line {
            border-bottom: 1px solid #000;
            margin: 30px 0 5px 0;
            height: 1px;
        }

        .signature-label {
            font-size: 8pt;
            font-weight: bold;
        }

        .document-notes {
            font-size: 8pt;
            margin-top: 20px;
            padding: 10px;
            background: #f5f5f5;
            border: 1px solid #ddd;
        }

        @media print {
            body { font-size: 9pt; }
            .document-header { page-break-after: avoid; }
            table { page-break-inside: avoid; }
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
        <div class="document-title">Official Student Profile Report</div>
    </div>

    <!-- Document Information -->
    <div class="document-info">
        <div class="info-row">
            <span class="info-label">Student Name:</span>
            <span class="info-value">{{ strtoupper($student->first_name . ' ' . ($student->middle_name ? $student->middle_name . ' ' : '') . $student->last_name) }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">LRN:</span>
            <span class="info-value">{{ $student->LRN ?? 'N/A' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Grade Level:</span>
            <span class="info-value">{{ $student->grade_level ?? 'N/A' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Academic Track:</span>
            <span class="info-value">{{ strtoupper($currentEnrollment->track->name ?? 'N/A') }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Cluster/Strand:</span>
            <span class="info-value">{{ strtoupper($currentEnrollment->cluster->name ?? 'N/A') }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Enrollment Status:</span>
            <span class="info-value">
                <span class="status-badge {{ $currentEnrollment?->is_enrolled ? 'enrolled' : 'pending' }}">
                    {{ $currentEnrollment?->is_enrolled ? 'ENROLLED' : 'NOT ENROLLED' }}
                </span>
            </span>
        </div>
        <div class="info-row">
            <span class="info-label">Document Generated:</span>
            <span class="info-value">{{ now()->format('F j, Y \a\t g:i A') }}</span>
        </div>
    </div>

    <!-- Student Profile Section -->
    <div class="profile-section">
        <div class="profile-layout">
            <div class="profile-photo-container">
                @if($student->profile_photo_url && Storage::disk('public')->exists($student->profile_photo_url))
                    <img src="{{ public_path('storage/' . $student->profile_photo_url) }}" 
                         alt="Student Photo" 
                         class="profile-photo" 
                         style="width: 80px; height: 80px; border: 2px solid #000; object-fit: cover;">
                @else
                    <div style="width: 80px; height: 80px; border: 2px solid #000; background: #f0f0f0; display: flex; align-items: center; justify-content: center; font-size: 8pt;">
                        PHOTO
                    </div>
                @endif
                <div style="font-size: 8pt; margin-top: 5px; font-weight: bold;">STUDENT PHOTO</div>
            </div>
            <div class="profile-details">
                <table>
                    <tr><th>Full Name</th><td>{{ strtoupper($student->first_name . ' ' . ($student->middle_name ? $student->middle_name . ' ' : '') . $student->last_name) }}</td></tr>
                    <tr><th>Sex</th><td>{{ strtoupper($student->sex ?? 'N/A') }}</td></tr>
                    <tr><th>Date of Birth</th><td>{{ $student->date_of_birth ? date('F j, Y', strtotime($student->date_of_birth)) : 'N/A' }}</td></tr>
                    <tr><th>Age</th><td>{{ $student->age ?? 'N/A' }}</td></tr>
                    <tr><th>Place of Birth</th><td>{{ strtoupper($student->place_of_birth ?? 'N/A') }}</td></tr>
                    <tr><th>Religion</th><td>{{ strtoupper($student->religion ?? 'N/A') }}</td></tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Contact Information -->
    <div class="section-header">Contact Information</div>
    <table>
        <tr><th>Contact Number</th><td>{{ $student->contact_number ?? 'N/A' }}</td></tr>
        <tr><th>Email Address</th><td>{{ $student->user->email ?? 'N/A' }}</td></tr>
    </table>

    <!-- Address Information -->
    <div class="section-header">Address Information</div>
    <table>
        <tr><th>House/Street Address</th><td>{{ strtoupper($student->house_address ?? 'N/A') }}</td></tr>
        <tr><th>Barangay</th><td>{{ strtoupper($student->barangay ?? 'N/A') }}</td></tr>
        <tr><th>City/Municipality</th><td>{{ strtoupper($student->city ?? 'N/A') }}</td></tr>
        <tr><th>Province</th><td>{{ strtoupper($student->province ?? 'N/A') }}</td></tr>
        <tr><th>Zipcode</th><td>{{ $student->zipcode ?? 'N/A' }}</td></tr>
    </table>

    <!-- School Background -->
    <div class="section-header">Junior High School Background</div>
    <table>
        <tr><th>JHS School ID</th><td>{{ $student->jhs_school_id ?? 'N/A' }}</td></tr>
        <tr><th>JHS School Name</th><td>{{ strtoupper($student->jhs_school_name ?? 'N/A') }}</td></tr>
        <tr><th>School Type</th><td>{{ strtoupper($student->jhs_type ?? 'N/A') }}</td></tr>
        <tr><th>School Address</th><td>{{ strtoupper($student->jhs_address ?? 'N/A') }}</td></tr>
        <tr><th>General Average</th><td>{{ $student->jhs_average ?? 'N/A' }}</td></tr>
        <tr><th>Date of Completion</th><td>{{ $student->jhs_completion ?? 'N/A' }}</td></tr>
        <tr><th>Last School Year Attended</th><td>{{ $student->jhs_last_school_year_attended ?? 'N/A' }}</td></tr>
    </table>

    <!-- Academic Subjects/Electives -->
    <div class="section-header">Academic Subjects & Electives</div>
    <table>
        @php
            $allSubjects = collect([
                (object)['name' => 'Core Mathematics', 'type' => 'Core Subject'],
                (object)['name' => 'Core Science', 'type' => 'Core Subject'],
                (object)['name' => 'English for Academic Purposes', 'type' => 'Core Subject'],
                (object)['name' => 'Filipino sa Piling Larangan', 'type' => 'Core Subject'],
            ]);
            
            // Add cluster-specific subjects if available
            if($currentEnrollment && $currentEnrollment->cluster) {
                $clusterName = $currentEnrollment->cluster->name;
                $allSubjects->push((object)['name' => $clusterName . ' Specialized Subject', 'type' => 'Specialized']);
            }
        @endphp
        @if($allSubjects->count() > 0)
            @foreach($allSubjects as $subject)
                <tr>
                    <th>{{ $subject->name }}</th>
                    <td>{{ ucfirst($subject->type ?? 'Core Subject') }}</td>
                </tr>
            @endforeach
        @else
            <tr><th>Subjects</th><td>No subjects assigned yet</td></tr>
        @endif
    </table>

    <!-- Parent/Guardian Information -->
    <div class="section-header">Parent/Guardian Information</div>
    
    <!-- Father's Information -->
    <table style="margin-bottom: 10px;">
        <tr><th colspan="2" style="background: #e3f2fd; text-align: center; font-weight: bold;">FATHER'S INFORMATION</th></tr>
        <tr><th>Full Name</th><td>{{ strtoupper($student->parents?->fa_full_name ?? 'N/A') }}</td></tr>
        <tr><th>Contact Number</th><td>{{ $student->parents?->fa_contact_num ?? 'N/A' }}</td></tr>
        <tr><th>Occupation</th><td>{{ strtoupper($student->parents?->fa_occupation ?? 'N/A') }}</td></tr>
    </table>

    <!-- Mother's Information -->
    <table style="margin-bottom: 10px;">
        <tr><th colspan="2" style="background: #fce4ec; text-align: center; font-weight: bold;">MOTHER'S INFORMATION</th></tr>
        <tr><th>Maiden Name</th><td>{{ strtoupper($student->parents?->ma_maiden_name ?? 'N/A') }}</td></tr>
        <tr><th>Contact Number</th><td>{{ $student->parents?->ma_contact_number ?? 'N/A' }}</td></tr>
        <tr><th>Occupation</th><td>{{ strtoupper($student->parents?->ma_occupation ?? 'N/A') }}</td></tr>
    </table>

    <!-- Guardian Information -->
    <table>
        <tr><th colspan="2" style="background: #e8f5e8; text-align: center; font-weight: bold;">GUARDIAN INFORMATION</th></tr>
        <tr><th>Guardian's Name</th><td>{{ strtoupper($student->parents?->guardian ?? 'N/A') }}</td></tr>
        <tr><th>Relationship</th><td>{{ strtoupper($student->parents?->relationship_w_guardian ?? 'N/A') }}</td></tr>
        <tr><th>Contact Number</th><td>{{ $student->parents?->guardian_contact_num ?? 'N/A' }}</td></tr>
    </table>

    <!-- Document Footer -->
    <div class="document-footer">
        <div class="document-notes">
            <strong>Official Document Notes:</strong><br>
            • This is an official student profile report generated by the SpenSys Enrollment System<br>
            • All information is confidential and should be handled according to school policies<br>
            • Any discrepancies should be reported to the Registrar's Office immediately<br>
            • This document serves as official record for enrollment and academic purposes
        </div>

        <div class="signature-section">
            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-label">Prepared By<br>Registrar</div>
            </div>
            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-label">Reviewed By<br>Academic Coordinator</div>
            </div>
            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-label">Approved By<br>School Principal</div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 30px; font-size: 8pt; color: #666;">
            Document ID: NNHS-PROF-{{ strtoupper(substr(md5($student->LRN . now()), 0, 8)) }}<br>
            Generated on {{ now()->format('F j, Y \a\t g:i A') }} | SpenSys Enrollment System v1.0
        </div>
    </div>
</body>
</html>
