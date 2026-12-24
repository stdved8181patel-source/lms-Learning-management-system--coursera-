@extends('admin.layouts.app')
@section('content')
@php $title = 'Attendance'; @endphp

<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="mb-0 fw-bold">Attendance Records</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.attendance.export-pdf', request()->query()) }}" class="btn btn-outline-danger">
            <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
        </a>
        <a href="{{ route('admin.attendance.create') }}" class="btn btn-primary-custom">
            <i class="bi bi-plus-lg me-1"></i> Mark Attendance
        </a>
    </div>
</div>

<!-- Filters -->
<div class="card-custom mb-4">
    <div class="card-body p-3">
        <form action="{{ route('admin.attendance.index') }}" method="GET">
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Date</label>
                    <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Student</label>
                    <select name="student_id" class="form-select form-select-sm">
                        <option value="">All Students</option>
                        @foreach($students as $s)
                            <option value="{{ $s->id }}" {{ request('student_id') == $s->id ? 'selected' : '' }}>{{ $s->user->name ?? 'N/A' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Subject</label>
                    <select name="subject_id" class="form-select form-select-sm">
                        <option value="">All Subjects</option>
                        @foreach($subjects as $sub)
                            <option value="{{ $sub->id }}" {{ request('subject_id') == $sub->id ? 'selected' : '' }}>{{ $sub->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">All</option>
                        <option value="present" {{ request('status') === 'present' ? 'selected' : '' }}>Present</option>
                        <option value="absent" {{ request('status') === 'absent' ? 'selected' : '' }}>Absent</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <div class="d-flex gap-1">
                        <button type="submit" class="btn btn-primary-custom btn-sm flex-fill">Filter</button>
                        <a href="{{ route('admin.attendance.index') }}" class="btn btn-outline-secondary btn-sm">Clear</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Attendance Table -->
<div class="card-custom">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Student</th>
                        <th>Subject</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $att)
                        <tr>
                            <td>{{ $loop->iteration + ($attendances->currentPage() - 1) * $attendances->perPage() }}</td>
                            <td class="fw-semibold">{{ $att->student->user->name ?? 'N/A' }}</td>
                            <td>{{ $att->subject->name ?? 'N/A' }}</td>
                            <td>{{ $att->date ? $att->date->format('d M Y') : 'N/A' }}</td>
                            <td>{{ $att->time ?? '-' }}</td>
                            <td>
                                <span class="{{ $att->status === 'present' ? 'badge-present' : 'badge-absent' }}">
                                    {{ ucfirst($att->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.attendance.edit', $att) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('admin.attendance.destroy', $att) }}" method="POST" onsubmit="return confirm('Delete this record?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-calendar-x" style="font-size:2rem;"></i>
                                <p class="mt-2 mb-0">No attendance records found.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($attendances->hasPages())
        <div class="card-footer bg-white border-top p-3">{{ $attendances->links() }}</div>
    @endif
</div>
@endsection
