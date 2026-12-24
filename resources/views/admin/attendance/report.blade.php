@extends('admin.layouts.app')
@section('content')
@php $title = 'Attendance Reports'; @endphp

<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="mb-0 fw-bold"><i class="bi bi-bar-chart-fill me-2"></i>Attendance Reports</h4>
</div>

<!-- Monthly Trend Chart -->
<div class="card-custom mb-4">
    <div class="card-header"><i class="bi bi-graph-up me-2"></i>Monthly Attendance Trend (Last 6 Months)</div>
    <div class="card-body p-3">
        <canvas id="monthlyTrendChart" height="80"></canvas>
    </div>
</div>

<div class="row g-4">
    <!-- Subject-wise Stats -->
    <div class="col-lg-6">
        <div class="card-custom">
            <div class="card-header"><i class="bi bi-book me-2"></i>Subject-wise Attendance</div>
            <div class="card-body p-3">
                <canvas id="subjectChart" height="200"></canvas>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr><th>Subject</th><th>Total</th><th>Present</th><th>Absent</th><th>%</th></tr>
                        </thead>
                        <tbody>
                            @foreach($subjects as $sub)
                                @php $pct = $sub->attendances_count > 0 ? round(($sub->present_count / $sub->attendances_count) * 100, 1) : 0; @endphp
                                <tr>
                                    <td class="fw-semibold">{{ $sub->name }}</td>
                                    <td>{{ $sub->attendances_count }}</td>
                                    <td class="text-success">{{ $sub->present_count }}</td>
                                    <td class="text-danger">{{ $sub->absent_count }}</td>
                                    <td>
                                        <span class="{{ $pct >= 75 ? 'badge-present' : 'badge-absent' }}">{{ $pct }}%</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Student-wise Stats -->
    <div class="col-lg-6">
        <div class="card-custom">
            <div class="card-header"><i class="bi bi-people me-2"></i>Student-wise Attendance</div>
            <div class="card-body p-3">
                <canvas id="studentChart" height="200"></canvas>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr><th>Student</th><th>Total</th><th>Present</th><th>Absent</th><th>%</th></tr>
                        </thead>
                        <tbody>
                            @foreach($students as $stu)
                                @php $pct = $stu->attendances_count > 0 ? round(($stu->present_count / $stu->attendances_count) * 100, 1) : 0; @endphp
                                <tr>
                                    <td class="fw-semibold">{{ $stu->user->name }}</td>
                                    <td>{{ $stu->attendances_count }}</td>
                                    <td class="text-success">{{ $stu->present_count }}</td>
                                    <td class="text-danger">{{ $stu->absent_count }}</td>
                                    <td>
                                        <span class="{{ $pct >= 75 ? 'badge-present' : 'badge-absent' }}">{{ $pct }}%</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Monthly Trend Line Chart
    new Chart(document.getElementById('monthlyTrendChart').getContext('2d'), {
        type: 'line',
        data: {
            labels: {!! json_encode(collect($monthlyData)->pluck('month')) !!},
            datasets: [
                {
                    label: 'Attendance %',
                    data: {!! json_encode(collect($monthlyData)->pluck('percentage')) !!},
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79,70,229,0.1)',
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointBackgroundColor: '#4f46e5',
                },
                {
                    label: 'Present',
                    data: {!! json_encode(collect($monthlyData)->pluck('present')) !!},
                    borderColor: '#10b981',
                    backgroundColor: 'transparent',
                    tension: 0.4,
                    borderDash: [5, 5],
                },
                {
                    label: 'Absent',
                    data: {!! json_encode(collect($monthlyData)->pluck('absent')) !!},
                    borderColor: '#ef4444',
                    backgroundColor: 'transparent',
                    tension: 0.4,
                    borderDash: [5, 5],
                }
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'top' } },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } },
                x: { grid: { display: false } }
            }
        }
    });

    // Subject-wise Bar Chart
    new Chart(document.getElementById('subjectChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($subjects->pluck('name')) !!},
            datasets: [
                { label: 'Present', data: {!! json_encode($subjects->pluck('present_count')) !!}, backgroundColor: 'rgba(16,185,129,0.8)', borderRadius: 4 },
                { label: 'Absent', data: {!! json_encode($subjects->pluck('absent_count')) !!}, backgroundColor: 'rgba(239,68,68,0.8)', borderRadius: 4 }
            ]
        },
        options: {
            responsive: true, plugins: { legend: { position: 'top' } },
            scales: { y: { beginAtZero: true }, x: { grid: { display: false } } }
        }
    });

    // Student-wise Horizontal Bar Chart (top 10)
    const topStudents = {!! json_encode($students->take(10)) !!};
    new Chart(document.getElementById('studentChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: topStudents.map(s => s.user.name),
            datasets: [
                { label: 'Present', data: topStudents.map(s => s.present_count), backgroundColor: 'rgba(16,185,129,0.8)', borderRadius: 4 },
                { label: 'Absent', data: topStudents.map(s => s.absent_count), backgroundColor: 'rgba(239,68,68,0.8)', borderRadius: 4 }
            ]
        },
        options: {
            indexAxis: 'y',
            responsive: true, plugins: { legend: { position: 'top' } },
            scales: { x: { beginAtZero: true, stacked: true }, y: { stacked: true } }
        }
    });
</script>
@endsection
