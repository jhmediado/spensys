<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Official Student List - {{ $subjectTitle ?? '' }}</title>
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

        /* Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 9pt;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px 4px;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background: #000;
            color: #fff;
            font-weight: bold;
            font-size: 9pt;
            text-transform: uppercase;
        }

        .number-col {
            text-align: center;
            width: 8%;
        }

        .name-col {
            width: 35%;
            font-weight: bold;
        }

        .gender-col {
            text-align: center;
            width: 12%;
        }

        .lrn-col {
            width: 20%;
            font-family: 'Courier New', monospace;
        }

        .grade-col {
            text-align: center;
            width: 8%;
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
        <div class="document-title">Official Student List Report</div>
    </div>

    <!-- Document Information -->
    <div class="document-info">
        <div class="info-row">
            <span class="info-label">Subject:</span>
            <span class="info-value">{{ strtoupper($subjectTitle ?? 'N/A') }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Section:</span>
            <span class="info-value">{{ strtoupper($sectionName ?? 'N/A') }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Teacher:</span>
            <span class="info-value">{{ strtoupper($teacherName ?? 'Unassigned') }}</span>
        </div>
        @if (isset($schoolYear) && $schoolYear)
        <div class="info-row">
            <span class="info-label">School Year:</span>
            <span class="info-value">{{ $schoolYear }}</span>
        </div>
        @endif
        <div class="info-row">
            <span class="info-label">Total Students:</span>
            <span class="info-value">{{ count($students) }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Document Generated:</span>
            <span class="info-value">{{ now()->format('F j, Y \a\t g:i A') }}</span>
        </div>
    </div>

    <!-- Student List Table -->
    <table>
        <thead>
            <tr>
                <th class="number-col">#</th>
                <th class="name-col">Student Name</th>
                <th class="gender-col">Gender</th>
                <th class="lrn-col">LRN</th>
                @if ($showGrades ?? false)
                    <th class="grade-col">Q1</th>
                    <th class="grade-col">Q2</th>
                    <th class="grade-col">Q3</th>
                    <th class="grade-col">Q4</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $i => $student)
                <tr>
                    <td class="number-col">{{ $i + 1 }}</td>
                    <td class="name-col">{{ strtoupper($student['student']) }}</td>
                    <td class="gender-col">{{ strtoupper($student['sex']) }}</td>
                    <td class="lrn-col">{{ $student['LRN'] }}</td>
                    @if ($showGrades ?? false)
                        <td class="grade-col">{{ $student['q1'] ?? '-' }}</td>
                        <td class="grade-col">{{ $student['q2'] ?? '-' }}</td>
                        <td class="grade-col">{{ $student['q3'] ?? '-' }}</td>
                        <td class="grade-col">{{ $student['q4'] ?? '-' }}</td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Document Footer -->
    <div class="document-footer">
        <div class="document-notes">
            <strong>Official Document Notes:</strong><br>
            • This is an official student list generated by the SpenSys Enrollment System<br>
            • All student information is confidential and should be handled according to school policies<br>
            • Any discrepancies should be reported to the Registrar's Office immediately<br>
            @if ($showGrades ?? false)
            • Grades shown are official records and should not be disclosed without proper authorization<br>
            @endif
            • This document serves as official record for the specified subject and section
        </div>

        <div class="signature-section">
            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-label">Prepared By<br>Subject Teacher</div>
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
            Document ID: NNHS-STUD-{{ strtoupper(substr(md5($subjectTitle . $sectionName . now()), 0, 8)) }}<br>
            Generated on {{ now()->format('F j, Y \a\t g:i A') }} | SpenSys Enrollment System v1.0
        </div>
    </div>

</body>

</html>
