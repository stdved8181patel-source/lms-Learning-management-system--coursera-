<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
            <h2 class="font-semibold text-2xl text-white/90 leading-tight">
                <?php echo e(__('Manage Users')); ?>

            </h2>
            <form action="<?php echo e(route('admin.users.index')); ?>" method="GET" class="flex items-center space-x-2">
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Search by name or email..." class="border-2 border-white/10 focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100 rounded-xl px-4 py-2 text-sm transition-all">
                <select name="role" class="border-2 border-white/10 focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100 rounded-xl px-4 py-2 text-sm transition-all">
                    <option value="">All Roles</option>
                    <option value="admin" <?php echo e(request('role') == 'admin' ? 'selected' : ''); ?>>Admin</option>
                    <option value="instructor" <?php echo e(request('role') == 'instructor' ? 'selected' : ''); ?>>Instructor</option>
                    <option value="student" <?php echo e(request('role') == 'student' ? 'selected' : ''); ?>>Student</option>
                </select>
                <button type="submit" class="px-6 py-2 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 transition-all">Filter</button>
            </form>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12 bg-transparent min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 rounded-3xl shadow-sm border border-white/10 overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-transparent border-b border-white/10">
                        <tr>
                            <th class="px-6 py-4 text-xs font-black text-white/50 uppercase tracking-widest">User</th>
                            <th class="px-6 py-4 text-xs font-black text-white/50 uppercase tracking-widest">Role</th>
                            <th class="px-6 py-4 text-xs font-black text-white/50 uppercase tracking-widest">Status</th>
                            <th class="px-6 py-4 text-xs font-black text-white/50 uppercase tracking-widest text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-transparent transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center font-bold">
                                            <?php echo e(substr($user->name, 0, 1)); ?>

                                        </div>
                                        <div>
                                            <div class="font-bold text-white/90"><?php echo e($user->name); ?></div>
                                            <div class="text-xs text-white/50"><?php echo e($user->email); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest border <?php echo e($user->role === 'admin' ? 'bg-red-50 text-red-600 border-red-100' : ($user->role === 'instructor' ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : 'bg-blue-50 text-blue-600 border-blue-100')); ?>">
                                        <?php echo e($user->role); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <form action="<?php echo e(route('admin.users.update', $user)); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>
                                        <select name="status" onchange="this.form.submit()" class="text-xs font-bold rounded-lg border-white/10 focus:border-indigo-400 focus:ring-0 transition-all <?php echo e($user->status === 'active' ? 'text-green-600 bg-green-50' : ($user->status === 'pending' ? 'text-yellow-600 bg-yellow-50' : 'text-red-600 bg-red-50')); ?>">
                                            <option value="pending" <?php echo e($user->status === 'pending' ? 'selected' : ''); ?>>Pending</option>
                                            <option value="active" <?php echo e($user->status === 'active' ? 'selected' : ''); ?>>Active</option>
                                            <option value="suspended" <?php echo e($user->status === 'suspended' ? 'selected' : ''); ?>>Suspended</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <form action="<?php echo e(route('admin.users.destroy', $user)); ?>" method="POST" class="inline" onsubmit="return confirm('Delete this user?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="p-2 text-red-400 hover:text-red-600 transition-colors <?php echo e($user->id === auth()->id() ? 'opacity-20 cursor-not-allowed' : ''); ?>" <?php echo e($user->id === auth()->id() ? 'disabled' : ''); ?>>
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-white/60 italic">No users found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                <div class="px-6 py-4 bg-transparent">
                    <?php echo e($users->links()); ?>

                </div>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\Users\Ved Patel\Desktop\my laravel learning managment system\resources\views/admin/users/index.blade.php ENDPATH**/ ?>