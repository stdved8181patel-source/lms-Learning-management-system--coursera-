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
        <h2 class="font-semibold text-2xl text-red-800 leading-tight">
            <?php echo e(__('Admin Dashboard')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12 bg-transparent min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Users -->
                <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 p-6 rounded-2xl shadow-sm border border-white/10 transition-all hover:shadow-md">
                    <div class="flex items-center space-x-4">
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-xs text-white/50 uppercase font-black">Total Users</p>
                            <h3 class="text-2xl font-bold text-white/90"><?php echo e($stats['users']); ?></h3>
                        </div>
                    </div>
                </div>

                <!-- Instructors -->
                <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 p-6 rounded-2xl shadow-sm border border-white/10 transition-all hover:shadow-md">
                    <div class="flex items-center space-x-4">
                        <div class="p-3 bg-green-100 rounded-lg">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                        <div>
                            <p class="text-xs text-white/50 uppercase font-black">Instructors</p>
                            <h3 class="text-2xl font-bold text-white/90"><?php echo e($stats['instructors']); ?></h3>
                        </div>
                    </div>
                </div>

                <!-- Courses -->
                <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 p-6 rounded-2xl shadow-sm border border-white/10 transition-all hover:shadow-md">
                    <div class="flex items-center space-x-4">
                        <div class="p-3 bg-purple-100 rounded-lg">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        </div>
                        <div>
                            <p class="text-xs text-white/50 uppercase font-black">Total Courses</p>
                            <h3 class="text-2xl font-bold text-white/90"><?php echo e($stats['courses']); ?></h3>
                        </div>
                    </div>
                </div>

                <!-- Enrollments -->
                <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 p-6 rounded-2xl shadow-sm border border-white/10 transition-all hover:shadow-md">
                    <div class="flex items-center space-x-4">
                        <div class="p-3 bg-yellow-100 rounded-lg">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        </div>
                        <div>
                            <p class="text-xs text-white/50 uppercase font-black">Enrollments</p>
                            <h3 class="text-2xl font-bold text-white/90"><?php echo e($stats['enrollments']); ?></h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Pending Approvals -->
                <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 rounded-3xl shadow-sm border border-white/10 overflow-hidden">
                    <div class="p-6 border-b border-white/10">
                        <h3 class="text-lg font-bold text-white/90">Pending Instructor Approvals</h3>
                    </div>
                    <div class="p-6">
                        <?php if($stats['pending_instructors'] > 0): ?>
                            <div class="flex items-center justify-between p-4 bg-yellow-50 rounded-2xl border border-yellow-100 mb-4">
                                <div class="flex items-center space-x-3">
                                    <span class="w-10 h-10 bg-yellow-400 rounded-full flex items-center justify-center text-white font-bold">!</span>
                                    <div>
                                        <p class="font-bold text-yellow-800"><?php echo e($stats['pending_instructors']); ?> instructors waiting</p>
                                        <p class="text-xs text-yellow-600">Review their applications</p>
                                    </div>
                                </div>
                                <a href="<?php echo e(route('admin.users.index', ['role' => 'instructor', 'status' => 'pending'])); ?>" class="px-4 py-2 bg-yellow-500 text-white rounded-xl text-sm font-bold shadow-sm hover:bg-yellow-600 transition-all">Review</a>
                            </div>
                        <?php else: ?>
                            <p class="text-white/60 text-center py-8 italic">No pending approvals at the moment.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 rounded-3xl shadow-sm border border-white/10 overflow-hidden">
                    <div class="p-6 border-b border-white/10">
                        <h3 class="text-lg font-bold text-white/90">Management Quick Links</h3>
                    </div>
                    <div class="p-6 grid grid-cols-2 gap-4">
                        <a href="<?php echo e(route('admin.users.index')); ?>" class="p-4 rounded-2xl bg-indigo-50 border border-indigo-100 text-indigo-700 font-bold hover:bg-indigo-100 transition-all flex flex-col items-center">
                            <span class="text-2xl mb-1 mt-1">👥</span>
                            Manage Users
                        </a>
                        <a href="<?php echo e(route('admin.courses.index')); ?>" class="p-4 rounded-2xl bg-emerald-50 border border-emerald-100 text-emerald-700 font-bold hover:bg-emerald-100 transition-all flex flex-col items-center">
                            <span class="text-2xl mb-1 mt-1">📚</span>
                            Manage Courses
                        </a>
                        <a href="<?php echo e(route('admin.categories.index')); ?>" class="p-4 rounded-2xl bg-amber-50 border border-amber-100 text-amber-700 font-bold hover:bg-amber-100 transition-all flex flex-col items-center">
                            <span class="text-2xl mb-1 mt-1">🏷️</span>
                            Manage Categories
                        </a>
                        <a href="<?php echo e(route('admin.certificates.index')); ?>" class="p-4 rounded-2xl bg-rose-50 border border-rose-100 text-rose-700 font-bold hover:bg-rose-100 transition-all flex flex-col items-center">
                            <span class="text-2xl mb-1 mt-1">🎓</span>
                            Certificates
                        </a>
                    </div>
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
<?php /**PATH C:\Users\Ved Patel\Desktop\my laravel learning managment system\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>