<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Official Student Enrollment Report - Academic Year {{ $academic_year }}</title>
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

    /* Tables */
    table {
      width: 100%;
      border-collapse: collapse;
      margin: 10px 0;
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

    td {
      font-size: 8pt;
    }

    .number-col {
      text-align: center;
      width: 5%;
    }

    .lrn-col {
      width: 12%;
      font-family: 'Courier New', monospace;
    }

    .name-col {
      width: 30%;
      font-weight: bold;
    }

    .sex-col {
      text-align: center;
      width: 6%;
    }

    .grade-col {
      text-align: center;
      width: 10%;
    }

    .track-col {
      width: 15%;
    }

    .strand-col {
      width: 22%;
    }

    /* Section Summary */
    .section-summary {
      margin: 10px 0;
      padding: 8px;
      background: #f5f5f5;
      border: 1px solid #ccc;
      font-size: 9pt;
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

    /* Page Break */
    .page-break {
      page-break-after: always;
    }

    @media print {
      body { font-size: 9pt; }
      .document-header { page-break-after: avoid; }
      .section-header { page-break-after: avoid; }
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
    <div class="document-title">Official Student Enrollment Report</div>
  </div>

  <!-- Document Information -->
  <div class="document-info">
    <div class="info-row">
      <span class="info-label">Academic Year:</span>
      <span class="info-value">{{ $academic_year }}</span>
    </div>
    <div class="info-row">
      <span class="info-label">Report Type:</span>
      <span class="info-value">Complete Student Enrollment List by Section</span>
    </div>
    <div class="info-row">
      <span class="info-label">Total Students:</span>
      <span class="info-value">{{ $groupedBySection->flatten()->count() }}</span>
    </div>
    <div class="info-row">
      <span class="info-label">Document Generated:</span>
      <span class="info-value">{{ now()->format('F j, Y \a\t g:i A') }}</span>
    </div>
  </div>

  @foreach ($groupedBySection as $sectionName => $students)
    <div class="section-header">
      Section: {{ strtoupper($sectionName ?? 'Unassigned Section') }}
    </div>

    <table>
      <thead>
        <tr>
          <th class="number-col">#</th>
          <th class="lrn-col">LRN</th>
          <th class="name-col">Full Name</th>
          <th class="sex-col">Sex</th>
          <th class="grade-col">Grade</th>
          <th class="track-col">Track</th>
          <th class="strand-col">Strand/Cluster</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($students as $index => $student)
          <tr>
            <td class="number-col">{{ $loop->iteration }}</td>
            <td class="lrn-col">{{ $student->LRN }}</td>
            <td class="name-col">{{ strtoupper($student->full_name) }}</td>
            <td class="sex-col">{{ strtoupper($student->gender ?? 'N/A') }}</td>
            <td class="grade-col">{{ $student->grade_level }}</td>
            <td class="track-col">{{ strtoupper($student->track ?? 'N/A') }}</td>
            <td class="strand-col">{{ strtoupper($student->strand ?? 'N/A') }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>

    <div class="section-summary">
      <strong>Section Total: {{ $students->count() }} Students</strong>
    </div>

    @if (!$loop->last)
      <div class="page-break"></div>
    @endif
  @endforeach

  <!-- Document Footer -->
  <div class="document-footer">
    <div class="document-notes">
      <strong>Official Document Notes:</strong><br>
      • This is an official enrollment report generated by the SpenSys Enrollment System<br>
      • All student information is confidential and should be handled according to school policies<br>
      • Any discrepancies should be reported to the Registrar's Office immediately<br>
      • This document serves as official record for Academic Year {{ $academic_year }}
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
      Document ID: NNHS-ENROLL-{{ strtoupper(substr(md5($academic_year . now()), 0, 8)) }}<br>
      Generated on {{ now()->format('F j, Y \a\t g:i A') }} | SpenSys Enrollment System v1.0<br>
      Page {{ $loop->iteration ?? 1 }} of {{ $groupedBySection->count() }}
    </div>
  </div>

</body>
</html>