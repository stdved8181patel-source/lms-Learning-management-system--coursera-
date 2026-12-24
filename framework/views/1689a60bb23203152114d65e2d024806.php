<?php $__env->startSection('content'); ?>
<?php $title = 'Subject-wise Attendance'; ?>

<h4 class="fw-bold mb-4"><i class="bi bi-book me-2"></i>Subject-wise Attendance</h4>

<div class="row g-4 mb-4">
    <?php $__currentLoopData = $subjectStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-6 col-lg-4">
            <div class="card-custom">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-bold mb-0"><?php echo e($sub->name); ?></h6>
                        <span class="badge <?php echo e($sub->percentage >= 75 ? 'bg-success' : ($sub->percentage >= 50 ? 'bg-warning' : 'bg-danger')); ?>">
                            <?php echo e($sub->percentage); ?>%
                        </span>
                    </div>
                    <div class="progress mb-3" style="height:8px;border-radius:4px;">
                        <div class="progress-bar" style="width:<?php echo e($sub->percentage); ?>%;background:<?php echo e($sub->percentage >= 75 ? '#10b981' : ($sub->percentage >= 50 ? '#f59e0b' : '#ef4444')); ?>;border-radius:4px;"></div>
                    </div>
                    <div class="d-flex justify-content-between small">
                        <span class="text-muted">Total: <strong><?php echo e($sub->total_classes); ?></strong></span>
                        <span class="text-success">Present: <strong><?php echo e($sub->present_count); ?></strong></span>
                        <span class="text-danger">Absent: <strong><?php echo e($sub->absent_count); ?></strong></span>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<?php if($subjectStats->count() > 0): ?>
<div class="card-custom">
    <div class="card-header"><i class="bi bi-bar-chart me-2"></i>Visual Comparison</div>
    <div class="card-body p-3">
        <canvas id="subjectChart" height="80"></canvas>
    </div>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    new Chart(document.getElementById('subjectChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($subjectStats->pluck('name')); ?>,
            datasets: [
                { label: 'Present', data: <?php echo json_encode($subjectStats->pluck('present_count')); ?>, backgroundColor: 'rgba(16,185,129,0.8)', borderRadius: 6 },
                { label: 'Absent', data: <?php echo json_encode($subjectStats->pluck('absent_count')); ?>, backgroundColor: 'rgba(239,68,68,0.8)', borderRadius: 6 }
            ]
        },
        options: {
            responsive: true, plugins: { legend: { position: 'top' } },
            scales: { y: { beginAtZero: true }, x: { grid: { display: false } } }
        }
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('student.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ved Patel\Desktop\my laravel learning managment system\resources\views/student/subject-attendance.blade.php ENDPATH**/ ?>