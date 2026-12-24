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
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <a href="<?php echo e(route('instructor.courses.sections.index', $section->course)); ?>" class="p-2 bg-gray-100 rounded-xl hover:bg-gray-200 transition-colors">
                    <svg class="w-6 h-6 text-white/70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <div>
                    <h2 class="font-semibold text-2xl text-emerald-800 leading-tight">
                        Lessons in <?php echo e($section->title); ?>

                    </h2>
                    <p class="text-sm text-white/50 font-bold uppercase tracking-widest mt-1"><?php echo e($section->course->title); ?></p>
                </div>
            </div>
            <a href="<?php echo e(route('instructor.sections.lessons.create', $section)); ?>" class="px-6 py-2 bg-indigo-600 text-white font-bold rounded-xl shadow-sm hover:bg-indigo-700 transition-all flex items-center">
                <span class="mr-2">➕</span> Add Lesson
            </a>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12 bg-transparent min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 rounded-3xl shadow-sm border border-white/10 overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-transparent border-b border-white/10">
                        <tr>
                            <th class="px-6 py-4 text-xs font-black text-white/50 uppercase tracking-widest">Order</th>
                            <th class="px-6 py-4 text-xs font-black text-white/50 uppercase tracking-widest">Title</th>
                            <th class="px-6 py-4 text-xs font-black text-white/50 uppercase tracking-widest">Type</th>
                            <th class="px-6 py-4 text-xs font-black text-white/50 uppercase tracking-widest text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php $__empty_1 = true; $__currentLoopData = $lessons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lesson): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-transparent transition-colors group">
                                <td class="px-6 py-4 w-16">
                                    <span class="text-white/50 font-bold"><?php echo e($lesson->order); ?></span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-white/90"><?php echo e($lesson->title); ?></div>
                                </td>
                                <td class="px-6 py-4">
                                    <?php if($lesson->video_path): ?>
                                        <span class="inline-flex items-center px-3 py-1 bg-indigo-50 text-indigo-600 text-[10px] font-black uppercase tracking-widest rounded-full border border-indigo-100 italic">Uploaded Video</span>
                                    <?php elseif($lesson->video_url): ?>
                                        <span class="inline-flex items-center px-3 py-1 bg-red-50 text-red-600 text-[10px] font-black uppercase tracking-widest rounded-full border border-red-100 italic">Video URL</span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-3 py-1 bg-blue-50 text-blue-600 text-[10px] font-black uppercase tracking-widest rounded-full border border-blue-100 italic">Text</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <a href="<?php echo e(route('instructor.sections.lessons.edit', [$section, $lesson])); ?>" class="inline-flex items-center p-2 text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    <form action="<?php echo e(route('instructor.sections.lessons.destroy', [$section, $lesson])); ?>" method="POST" class="inline" onsubmit="return confirm('Delete this lesson?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="inline-flex items-center p-2 text-red-400 bg-red-50 rounded-lg hover:bg-red-100 transition-colors hover:text-red-600">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-white/50 font-bold uppercase tracking-widest italic">
                                    No lessons in this section.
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
<?php /**PATH C:\Users\Ved Patel\Desktop\my laravel learning managment system\resources\views/instructor/lessons/index.blade.php ENDPATH**/ ?>