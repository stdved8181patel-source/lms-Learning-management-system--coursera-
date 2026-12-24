<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Attendance Report</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #4f46e5;
            padding-bottom: 15px;
        }
        .header h1 {
            color: #4f46e5;
            margin: 0;
            font-size: 24px;
        }
        .header p {
            color: #666;
            margin: 5px 0 0;
        }
        .meta {
            margin-bottom: 20px;
            font-size: 11px;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th {
            background: #4f46e5;
            color: #fff;
            padding: 10px 8px;
            text-align: left;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        td {
            padding: 8px;
            border-bottom: 1px solid #e2e8f0;
        }
        tr:nth-child(even) {
            background: #f8fafc;
        }
        .status-present {
            color: #059669;
            font-weight: bold;
        }
        .status-absent {
            color: #dc2626;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #999;
            border-top: 1px solid #e2e8f0;
            padding-top: 10px;
        }
        .summary {
            margin: 15px 0;
            padding: 10px;
            background: #f8fafc;
            border-radius: 4px;
        }
        .summary span {
            margin-right: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Attendance Report</h1>
        <p>Student Management System</p>
    </div>

    <div class="meta">
        <strong>Generated:</strong> {{ now()->format('d M Y, h:i A') }} |
        <strong>Total Records:</strong> {{ $attendances->count() }}
    </div>

    @php
        $presentCount = $attendances->where('status', 'present')->count();
        $absentCount = $attendances->where('status', 'absent')->count();
    @endphp

    <div class="summary">
        <span><strong>Present:</strong> {{ $presentCount }}</span>
        <span><strong>Absent:</strong> {{ $absentCount }}</span>
        <span><strong>Attendance Rate:</strong> {{ $attendances->count() > 0 ? round(($presentCount / $attendances->count()) * 100, 1) : 0 }}%</span>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Student Name</th>
                <th>Subject</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($attendances as $att)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $att->student->user->name ?? 'N/A' }}</td>
                    <td>{{ $att->subject->name ?? 'N/A' }}</td>
                    <td>{{ $att->date ? $att->date->format('d M Y') : 'N/A' }}</td>
                    <td>{{ $att->time ?? '-' }}</td>
                    <td class="status-{{ $att->status }}">{{ ucfirst($att->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        &copy; {{ date('Y') }} Student Management System - Generated automatically
    </div>
</body>
</html>
