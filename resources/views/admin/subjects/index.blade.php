@extends('admin.layouts.app')
@section('content')
@php $title = 'Subjects'; @endphp

<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="mb-0 fw-bold">Subject Management</h4>
    <a href="{{ route('admin.subjects.create') }}" class="btn btn-primary-custom">
        <i class="bi bi-plus-lg me-1"></i> Add Subject
    </a>
</div>

<!-- Search Bar -->
<div class="card-custom mb-4">
    <div class="card-body p-3">
        <form action="{{ route('admin.subjects.index') }}" method="GET">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control" placeholder="Search by subject name or code..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary-custom">Search</button>
                @if(request('search'))
                    <a href="{{ route('admin.subjects.index') }}" class="btn btn-outline-secondary">Clear</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card-custom">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Subject Name</th>
                        <th>Subject Code</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subjects as $subject)
                        <tr>
                            <td>{{ $loop->iteration + ($subjects->currentPage() - 1) * $subjects->perPage() }}</td>
                            <td class="fw-semibold">{{ $subject->name }}</td>
                            <td><span class="badge bg-light text-dark">{{ $subject->code }}</span></td>
                            <td>{{ $subject->created_at->format('d M Y') }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.subjects.edit', $subject) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.subjects.destroy', $subject) }}" method="POST" onsubmit="return confirm('Delete this subject?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="bi bi-book" style="font-size:2rem;"></i>
                                <p class="mt-2 mb-0">No subjects found.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($subjects->hasPages())
        <div class="card-footer bg-white border-top p-3">{{ $subjects->links() }}</div>
    @endif
</div>
@endsection
