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
        <h2 class="font-semibold text-2xl text-white/90 leading-tight">
            <?php echo e(__('Manage Certificates')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12 bg-transparent min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <?php if(session('success')): ?>
                <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-6 py-4 rounded-2xl font-bold">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-2xl font-bold">
                    <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>

            <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 rounded-3xl shadow-sm border border-white/10 overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-transparent border-b border-white/10">
                        <tr>
                            <th class="px-6 py-4 text-xs font-black text-white/50 uppercase tracking-widest">Student</th>
                            <th class="px-6 py-4 text-xs font-black text-white/50 uppercase tracking-widest">Course</th>
                            <th class="px-6 py-4 text-xs font-black text-white/50 uppercase tracking-widest">Progress</th>
                            <th class="px-6 py-4 text-xs font-black text-white/50 uppercase tracking-widest">Status</th>
                            <th class="px-6 py-4 text-xs font-black text-white/50 uppercase tracking-widest text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php $__empty_1 = true; $__currentLoopData = $enrollments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $enrollment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-transparent transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                                            <span class="font-black text-indigo-600 text-sm"><?php echo e(substr($enrollment->user->name, 0, 1)); ?></span>
                                        </div>
                                        <div>
                                            <div class="font-bold text-white/90"><?php echo e($enrollment->user->name); ?></div>
                                            <div class="text-xs text-white/50"><?php echo e($enrollment->user->email); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-white/80 text-sm"><?php echo e($enrollment->course->title); ?></div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="flex-1 bg-gray-200 rounded-full h-2 w-24">
                                            <?php
                                                $percent = $enrollment->total_lessons > 0 
                                                    ? round(($enrollment->completed_lessons / $enrollment->total_lessons) * 100) 
                                                    : 0;
                                            ?>
                                            <div class="h-2 rounded-full <?php echo e($percent == 100 ? 'bg-emerald-500' : 'bg-indigo-500'); ?>" style="width: <?php echo e($percent); ?>%"></div>
                                        </div>
                                        <span class="text-xs font-bold text-white/60"><?php echo e($enrollment->completed_lessons); ?>/<?php echo e($enrollment->total_lessons); ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <?php if($enrollment->certificate): ?>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-emerald-50 text-emerald-600 border border-emerald-200">
                                            🎓 Certified — <?php echo e($enrollment->certificate->certificate_code); ?>

                                        </span>
                                    <?php elseif($enrollment->is_course_completed): ?>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-yellow-50 text-yellow-600 border border-yellow-200">
                                            ✅ Completed — Awaiting Certificate
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-gray-100 text-white/60">
                                            📖 In Progress
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <?php if($enrollment->certificate): ?>
                                        <form action="<?php echo e(route('admin.certificates.destroy', $enrollment->certificate)); ?>" method="POST" class="inline" onsubmit="return confirm('Revoke this certificate?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="px-4 py-2 bg-red-50 text-red-600 rounded-xl text-xs font-black uppercase tracking-widest hover:bg-red-100 transition-all">
                                                Revoke
                                            </button>
                                        </form>
                                    <?php elseif($enrollment->is_course_completed): ?>
                                        <form action="<?php echo e(route('admin.certificates.store')); ?>" method="POST" class="inline">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="user_id" value="<?php echo e($enrollment->user_id); ?>">
                                            <input type="hidden" name="course_id" value="<?php echo e($enrollment->course_id); ?>">
                                            <button type="submit" class="px-4 py-2 bg-emerald-500 text-white rounded-xl text-xs font-black uppercase tracking-widest hover:bg-emerald-600 transition-all shadow-lg shadow-emerald-100">
                                                🎓 Issue Certificate
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-xs text-gray-300 font-bold italic">Not eligible</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-white/60 italic font-medium">
                                    No enrollments found.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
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
<?php /**PATH C:\Users\Ved Patel\Desktop\my laravel learning managment system\resources\views/admin/certificates/index.blade.php ENDPATH**/ ?>