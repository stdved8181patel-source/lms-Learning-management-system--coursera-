<?php $__env->startSection('content'); ?>
<?php $title = 'Subjects'; ?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="mb-0 fw-bold">Subject Management</h4>
    <a href="<?php echo e(route('admin.subjects.create')); ?>" class="btn btn-primary-custom">
        <i class="bi bi-plus-lg me-1"></i> Add Subject
    </a>
</div>

<!-- Search Bar -->
<div class="card-custom mb-4">
    <div class="card-body p-3">
        <form action="<?php echo e(route('admin.subjects.index')); ?>" method="GET">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control" placeholder="Search by subject name or code..." value="<?php echo e(request('search')); ?>">
                <button type="submit" class="btn btn-primary-custom">Search</button>
                <?php if(request('search')): ?>
                    <a href="<?php echo e(route('admin.subjects.index')); ?>" class="btn btn-outline-secondary">Clear</a>
                <?php endif; ?>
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
                    <?php $__empty_1 = true; $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($loop->iteration + ($subjects->currentPage() - 1) * $subjects->perPage()); ?></td>
                            <td class="fw-semibold"><?php echo e($subject->name); ?></td>
                            <td><span class="badge bg-light text-dark"><?php echo e($subject->code); ?></span></td>
                            <td><?php echo e($subject->created_at->format('d M Y')); ?></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="<?php echo e(route('admin.subjects.edit', $subject)); ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="<?php echo e(route('admin.subjects.destroy', $subject)); ?>" method="POST" onsubmit="return confirm('Delete this subject?');">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="bi bi-book" style="font-size:2rem;"></i>
                                <p class="mt-2 mb-0">No subjects found.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if($subjects->hasPages()): ?>
        <div class="card-footer bg-white border-top p-3"><?php echo e($subjects->links()); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ved Patel\Desktop\my laravel learning managment system\resources\views/admin/subjects/index.blade.php ENDPATH**/ ?>