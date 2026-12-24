<?php $__env->startSection('content'); ?>
<?php $title = 'Student Details'; ?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="mb-0 fw-bold">Student Profile</h4>
    <div class="d-flex gap-2">
        <a href="<?php echo e(route('admin.students.edit', $student)); ?>" class="btn btn-outline-warning"><i class="bi bi-pencil me-1"></i> Edit</a>
        <a href="<?php echo e(route('admin.students.index')); ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a>
    </div>
</div>

<div class="row g-4">
    <!-- Student Info Card -->
    <div class="col-lg-4">
        <div class="card-custom">
            <div class="card-body text-center p-4">
                <div class="mx-auto mb-3" style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,#4f46e5,#6366f1);display:flex;align-items:center;justify-content:center;font-size:2rem;color:#fff;font-weight:700;">
                    <?php echo e(strtoupper(substr($student->user->name, 0, 1))); ?>

                </div>
                <h5 class="fw-bold mb-1"><?php echo e($student->user->name); ?></h5>
                <p class="text-muted mb-3"><?php echo e($student->user->email); ?></p>
                <hr>
                <div class="text-start">
                    <div class="mb-2"><strong>Roll No:</strong> <span class="badge bg-light text-dark"><?php echo e($student->roll_number); ?></span></div>
                    <div class="mb-2"><strong>Class:</strong> <?php echo e($student->class); ?></div>
                    <div class="mb-2"><strong>Section:</strong> <?php echo e($student->section ?? '-'); ?></div>
                    <div class="mb-2"><strong>Phone:</strong> <?php echo e($student->phone ?? '-'); ?></div>
                    <div class="mb-2"><strong>DOB:</strong> <?php echo e($student->date_of_birth ? \Carbon\Carbon::parse($student->date_of_birth)->format('d M Y') : '-'); ?></div>
                    <div class="mb-2"><strong>Gender:</strong> <?php echo e(ucfirst($student->gender ?? '-')); ?></div>
                    <div><strong>Address:</strong> <?php echo e($student->address ?? '-'); ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Summary -->
    <div class="col-lg-8">
        <?php
            $totalAtt = $student->attendances->count();
            $presentAtt = $student->attendances->where('status', 'present')->count();
            $absentAtt = $totalAtt - $presentAtt;
            $percentage = $totalAtt > 0 ? round(($presentAtt / $totalAtt) * 100, 1) : 0;
        ?>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="stat-card text-center">
                    <div class="stat-value text-primary"><?php echo e($totalAtt); ?></div>
                    <div class="stat-label">Total Classes</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card text-center">
                    <div class="stat-value text-success"><?php echo e($presentAtt); ?></div>
                    <div class="stat-label">Present</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card text-center">
                    <div class="stat-value text-danger"><?php echo e($absentAtt); ?></div>
                    <div class="stat-label">Absent</div>
                </div>
            </div>
        </div>

        <!-- Attendance Percentage Bar -->
        <div class="card-custom mb-4">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between mb-2">
                    <span class="fw-semibold">Overall Attendance</span>
                    <span class="fw-bold" style="color:<?php echo e($percentage >= 75 ? '#10b981' : ($percentage >= 50 ? '#f59e0b' : '#ef4444')); ?>"><?php echo e($percentage); ?>%</span>
                </div>
                <div class="progress" style="height:12px;border-radius:8px;">
                    <div class="progress-bar" role="progressbar" style="width:<?php echo e($percentage); ?>%;background:<?php echo e($percentage >= 75 ? '#10b981' : ($percentage >= 50 ? '#f59e0b' : '#ef4444')); ?>;border-radius:8px;"></div>
                </div>
            </div>
        </div>

        <!-- Recent Attendance -->
        <div class="card-custom">
            <div class="card-header"><i class="bi bi-calendar-check me-2"></i>Recent Attendance</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom table-hover mb-0">
                        <thead>
                            <tr><th>Subject</th><th>Date</th><th>Time</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $student->attendances->sortByDesc('date')->take(15); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $att): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($att->subject->name ?? 'N/A'); ?></td>
                                    <td><?php echo e($att->date->format('d M Y')); ?></td>
                                    <td><?php echo e($att->time ?? '-'); ?></td>
                                    <td><span class="<?php echo e($att->status === 'present' ? 'badge-present' : 'badge-absent'); ?>"><?php echo e(ucfirst($att->status)); ?></span></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="4" class="text-center text-muted py-3">No attendance records.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ved Patel\Desktop\my laravel learning managment system\resources\views/admin/students/show.blade.php ENDPATH**/ ?>