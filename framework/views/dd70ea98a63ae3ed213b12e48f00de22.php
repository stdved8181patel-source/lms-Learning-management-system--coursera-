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
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-emerald-800 leading-tight">
                <?php echo e(__('My Courses')); ?>

            </h2>
            <a href="<?php echo e(route('instructor.courses.create')); ?>" class="px-6 py-2 bg-emerald-600 text-white font-bold rounded-xl shadow-sm hover:bg-emerald-700 transition-all flex items-center">
                <span class="mr-2 text-xl">➕</span> Create New Course
            </a>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12 bg-transparent min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php $__empty_1 = true; $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 rounded-3xl overflow-hidden shadow-sm border border-white/10 transition-all hover:shadow-xl group">
                        <div class="relative h-48">
                            <?php if($course->image): ?>
                                <img src="<?php echo e(asset('storage/' . $course->image)); ?>" class="w-full h-full object-cover" alt="<?php echo e($course->title); ?>">
                            <?php else: ?>
                                <div class="w-full h-full bg-gradient-to-br from-emerald-400 to-teal-600 flex items-center justify-center">
                                    <span class="text-white text-5xl font-bold italic"><?php echo e(substr($course->title, 0, 1)); ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="absolute top-4 right-4">
                                <span class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-widest <?php echo e($course->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700'); ?>">
                                    <?php echo e($course->status); ?>

                                </span>
                            </div>
                        </div>
                        
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-3">
                                <span class="bg-emerald-50 text-emerald-700 text-xs font-bold px-3 py-1 rounded-full"><?php echo e($course->category->name ?? 'Uncategorized'); ?></span>
                                <span class="text-lg font-black text-emerald-600">₹<?php echo e(number_format($course->price, 2)); ?></span>
                            </div>
                            <h3 class="text-xl font-bold text-white mb-2 truncate group-hover:text-emerald-600 transition-colors"><?php echo e($course->title); ?></h3>
                            <div class="flex items-center text-sm text-white/50 mb-6 font-medium">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path></svg>
                                <?php echo e($course->enrollments_count); ?> Students Enrolled
                            </div>

                            <div class="flex items-center justify-between border-t border-gray-50 pt-4">
                                <a href="<?php echo e(route('instructor.courses.edit', $course)); ?>" class="text-indigo-600 font-bold hover:underline text-sm flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    Edit Course
                                </a>
                                <div class="flex space-x-2">
                                    <a href="<?php echo e(route('instructor.courses.sections.index', $course)); ?>" class="p-2 bg-transparent text-white/70 rounded-lg hover:bg-gray-100 transition-colors" title="Manage Lessons">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                                    </a>
                                    <a href="<?php echo e(route('instructor.courses.quizzes.index', $course)); ?>" class="p-2 bg-transparent text-white/70 rounded-lg hover:bg-gray-100 transition-colors" title="Manage Quizzes">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-span-full bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 rounded-3xl p-12 border border-dashed border-white/10 text-center">
                        <div class="w-20 h-20 bg-transparent rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-4xl">🎓</span>
                        </div>
                        <h4 class="text-xl font-bold text-white mb-2">No courses created yet</h4>
                        <p class="text-white/60 mb-6">Ready to share your knowledge with the world?</p>
                        <a href="<?php echo e(route('instructor.courses.create')); ?>" class="inline-flex items-center px-6 py-3 bg-emerald-600 text-white font-bold rounded-xl hover:bg-emerald-700 transition-all">
                            Start Creating Now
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
<?php /**PATH C:\Users\Ved Patel\Desktop\my laravel learning managment system\resources\views/instructor/courses/index.blade.php ENDPATH**/ ?>