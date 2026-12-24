@extends('admin.layouts.app')
@section('content')
@php $title = 'Mark Attendance'; @endphp

<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="mb-0 fw-bold">Mark Attendance</h4>
    <a href="{{ route('admin.attendance.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a>
</div>

<div class="card-custom">
    <div class="card-body p-4">
        <form action="{{ route('admin.attendance.store') }}" method="POST">
            @csrf

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Date <span class="text-danger">*</span></label>
                    <input type="date" name="date" class="form-control @error('date') is-invalid @enderror" value="{{ old('date', date('Y-m-d')) }}" required>
                    @error('date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Time</label>
                    <input type="time" name="time" class="form-control" value="{{ old('time', date('H:i')) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Subject <span class="text-danger">*</span></label>
                    <select name="subject_id" class="form-select @error('subject_id') is-invalid @enderror" required>
                        <option value="">Select Subject</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                                {{ $subject->name }} ({{ $subject->code }})
                            </option>
                        @endforeach
                    </select>
                    @error('subject_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <hr class="my-3">

            <!-- Quick Actions -->
            <div class="d-flex gap-2 mb-3">
                <button type="button" class="btn btn-sm btn-outline-success" onclick="markAll('present')">
                    <i class="bi bi-check-all me-1"></i> Mark All Present
                </button>
                <button type="button" class="btn btn-sm btn-outline-danger" onclick="markAll('absent')">
                    <i class="bi bi-x-lg me-1"></i> Mark All Absent
                </button>
            </div>

            <!-- Students List for Attendance -->
            <div class="table-responsive">
                <table class="table table-custom table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Student Name</th>
                            <th>Roll No.</th>
                            <th>Class</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $student->user->name ?? 'N/A' }}</td>
                                <td>{{ $student->roll_number }}</td>
                                <td>{{ $student->class }}</td>
                                <td>
                                    <div class="d-flex gap-3">
                                        <div class="form-check">
                                            <input class="form-check-input attendance-radio" type="radio" name="students[{{ $student->id }}]" value="present" id="present_{{ $student->id }}" checked>
                                            <label class="form-check-label text-success fw-semibold" for="present_{{ $student->id }}">Present</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input attendance-radio" type="radio" name="students[{{ $student->id }}]" value="absent" id="absent_{{ $student->id }}">
                                            <label class="form-check-label text-danger fw-semibold" for="absent_{{ $student->id }}">Absent</label>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    No students found. <a href="{{ route('admin.students.create') }}">Add students first.</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($students->count() > 0)
                <button type="submit" class="btn btn-primary-custom btn-lg">
                    <i class="bi bi-check-lg me-1"></i> Save Attendance
                </button>
            @endif
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // Mark all students as present or absent
    function markAll(status) {
        document.querySelectorAll('.attendance-radio').forEach(radio => {
            if (radio.value === status) {
                radio.checked = true;
            }
        });
    }
</script>
@endsection
