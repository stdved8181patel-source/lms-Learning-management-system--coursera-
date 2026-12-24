<?php $__env->startSection('content'); ?>
<?php $title = 'Mark Attendance'; ?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="mb-0 fw-bold">Mark Attendance</h4>
    <a href="<?php echo e(route('admin.attendance.index')); ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a>
</div>

<div class="card-custom">
    <div class="card-body p-4">
        <form action="<?php echo e(route('admin.attendance.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Date <span class="text-danger">*</span></label>
                    <input type="date" name="date" class="form-control <?php $__errorArgs = ['date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('date', date('Y-m-d'))); ?>" required>
                    <?php $__errorArgs = ['date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Time</label>
                    <input type="time" name="time" class="form-control" value="<?php echo e(old('time', date('H:i'))); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Subject <span class="text-danger">*</span></label>
                    <select name="subject_id" class="form-select <?php $__errorArgs = ['subject_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                        <option value="">Select Subject</option>
                        <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($subject->id); ?>" <?php echo e(old('subject_id') == $subject->id ? 'selected' : ''); ?>>
                                <?php echo e($subject->name); ?> (<?php echo e($subject->code); ?>)
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['subject_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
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
                        <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($loop->iteration); ?></td>
                                <td class="fw-semibold"><?php echo e($student->user->name ?? 'N/A'); ?></td>
                                <td><?php echo e($student->roll_number); ?></td>
                                <td><?php echo e($student->class); ?></td>
                                <td>
                                    <div class="d-flex gap-3">
                                        <div class="form-check">
                                            <input class="form-check-input attendance-radio" type="radio" name="students[<?php echo e($student->id); ?>]" value="present" id="present_<?php echo e($student->id); ?>" checked>
                                            <label class="form-check-label text-success fw-semibold" for="present_<?php echo e($student->id); ?>">Present</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input attendance-radio" type="radio" name="students[<?php echo e($student->id); ?>]" value="absent" id="absent_<?php echo e($student->id); ?>">
                                            <label class="form-check-label text-danger fw-semibold" for="absent_<?php echo e($student->id); ?>">Absent</label>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    No students found. <a href="<?php echo e(route('admin.students.create')); ?>">Add students first.</a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if($students->count() > 0): ?>
                <button type="submit" class="btn btn-primary-custom btn-lg">
                    <i class="bi bi-check-lg me-1"></i> Save Attendance
                </button>
            <?php endif; ?>
        </form>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ved Patel\Desktop\my laravel learning managment system\resources\views/admin/attendance/create.blade.php ENDPATH**/ ?>