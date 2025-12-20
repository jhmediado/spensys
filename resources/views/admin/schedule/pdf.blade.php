<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Official Class Schedule - {{ $section->name }}</title>
    <style>
        @page {
            margin: 20mm;
            size: A4;
        }
        
        html, body {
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

        /* Subject Summary */
        .subject-summary {
            margin: 15px 0;
            padding: 10px;
            background: #f8f8f8;
            border: 1px solid #ccc;
        }

        .subject-list {
            font-size: 9pt;
            margin: 5px 0;
        }

        /* Schedule Table */
        .schedule-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 9pt;
        }

        .schedule-table th,
        .schedule-table td {
            border: 1px solid #000;
            padding: 8px 4px;
            text-align: center;
            vertical-align: middle;
        }

        .schedule-table th {
            background: #000;
            color: #fff;
            font-weight: bold;
            font-size: 10pt;
            text-transform: uppercase;
        }

        .time-column {
            width: 80px;
            background: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }

        .class-cell {
            background: #f9f9f9;
            font-size: 8pt;
            line-height: 1.2;
        }

        .subject-name {
            font-weight: bold;
            margin-bottom: 2px;
        }

        .class-details {
            font-size: 7pt;
            color: #333;
        }

        .break-cell {
            background: #e8e8e8;
            font-style: italic;
            color: #666;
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
            .left-logo,
            .right-logo {
                max-height: 20mm;
            }

            .header h2 {
                font-size: 2em;
            }
        }
        @media print {
            body { font-size: 9pt; }
            .document-header { page-break-after: avoid; }
            .schedule-table { page-break-inside: avoid; }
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
        <div class="document-title">Official Class Schedule</div>
    </div>

    <!-- Document Information -->
    <div class="document-info">
        <div class="info-row">
            <span class="info-label">Section:</span>
            <span class="info-value">{{ strtoupper($section->name) }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Academic Year:</span>
            <span class="info-value">{{ $academicYear->year_label ?? 'N/A' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Semester:</span>
            <span class="info-value">{{ ['1' => 'First', '2' => 'Second'][$semester] ?? 'N/A' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Document Generated:</span>
            <span class="info-value">{{ now()->format('F j, Y \a\t g:i A') }}</span>
        </div>
    </div>

    <!-- Subject Summary -->
    <div class="subject-summary">
        <strong>Assigned Subjects:</strong>
        <div class="subject-list">
            @forelse($subjects as $subj)
                {{ $subj['title'] ?? ($subj['name'] ?? 'Untitled') }}@if(!$loop->last), @endif
            @empty
                No subjects currently assigned
            @endforelse
        </div>
    </div>

    <!-- Class Schedule Table -->
    <table class="schedule-table">
        <thead>
            <tr>
                <th class="time-column">TIME PERIOD</th>
                @foreach ($days as $day)
                    <th>{{ strtoupper($day) }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($periods as $period)
                @php $isBreak = !empty($period['break']); @endphp
                <tr>
                    <td class="time-column">{{ $period['label'] }}</td>
                    @foreach ($days as $day)
                        <td>
                            @if ($isBreak)
                                <div class="break-cell">BREAK TIME</div>
                            @else
                                @php
                                    $found = $scheduleItems->first(function ($item) use ($period, $day) {
                                        return $item->day_of_week === $day && $item->start_time === $period['start'];
                                    });
                                @endphp
                                @if ($found)
                                    @php
                                        $subj = $subjects->firstWhere(
                                            'id',
                                            $found['section_subject_id'] ?? $found->section_subject_id,
                                        );
                                    @endphp
                                    @if ($subj)
                                        <div class="class-cell">
                                            <div class="subject-name">{{ strtoupper($subj['title'] ?? ($subj['name'] ?? 'Untitled')) }}</div>
                                            <div class="class-details">Teacher: {{ $subj['teacher'] ?? 'Unassigned' }}</div>
                                        </div>
                                    @endif
                                @else
                                    <div style="height:30px; color:#999; font-style:italic;">Free Period</div>
                                @endif
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Document Footer -->
    <div class="document-footer">
        <div class="document-notes">
            <strong>Official Document Notes:</strong><br>
            • This is an official class schedule generated by the SpenSys Enrollment System<br>
            • Any changes to this schedule must be approved by the Academic Coordinator<br>
            • Students and teachers are required to follow this schedule unless officially modified<br>
            • Break times are mandatory and should be observed as scheduled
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
            Document ID: NNHS-SCHED-{{ strtoupper(substr(md5($section->name . now()), 0, 8)) }}<br>
            Generated on {{ now()->format('F j, Y \a\t g:i A') }} | SpenSys Enrollment System v1.0
        </div>
    </div>

</body>

</html>
