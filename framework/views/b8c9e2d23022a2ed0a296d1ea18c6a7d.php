<?php $__env->startSection('content'); ?>
<?php $title = 'Date-wise Attendance'; ?>

<h4 class="fw-bold mb-4"><i class="bi bi-calendar3 me-2"></i>Date-wise Attendance</h4>

<!-- Filters -->
<div class="card-custom mb-4">
    <div class="card-body p-3">
        <form action="<?php echo e(route('student.date-attendance')); ?>" method="GET">
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Subject</label>
                    <select name="subject_id" class="form-select form-select-sm">
                        <option value="">All Subjects</option>
                        <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($sub->id); ?>" <?php echo e(request('subject_id') == $sub->id ? 'selected' : ''); ?>><?php echo e($sub->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">From Date</label>
                    <input type="date" name="from_date" class="form-control form-control-sm" value="<?php echo e(request('from_date')); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">To Date</label>
                    <input type="date" name="to_date" class="form-control form-control-sm" value="<?php echo e(request('to_date')); ?>">
                </div>
                <div class="col-md-3">
                    <div class="d-flex gap-1">
                        <button type="submit" class="btn btn-primary-custom btn-sm flex-fill">Filter</button>
                        <a href="<?php echo e(route('student.date-attendance')); ?>" class="btn btn-outline-secondary btn-sm">Clear</a>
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
                        <th>Date</th>
                        <th>Subject</th>
                        <th>Time</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $attendances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $att): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($loop->iteration + ($attendances->currentPage() - 1) * $attendances->perPage()); ?></td>
                            <td><?php echo e($att->date->format('d M Y (l)')); ?></td>
                            <td class="fw-semibold"><?php echo e($att->subject->name); ?></td>
                            <td><?php echo e($att->time ?? '-'); ?></td>
                            <td>
                                <span class="<?php echo e($att->status === 'present' ? 'badge-present' : 'badge-absent'); ?>">
                                    <i class="bi <?php echo e($att->status === 'present' ? 'bi-check-circle' : 'bi-x-circle'); ?> me-1"></i>
                                    <?php echo e(ucfirst($att->status)); ?>

                                </span>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="bi bi-calendar-x" style="font-size:2rem;"></i>
                                <p class="mt-2 mb-0">No attendance records found for the selected filters.</p>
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

<?php echo $__env->make('student.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ved Patel\Desktop\my laravel learning managment system\resources\views/student/date-attendance.blade.php ENDPATH**/ ?>