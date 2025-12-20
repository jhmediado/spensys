<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Print Preview - Consolidated Grades</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #444;
            padding: 6px;
            text-align: center;
        }

        th {
            background: #f2f2f2;
            font-size: 11px;
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
        }

        .title {
            color: red;
            font-size: 16px;
            font-weight: bold;
        }

        .school {
            color: green;
            font-size: 14px;
            font-weight: bold;
        }

        .sex-header {
            background: #ffe6cc;
            font-weight: bold;
            text-align: left;
            padding-left: 8px;
        }

        .avg {
            background: #d9edf7;
            font-weight: bold;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>

    {{-- HEADER --}}
    <div class="header">
        <div class="school">SENIOR HIGH SCHOOL IN {{ strtoupper($section->name) }}</div>
        <div>Nabua Camarines Sur</div>
        <div class="title">CONSOLIDATED GRADE SHEET</div>
        <p>Grade {{ $section->grade_level }} – {{ $section->name ?? 'STEM' }}<br>
            @if($semester) {{ $semester == 1 ? '1st Semester' : '2nd Semester' }} @endif
            {{ $quarter ? "Quarter $quarter" : '' }},
            SY {{ now()->year - 1 }} - {{ now()->year }}
        </p>
    </div>

    {{-- ========================= --}}
    {{-- GLOBAL CLASS-BASED RANKS --}}
    {{-- ========================= --}}
    @php
        $allAverages = [];
        foreach ($students as $s) {
            $grades = [];
            foreach ($subjects as $sub) {
                $assign = $s->subjects->firstWhere('assigned_subject_id', $sub->id);
                if ($quarter && in_array($quarter, [1, 2, 3, 4]))
                    $grade = $assign ? $assign->{'q' . $quarter} : null;
                elseif ($semester == 1)
                    $grade = ($assign && $assign->q1 !== null && $assign->q2 !== null) ? round(($assign->q1 + $assign->q2) / 2, 2) : null;
                elseif ($semester == 2)
                    $grade = ($assign && $assign->q3 !== null && $assign->q4 !== null) ? round(($assign->q3 + $assign->q4) / 2, 2) : null;
                else
                    $grade = null;
                if ($grade)
                    $grades[] = $grade;
            }
            $allAverages[$s->id] = count($grades) ? round(array_sum($grades) / count($grades), 2) : null;
        }

        // Rank all students globally
        $sorted = collect($allAverages)->filter()->sortDesc();
        $ranks = [];
        $rank = 0;
        $prev = null;
        $pos = 0;
        foreach ($sorted as $id => $score) {
            $pos++;
            if ($score !== $prev) {
                $rank = $pos;
            }
            $ranks[$id] = $rank;
            $prev = $score;
        }
    @endphp

    <!-- Grades Table -->
    <table>
        <thead>
            <tr>
                <th class="student-name">Student Name</th>
                @foreach($subjects as $subject)
                    <th>{{ strtoupper($subject->subject->name ?? $subject->subject->title) }}</th>
                @endforeach
                <th class="avg-col">General Average</th>
                <th class="rank-col">Rank</th>
            </tr>
        </thead>

        @foreach (['Male', 'Female'] as $sex)
            <tbody>
                <tr>
                    <td class="sex-header" colspan="{{ count($subjects) + 3 }}">
                        {{ strtoupper($sex) }} STUDENTS
                    </td>
                </tr>

                @php
                    $filtered = $students->where('sex', $sex)->sortBy(fn($s) => $s->last_name . $s->first_name);
                @endphp

                @foreach($filtered as $student)
                    <tr>
                        <td class="student-name">{{ strtoupper($student->last_name) }}, {{ strtoupper($student->first_name) }}</td>
                        @foreach($subjects as $sub)
                            @php
                                $assign = $student->subjects->firstWhere('assigned_subject_id', $sub->id);
                                if ($quarter && in_array($quarter, [1, 2, 3, 4]))
                                    $grade = $assign ? $assign->{'q' . $quarter} : null;
                                elseif ($semester == 1)
                                    $grade = $assign ? (($assign->q1 + $assign->q2) / 2) : null;
                                elseif ($semester == 2)
                                    $grade = $assign ? (($assign->q3 + $assign->q4) / 2) : null;
                                else
                                    $grade = null;
                            @endphp
                            <td>{{ $grade ?? '-' }}</td>
                        @endforeach
                        <td class="avg-col">{{ $allAverages[$student->id] ?? '-' }}</td>
                        <td class="rank-col">{{ $ranks[$student->id] ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        @endforeach
    </table>

    <!-- Document Footer -->
    <div class="document-footer">
        <div class="document-notes">
            <strong>Official Document Notes:</strong><br>
            • This is an official consolidated grade sheet generated by the SpenSys Enrollment System<br>
            • All grades are final and have been verified by the subject teachers<br>
            • Rankings are based on general weighted average across all subjects<br>
            • Any discrepancies should be reported to the Academic Office immediately
        </div>

        <div class="signature-section">
            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-label">Prepared By<br>Class Adviser</div>
            </div>
            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-label">Reviewed & Approved By<br>Academic Coordinator</div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 25px; font-size: 7pt; color: #666;">
            Document ID: NNHS-GRADES-{{ strtoupper(substr(md5($section->name . now()), 0, 8)) }}<br>
            Generated on {{ now()->format('F j, Y \a\t g:i A') }} | SpenSys Enrollment System v1.0
        </div>
    </div>

</body>

</html>