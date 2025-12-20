<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Official Subjects List Report</title>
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
            padding: 8px 6px;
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

        .code-col {
            width: 15%;
            font-family: 'Courier New', monospace;
            font-weight: bold;
        }

        .name-col {
            width: 35%;
            font-weight: bold;
        }

        .desc-col {
            width: 42%;
        }

        /* Summary */
        .summary-section {
            margin: 15px 0;
            padding: 10px;
            background: #f5f5f5;
            border: 1px solid #ccc;
            text-align: right;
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
        <div class="document-title">Official Subjects List Report</div>
    </div>

    <!-- Document Information -->
    <div class="document-info">
        <div class="info-row">
            <span class="info-label">Report Type:</span>
            <span class="info-value">Complete Subjects Curriculum List</span>
        </div>
        <div class="info-row">
            <span class="info-label">Total Subjects:</span>
            <span class="info-value">{{ $subjects->count() }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Document Generated:</span>
            <span class="info-value">{{ now()->format('F j, Y \a\t g:i A') }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Academic Status:</span>
            <span class="info-value">Active Curriculum</span>
        </div>
    </div>

    <!-- Subjects Table -->
    <table>
        <thead>
            <tr>
                <th class="number-col">#</th>
                <th class="code-col">Subject Code</th>
                <th class="name-col">Subject Name</th>
                <th class="desc-col">Description</th>
            </tr>
        </thead>
        <tbody>
            @forelse($subjects as $index => $subject)
                <tr>
                    <td class="number-col">{{ $index + 1 }}</td>
                    <td class="code-col">{{ strtoupper($subject->code) }}</td>
                    <td class="name-col">{{ strtoupper($subject->name) }}</td>
                    <td class="desc-col">{{ $subject->description ?? 'No description available' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center; color: #666; font-style: italic;">No subjects found in the system</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Summary Section -->
    <div class="summary-section">
        <strong>Total Subjects in Curriculum: {{ $subjects->count() }}</strong>
    </div>

    <!-- Document Footer -->
    <div class="document-footer">
        <div class="document-notes">
            <strong>Official Document Notes:</strong><br>
            • This is an official subjects list generated by the SpenSys Enrollment System<br>
            • All subjects listed are part of the approved curriculum for the current academic year<br>
            • Any modifications to subjects must be approved by the Curriculum Committee<br>
            • This document serves as the official reference for academic planning and scheduling
        </div>

        <div class="signature-section">
            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-label">Prepared By<br>Registrar</div>
            </div>
            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-label">Reviewed By<br>Curriculum Head</div>
            </div>
            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-label">Approved By<br>School Principal</div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 30px; font-size: 8pt; color: #666;">
            Document ID: NNHS-SUBJ-{{ strtoupper(substr(md5('subjects' . now()), 0, 8)) }}<br>
            Generated on {{ now()->format('F j, Y \a\t g:i A') }} | SpenSys Enrollment System v1.0
        </div>
    </div>

</body>
</html>