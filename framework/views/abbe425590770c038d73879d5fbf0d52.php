<?php $__env->startSection('content'); ?>
<?php $title = 'Edit Attendance'; ?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="mb-0 fw-bold">Edit Attendance Record</h4>
    <a href="<?php echo e(route('admin.attendance.index')); ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a>
</div>

<div class="card-custom">
    <div class="card-body p-4">
        <form action="<?php echo e(route('admin.attendance.update', $attendance)); ?>" method="POST">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Student <span class="text-danger">*</span></label>
                    <select name="student_id" class="form-select" required>
                        <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($student->id); ?>" <?php echo e($attendance->student_id == $student->id ? 'selected' : ''); ?>>
                                <?php echo e($student->user->name ?? 'N/A'); ?> (<?php echo e($student->roll_number); ?>)
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Subject <span class="text-danger">*</span></label>
                    <select name="subject_id" class="form-select" required>
                        <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($subject->id); ?>" <?php echo e($attendance->subject_id == $subject->id ? 'selected' : ''); ?>>
                                <?php echo e($subject->name); ?> (<?php echo e($subject->code); ?>)
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Date <span class="text-danger">*</span></label>
                    <input type="date" name="date" class="form-control" value="<?php echo e(old('date', $attendance->date ? $attendance->date->format('Y-m-d') : '')); ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Time</label>
                    <input type="time" name="time" class="form-control" value="<?php echo e(old('time', $attendance->time)); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        <option value="present" <?php echo e($attendance->status === 'present' ? 'selected' : ''); ?>>Present</option>
                        <option value="absent" <?php echo e($attendance->status === 'absent' ? 'selected' : ''); ?>>Absent</option>
                    </select>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom"><i class="bi bi-check-lg me-1"></i> Update</button>
                <a href="<?php echo e(route('admin.attendance.index')); ?>" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ved Patel\Desktop\my laravel learning managment system\resources\views/admin/attendance/edit.blade.php ENDPATH**/ ?>