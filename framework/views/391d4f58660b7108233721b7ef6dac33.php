

<?php $__env->startSection('content'); ?>
<?php $title = 'Dashboard'; ?>

<?php if($student === null): ?>
<div class="alert alert-warning d-flex align-items-center rounded-3">
    <i class="bi bi-info-circle-fill me-2"></i>
    <div>Your student profile is not set up yet. Please contact the admin to create your profile.</div>
</div>
<?php else: ?>


<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-calendar-check"></i></div>
                <div>
                    <div class="stat-value"><?php echo e($totalClasses); ?></div>
                    <div class="stat-label">Total Classes</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-check-circle"></i></div>
                <div>
                    <div class="stat-value"><?php echo e($presentCount); ?></div>
                    <div class="stat-label">Present</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-danger bg-opacity-10 text-danger"><i class="bi bi-x-circle"></i></div>
                <div>
                    <div class="stat-value"><?php echo e($absentCount); ?></div>
                    <div class="stat-label">Absent</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon <?php echo e($attendancePercentage >= 75 ? 'bg-success bg-opacity-10 text-success' : 'bg-warning bg-opacity-10 text-warning'); ?>">
                    <i class="bi bi-percent"></i>
                </div>
                <div>
                    <div class="stat-value"><?php echo e($attendancePercentage); ?>%</div>
                    <div class="stat-label">Attendance</div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="row g-4 mb-4">
    
    <div class="col-lg-4">
        <div class="card-custom h-100">
            <div class="card-header"><i class="bi bi-person-badge me-2"></i>Student Info</div>
            <div class="card-body p-4 text-center">
                <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:72px;height:72px;font-size:1.75rem;color:var(--primary);">
                    <?php echo e(strtoupper(substr($student->user->name ?? 'S', 0, 1))); ?>

                </div>
                <h5 class="fw-bold mb-1"><?php echo e($student->user->name ?? 'Student'); ?></h5>
                <p class="text-muted mb-3" style="font-size:0.85rem;"><?php echo e($student->user->email ?? ''); ?></p>
                <div class="d-flex justify-content-between border-top pt-3">
                    <div class="text-center"><div class="fw-bold text-primary"><?php echo e($student->roll_number); ?></div><div class="text-muted" style="font-size:0.75rem;">Roll No</div></div>
                    <div class="text-center"><div class="fw-bold text-primary"><?php echo e($student->class); ?></div><div class="text-muted" style="font-size:0.75rem;">Class</div></div>
                    <div class="text-center"><div class="fw-bold text-primary"><?php echo e($student->section ?? 'N/A'); ?></div><div class="text-muted" style="font-size:0.75rem;">Section</div></div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="col-lg-8">
        <div class="card-custom h-100">
            <div class="card-header"><i class="bi bi-bar-chart me-2"></i>Monthly Attendance</div>
            <div class="card-body p-3">
                <canvas id="monthlyChart" height="120"></canvas>
            </div>
        </div>
    </div>
</div>


<div class="card-custom">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clock-history me-2"></i>Recent Attendance</span>
        <a href="<?php echo e(route('student.date-attendance')); ?>" class="btn btn-sm btn-outline-primary">View All</a>
    </div>
    <div class="card-body p-0">
        <?php if($recentAttendance->count()): ?>
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead><tr><th>Date</th><th>Subject</th><th>Status</th></tr></thead>
                <tbody>
                    <?php $__currentLoopData = $recentAttendance; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $att): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e(\Carbon\Carbon::parse($att->date)->format('d M Y')); ?></td>
                        <td><?php echo e($att->subject->name ?? 'N/A'); ?></td>
                        <td>
                            <?php if($att->status === 'present'): ?>
                                <span class="badge-present">Present</span>
                            <?php else: ?>
                                <span class="badge-absent">Absent</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="text-center py-5 text-muted"><i class="bi bi-calendar-x fs-1 d-block mb-2"></i>No attendance records yet.</div>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<?php if($student !== null): ?>
<script>
const ctx = document.getElementById('monthlyChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode(array_column($monthlyData, 'month')); ?>,
        datasets: [
            { label: 'Present', data: <?php echo json_encode(array_column($monthlyData, 'present')); ?>, backgroundColor: 'rgba(16,185,129,0.7)', borderRadius: 6 },
            { label: 'Absent',  data: <?php echo json_encode(array_column($monthlyData, 'absent')); ?>, backgroundColor: 'rgba(239,68,68,0.6)',  borderRadius: 6 },
        ]
    },
    options: { responsive: true, plugins: { legend: { position: 'top' } }, scales: { x: { stacked: false }, y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});
</script>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('student.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ved Patel\Desktop\my laravel learning managment system\resources\views/student/portal-dashboard.blade.php ENDPATH**/ ?>