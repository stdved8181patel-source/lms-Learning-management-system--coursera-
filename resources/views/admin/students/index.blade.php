@extends('admin.layouts.app')
@section('content')
@php $title = 'Students'; @endphp

<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="mb-0 fw-bold">Student Management</h4>
    <a href="{{ route('admin.students.create') }}" class="btn btn-primary-custom">
        <i class="bi bi-plus-lg me-1"></i> Add Student
    </a>
</div>

<!-- Search Bar -->
<div class="card-custom mb-4">
    <div class="card-body p-3">
        <form action="{{ route('admin.students.index') }}" method="GET">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control" placeholder="Search by name, email, roll number, or class..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary-custom">Search</button>
                @if(request('search'))
                    <a href="{{ route('admin.students.index') }}" class="btn btn-outline-secondary">Clear</a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Students Table -->
<div class="card-custom">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Roll No.</th>
                        <th>Class</th>
                        <th>Section</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        <tr>
                            <td>{{ $loop->iteration + ($students->currentPage() - 1) * $students->perPage() }}</td>
                            <td class="fw-semibold">{{ $student->user->name }}</td>
                            <td>{{ $student->user->email }}</td>
                            <td><span class="badge bg-light text-dark">{{ $student->roll_number }}</span></td>
                            <td>{{ $student->class }}</td>
                            <td>{{ $student->section ?? '-' }}</td>
                            <td>{{ $student->phone ?? '-' }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.students.show', $student) }}" class="btn btn-sm btn-outline-info" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.students.destroy', $student) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this student?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-people" style="font-size:2rem;"></i>
                                <p class="mt-2 mb-0">No students found.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($students->hasPages())
        <div class="card-footer bg-white border-top p-3">
            {{ $students->links() }}
        </div>
    @endif
</div>
@endsection
