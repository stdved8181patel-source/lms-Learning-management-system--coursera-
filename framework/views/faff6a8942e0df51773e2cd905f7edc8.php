<?php $__env->startSection('content'); ?>
<?php $title = 'Attendance'; ?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="mb-0 fw-bold">Attendance Records</h4>
    <div class="d-flex gap-2">
        <a href="<?php echo e(route('admin.attendance.export-pdf', request()->query())); ?>" class="btn btn-outline-danger">
            <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
        </a>
        <a href="<?php echo e(route('admin.attendance.create')); ?>" class="btn btn-primary-custom">
            <i class="bi bi-plus-lg me-1"></i> Mark Attendance
        </a>
    </div>
</div>

<!-- Filters -->
<div class="card-custom mb-4">
    <div class="card-body p-3">
        <form action="<?php echo e(route('admin.attendance.index')); ?>" method="GET">
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Date</label>
                    <input type="date" name="date" class="form-control form-control-sm" value="<?php echo e(request('date')); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Student</label>
                    <select name="student_id" class="form-select form-select-sm">
                        <option value="">All Students</option>
                        <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($s->id); ?>" <?php echo e(request('student_id') == $s->id ? 'selected' : ''); ?>><?php echo e($s->user->name ?? 'N/A'); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Subject</label>
                    <select name="subject_id" class="form-select form-select-sm">
                        <option value="">All Subjects</option>
                        <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($sub->id); ?>" <?php echo e(request('subject_id') == $sub->id ? 'selected' : ''); ?>><?php echo e($sub->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">All</option>
                        <option value="present" <?php echo e(request('status') === 'present' ? 'selected' : ''); ?>>Present</option>
                        <option value="absent" <?php echo e(request('status') === 'absent' ? 'selected' : ''); ?>>Absent</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <div class="d-flex gap-1">
                        <button type="submit" class="btn btn-primary-custom btn-sm flex-fill">Filter</button>
                        <a href="<?php echo e(route('admin.attendance.index')); ?>" class="btn btn-outline-secondary btn-sm">Clear</a>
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
                    <?php $__empty_1 = true; $__currentLoopData = $attendances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $att): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($loop->iteration + ($attendances->currentPage() - 1) * $attendances->perPage()); ?></td>
                            <td class="fw-semibold"><?php echo e($att->student->user->name ?? 'N/A'); ?></td>
                            <td><?php echo e($att->subject->name ?? 'N/A'); ?></td>
                            <td><?php echo e($att->date ? $att->date->format('d M Y') : 'N/A'); ?></td>
                            <td><?php echo e($att->time ?? '-'); ?></td>
                            <td>
                                <span class="<?php echo e($att->status === 'present' ? 'badge-present' : 'badge-absent'); ?>">
                                    <?php echo e(ucfirst($att->status)); ?>

                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="<?php echo e(route('admin.attendance.edit', $att)); ?>" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                    <form action="<?php echo e(route('admin.attendance.destroy', $att)); ?>" method="POST" onsubmit="return confirm('Delete this record?');">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-calendar-x" style="font-size:2rem;"></i>
                                <p class="mt-2 mb-0">No attendance records found.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if($attendances->hasPages()): ?>
        <div class="card-footer bg-white border-top p-3"><?php echo e($attendances->links()); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ved Patel\Desktop\my laravel learning managment system\resources\views/admin/attendance/index.blade.php ENDPATH**/ ?>