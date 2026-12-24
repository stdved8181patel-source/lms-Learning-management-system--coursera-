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
        <h2 class="font-semibold text-2xl text-emerald-800 leading-tight">
            <?php echo e(__('Instructor Dashboard')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12 bg-transparent min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 p-6 rounded-2xl shadow-sm border border-white/10 flex items-center space-x-4 transition-all hover:shadow-md">
                    <div class="p-3 bg-emerald-100 rounded-lg">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs text-white/50 uppercase font-bold tracking-wider">My Courses</p>
                        <p class="text-2xl font-bold text-white/90"><?php echo e($stats['courses']); ?></p>
                    </div>
                </div>

                <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 p-6 rounded-2xl shadow-sm border border-white/10 flex items-center space-x-4 transition-all hover:shadow-md">
                    <div class="p-3 bg-blue-100 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs text-white/50 uppercase font-bold tracking-wider">Total Students</p>
                        <p class="text-2xl font-bold text-white/90"><?php echo e($stats['students']); ?></p>
                    </div>
                </div>

                <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 p-6 rounded-2xl shadow-sm border border-white/10 flex items-center space-x-4 transition-all hover:shadow-md">
                    <div class="p-3 bg-amber-100 rounded-lg">
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs text-white/50 uppercase font-bold tracking-wider">Drafts</p>
                        <p class="text-2xl font-bold text-white/90"><?php echo e($stats['draft_courses']); ?></p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Recent Enrollments -->
                <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 rounded-3xl shadow-sm border border-white/10 overflow-hidden">
                    <div class="p-6 border-b border-white/10 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-white/90">Recent Enrollments</h3>
                        <a href="#" class="text-sm text-emerald-600 font-bold hover:underline">View All</a>
                    </div>
                    <div class="p-0">
                        <?php $__empty_1 = true; $__currentLoopData = $recentEnrollments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $enrollment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="p-4 border-b border-gray-50 flex items-center justify-between hover:bg-transparent transition-colors">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center text-white/60 font-bold">
                                        <?php echo e(substr($enrollment->user->name, 0, 1)); ?>

                                    </div>
                                    <div>
                                        <p class="font-bold text-white/90"><?php echo e($enrollment->user->name); ?></p>
                                        <p class="text-xs text-white/50">Enrolled in <?php echo e($enrollment->course->title); ?></p>
                                    </div>
                                </div>
                                <span class="text-xs text-white/50"><?php echo e($enrollment->created_at->diffForHumans()); ?></span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p class="text-white/60 text-center py-12 italic">No enrollments yet.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Instructor Actions -->
                <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 rounded-3xl shadow-sm border border-white/10 overflow-hidden">
                    <div class="p-6 border-b border-white/10">
                        <h3 class="text-lg font-bold text-white/90">Quick Actions</h3>
                    </div>
                    <div class="p-6 grid grid-cols-1 gap-4">
                        <a href="<?php echo e(route('instructor.courses.create')); ?>" class="flex items-center p-4 bg-emerald-600 text-white rounded-2xl shadow-sm hover:bg-emerald-700 transition-all font-bold group">
                            <span class="p-2 bg-emerald-500 bg-opacity-30 rounded-lg mr-4 transition-transform group-hover:scale-110">➕</span>
                            Create New Course
                        </a>
                        <a href="<?php echo e(route('instructor.courses.index')); ?>" class="flex items-center p-4 bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 border border-white/10 rounded-2xl shadow-sm hover:border-emerald-200 hover:bg-emerald-50 text-white/80 transition-all font-bold group">
                            <span class="p-2 bg-gray-100 rounded-lg mr-4 transition-colors group-hover:bg-emerald-100">📚</span>
                            Manage My Courses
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
<?php /**PATH C:\Users\Ved Patel\Desktop\my laravel learning managment system\resources\views/instructor/dashboard.blade.php ENDPATH**/ ?>