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
        <h2 class="font-semibold text-2xl text-indigo-800 leading-tight">
            <?php echo e(__('Student Dashboard')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12 bg-transparent min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Stats -->
                <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 p-6 rounded-2xl shadow-sm border border-white/10 flex items-center space-x-4 transition-all hover:shadow-md">
                    <div class="p-3 bg-indigo-100 rounded-lg">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm text-white/60 uppercase font-bold tracking-wider">Enrolled Courses</p>
                        <p class="text-2xl font-bold text-white/90"><?php echo e($enrollments->count()); ?></p>
                    </div>
                </div>
                <!-- Add more stats if needed -->
            </div>

            <h3 class="text-xl font-bold text-white/90 mb-6">My Courses</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php $__empty_1 = true; $__currentLoopData = $enrollments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $enrollment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 rounded-3xl overflow-hidden shadow-sm border border-white/10 transition-all hover:-translate-y-1 hover:shadow-xl">
                        <?php if($enrollment->course->image): ?>
                            <img src="<?php echo e(asset('storage/' . $enrollment->course->image)); ?>" class="w-full h-48 object-cover" alt="<?php echo e($enrollment->course->title); ?>">
                        <?php else: ?>
                            <div class="w-full h-48 bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                                <span class="text-white text-4xl font-bold"><?php echo e(substr($enrollment->course->title, 0, 1)); ?></span>
                            </div>
                        <?php endif; ?>
                        
                        <div class="p-6">
                            <span class="inline-block px-3 py-1 text-xs font-semibold text-indigo-600 bg-indigo-50 rounded-full mb-3 uppercase tracking-wide">
                                <?php echo e($enrollment->course->category->name ?? 'Uncategorized'); ?>

                            </span>
                            <h4 class="text-lg font-bold text-white mb-2 truncate"><?php echo e($enrollment->course->title); ?></h4>
                            <p class="text-white/70 text-sm line-clamp-2 mb-4">By <?php echo e($enrollment->course->instructor->name); ?></p>
                            
                            <div class="flex items-center justify-between mt-auto">
                                <a href="<?php echo e(route('courses.show', $enrollment->course)); ?>" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-xl hover:bg-indigo-700 transition-colors">
                                    Continue Learning
                                    <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7-7 7m-7-11l7 7-7 7"></path></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-span-full bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 p-12 rounded-3xl shadow-sm border border-white/10 text-center">
                        <div class="w-20 h-20 bg-transparent rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        </div>
                        <h4 class="text-xl font-bold text-white mb-2">No courses yet!</h4>
                        <p class="text-white/60 mb-6">Explore our library and start learning today.</p>
                        <a href="<?php echo e(route('courses.index')); ?>" class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 transition-all">
                            Browse Courses
                        </a>
                    </div>
                <?php endif; ?>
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
<?php /**PATH C:\Users\Ved Patel\Desktop\my laravel learning managment system\resources\views/student/dashboard.blade.php ENDPATH**/ ?>