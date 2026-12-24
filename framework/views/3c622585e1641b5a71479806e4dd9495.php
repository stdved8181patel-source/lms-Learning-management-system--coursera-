<?php $__env->startSection('content'); ?>
<?php $title = 'Students'; ?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="mb-0 fw-bold">Student Management</h4>
    <a href="<?php echo e(route('admin.students.create')); ?>" class="btn btn-primary-custom">
        <i class="bi bi-plus-lg me-1"></i> Add Student
    </a>
</div>

<!-- Search Bar -->
<div class="card-custom mb-4">
    <div class="card-body p-3">
        <form action="<?php echo e(route('admin.students.index')); ?>" method="GET">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control" placeholder="Search by name, email, roll number, or class..." value="<?php echo e(request('search')); ?>">
                <button type="submit" class="btn btn-primary-custom">Search</button>
                <?php if(request('search')): ?>
                    <a href="<?php echo e(route('admin.students.index')); ?>" class="btn btn-outline-secondary">Clear</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- Students Table -->
<div class="card-custom">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Roll No.</th>
                        <th>Class</th>
                        <th>Section</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($loop->iteration + ($students->currentPage() - 1) * $students->perPage()); ?></td>
                            <td class="fw-semibold"><?php echo e($student->user->name); ?></td>
                            <td><?php echo e($student->user->email); ?></td>
                            <td><span class="badge bg-light text-dark"><?php echo e($student->roll_number); ?></span></td>
                            <td><?php echo e($student->class); ?></td>
                            <td><?php echo e($student->section ?? '-'); ?></td>
                            <td><?php echo e($student->phone ?? '-'); ?></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="<?php echo e(route('admin.students.show', $student)); ?>" class="btn btn-sm btn-outline-info" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?php echo e(route('admin.students.edit', $student)); ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="<?php echo e(route('admin.students.destroy', $student)); ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this student?');">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-people" style="font-size:2rem;"></i>
                                <p class="mt-2 mb-0">No students found.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if($students->hasPages()): ?>
        <div class="card-footer bg-white border-top p-3">
            <?php echo e($students->links()); ?>

        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ved Patel\Desktop\my laravel learning managment system\resources\views/admin/students/index.blade.php ENDPATH**/ ?>