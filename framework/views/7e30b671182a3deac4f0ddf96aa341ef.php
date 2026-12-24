<?php $__env->startSection('content'); ?>
<?php $title = 'My Profile'; ?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-custom">
            <div class="card-body text-center p-4">
                <div class="mx-auto mb-3" style="width:100px;height:100px;border-radius:50%;background:linear-gradient(135deg,#0ea5e9,#38bdf8);display:flex;align-items:center;justify-content:center;font-size:2.5rem;color:#fff;font-weight:700;">
                    <?php echo e(strtoupper(substr($user->name, 0, 1))); ?>

                </div>
                <h4 class="fw-bold mb-1"><?php echo e($user->name); ?></h4>
                <p class="text-muted"><?php echo e($user->email); ?></p>
                <?php if($student): ?>
                    <span class="badge bg-primary"><?php echo e($student->class); ?> <?php echo e($student->section ? '- ' . $student->section : ''); ?></span>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card-custom">
            <div class="card-header"><i class="bi bi-person-vcard me-2"></i>Profile Information</div>
            <div class="card-body p-4">
                <?php if($student): ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="text-muted small fw-semibold">Full Name</label>
                            <p class="fw-semibold mb-3"><?php echo e($user->name); ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small fw-semibold">Email</label>
                            <p class="fw-semibold mb-3"><?php echo e($user->email); ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small fw-semibold">Roll Number</label>
                            <p class="fw-semibold mb-3"><span class="badge bg-light text-dark fs-6"><?php echo e($student->roll_number); ?></span></p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small fw-semibold">Class & Section</label>
                            <p class="fw-semibold mb-3"><?php echo e($student->class); ?> <?php echo e($student->section ? '(' . $student->section . ')' : ''); ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small fw-semibold">Phone</label>
                            <p class="fw-semibold mb-3"><?php echo e($student->phone ?? 'Not provided'); ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small fw-semibold">Date of Birth</label>
                            <p class="fw-semibold mb-3"><?php echo e($student->date_of_birth ? \Carbon\Carbon::parse($student->date_of_birth)->format('d M Y') : 'Not provided'); ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small fw-semibold">Gender</label>
                            <p class="fw-semibold mb-3"><?php echo e(ucfirst($student->gender ?? 'Not provided')); ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small fw-semibold">Joined</label>
                            <p class="fw-semibold mb-3"><?php echo e($user->created_at->format('d M Y')); ?></p>
                        </div>
                        <div class="col-12">
                            <label class="text-muted small fw-semibold">Address</label>
                            <p class="fw-semibold mb-0"><?php echo e($student->address ?? 'Not provided'); ?></p>
                        </div>
                    </div>
                <?php else: ?>
                    <p class="text-muted">Profile not set up yet. Contact admin.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('student.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ved Patel\Desktop\my laravel learning managment system\resources\views/student/profile.blade.php ENDPATH**/ ?>