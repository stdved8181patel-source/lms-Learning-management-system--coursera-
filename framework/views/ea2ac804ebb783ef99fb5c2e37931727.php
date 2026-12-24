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
    <div class="flex flex-col h-[calc(100vh-64px)] overflow-hidden">

        
        <div class="bg-[#0d0d1a] text-white px-6 py-3 flex items-center justify-between z-20 border-b border-white/10">
            <div class="flex items-center space-x-4">
                <a href="<?php echo e(route('courses.show', $lesson->section->course)); ?>"
                   class="p-2 bg-white/10 rounded-xl hover:bg-white/20 transition-all" title="Back to Course">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-sm md:text-base font-black tracking-tight truncate max-w-xs md:max-w-xl"><?php echo e($lesson->title); ?></h1>
                    <p class="text-[10px] uppercase font-bold tracking-widest text-white/50"><?php echo e($lesson->section->title); ?></p>
                </div>
            </div>

            <form action="<?php echo e(route('lessons.complete', $lesson)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit"
                    class="px-6 py-2 <?php echo e($progress?->is_completed ? 'bg-emerald-500 hover:bg-emerald-600' : 'bg-indigo-600 hover:bg-indigo-700'); ?> text-white font-black uppercase tracking-widest text-[10px] rounded-full transition-all flex items-center shadow-lg">
                    <?php if($progress?->is_completed): ?>
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        Completed
                    <?php else: ?>
                        Complete &amp; Next
                    <?php endif; ?>
                </button>
            </form>
        </div>

        <div class="flex flex-1 overflow-hidden">

            
            <div class="flex-1 overflow-y-auto bg-[#0d0d1a] flex flex-col">

                <?php
                    $videoId = '';
                    if (!empty($lesson->video_url)) {
                        preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{10,15})/', $lesson->video_url, $match);
                        $videoId = $match[1] ?? '';
                    }
                ?>

                
                <?php if($lesson->video_path): ?>
                    <div class="w-full bg-black">
                        <video class="w-full max-h-[60vh]" controls controlsList="nodownload">
                            <source src="<?php echo e(asset('storage/' . $lesson->video_path)); ?>" type="video/mp4">
                        </video>
                    </div>

                <?php elseif($videoId): ?>
                    <div class="w-full bg-black">
                        <div class="relative w-full" style="padding-top: 56.25%;">
                            <iframe
                                class="absolute inset-0 w-full h-full"
                                src="https://www.youtube.com/embed/<?php echo e($videoId); ?>?rel=0&modestbranding=1"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                referrerpolicy="strict-origin-when-cross-origin"
                                allowfullscreen>
                            </iframe>
                        </div>
                    </div>

                <?php elseif($lesson->video_url): ?>
                    <div class="w-full bg-[#111] px-6 py-10 flex flex-col items-center justify-center text-center space-y-4">
                        <div class="w-14 h-14 bg-indigo-600 rounded-full flex items-center justify-center">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                            </svg>
                        </div>
                        <p class="text-white/60 font-black uppercase tracking-widest text-sm">Lesson Resource</p>
                        <a href="<?php echo e($lesson->video_url); ?>" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-black uppercase tracking-widest text-sm rounded-2xl transition-all">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                            Open Link
                        </a>
                        <p class="text-white/30 text-xs break-all max-w-lg"><?php echo e($lesson->video_url); ?></p>
                    </div>
                <?php endif; ?>

                
                <?php
                    $course = $lesson->section->course;
                    $allLessonIds = $course->sections->flatMap->lessons->pluck('id');
                    $totalLessons = $allLessonIds->count();
                    $completedCount = \App\Models\LessonProgress::where('user_id', auth()->id())
                        ->whereIn('lesson_id', $allLessonIds)
                        ->where('is_completed', true)->count();
                    $progressPct = $totalLessons > 0 ? round(($completedCount / $totalLessons) * 100) : 0;
                ?>
                <div class="px-6 py-3 bg-[#0d0d1a] border-t border-white/10 flex items-center justify-between">
                    <span class="text-[10px] font-black uppercase tracking-widest text-white/50">Course Progress</span>
                    <div class="flex items-center space-x-3 flex-1 mx-4">
                        <div class="flex-1 bg-white/10 rounded-full h-1.5">
                            <div class="bg-emerald-500 h-1.5 rounded-full transition-all" style="width: <?php echo e($progressPct); ?>%"></div>
                        </div>
                    </div>
                    <span class="text-[10px] font-black uppercase tracking-widest text-white/50"><?php echo e($completedCount); ?>/<?php echo e($totalLessons); ?> Lessons — <?php echo e($progressPct); ?>%</span>
                </div>

                
                <div class="px-6 md:px-10 py-8 mb-10">
                    <div class="bg-[#13132a] border border-white/10 rounded-2xl p-8 shadow-xl">
                        <h2 class="text-2xl font-black text-white mb-6 italic">Lesson Content</h2>
                        <div class="prose prose-lg prose-invert max-w-none text-white/80 leading-relaxed">
                            <?php echo nl2br(e($lesson->content)); ?>

                        </div>
                    </div>
                </div>
            </div>

            
            <div class="hidden lg:flex flex-col w-80 bg-[#0d0d1a] border-l border-white/10 overflow-y-auto">

                
                <div class="p-4 border-b border-white/10">
                    <button class="w-full flex items-center justify-center space-x-2 py-2 px-4 bg-white/5 hover:bg-white/10 border border-white/10 rounded-xl text-white/70 text-xs font-black uppercase tracking-widest transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                        </svg>
                        <span>✦ Ask Instructor</span>
                    </button>
                </div>

                
                <div class="px-4 pt-4 pb-2 border-b border-white/10">
                    <h3 class="text-[10px] font-black uppercase tracking-widest text-white/50">Course Content</h3>
                </div>

                <div class="flex-1 overflow-y-auto p-3 space-y-3">
                    <?php $__currentLoopData = $lesson->section->course->sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div>
                            <div class="px-3 py-2 text-[10px] font-black uppercase tracking-widest text-white/40 bg-white/5 rounded-lg mb-1">
                                Section <?php echo e($sec->order); ?>: <?php echo e($sec->title); ?>

                            </div>
                            <div class="space-y-1">
                                <?php $__currentLoopData = $sec->lessons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $isDone = \App\Models\LessonProgress::where('user_id', auth()->id())
                                            ->where('lesson_id', $l->id)->where('is_completed', true)->exists();
                                    ?>
                                    <a href="<?php echo e(route('lessons.show', $l)); ?>"
                                       class="flex items-center px-3 py-2.5 rounded-xl transition-all text-sm
                                              <?php echo e($l->id == $lesson->id ? 'bg-indigo-600 text-white font-bold' : 'text-white/60 hover:bg-white/5 hover:text-white'); ?>">
                                        <?php if($isDone): ?>
                                            <svg class="w-4 h-4 mr-2 flex-shrink-0 <?php echo e($l->id == $lesson->id ? 'text-indigo-200' : 'text-emerald-400'); ?>" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                        <?php else: ?>
                                            <div class="w-4 h-4 mr-2 flex-shrink-0 border-2 <?php echo e($l->id == $lesson->id ? 'border-indigo-300' : 'border-white/20'); ?> rounded-full"></div>
                                        <?php endif; ?>
                                        <span class="leading-tight truncate"><?php echo e($l->title); ?></span>
                                    </a>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                
                <?php
                    $similar = \App\Models\Course::where('category_id', $lesson->section->course->category_id)
                        ->where('id', '!=', $lesson->section->course->id)
                        ->where('status', 'published')
                        ->with('instructor')
                        ->take(3)->get();
                ?>
                <?php if($similar->count()): ?>
                    <div class="border-t border-white/10 p-4">
                        <h4 class="text-[10px] font-black uppercase tracking-widest text-white/40 mb-3">Similar Courses</h4>
                        <div class="space-y-3">
                            <?php $__currentLoopData = $similar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e(route('courses.show', $sc)); ?>" class="flex items-center space-x-3 group">
                                    <?php if($sc->image): ?>
                                        <img src="<?php echo e(asset('storage/' . $sc->image)); ?>" class="w-12 h-10 object-cover rounded-lg flex-shrink-0" alt="<?php echo e($sc->title); ?>">
                                    <?php else: ?>
                                        <div class="w-12 h-10 bg-gradient-to-br from-emerald-400 to-teal-600 rounded-lg flex-shrink-0 flex items-center justify-center">
                                            <span class="text-white font-black text-sm"><?php echo e(substr($sc->title, 0, 1)); ?></span>
                                        </div>
                                    <?php endif; ?>
                                    <div class="min-w-0">
                                        <p class="text-white/70 text-xs font-bold truncate group-hover:text-white transition-colors"><?php echo e($sc->title); ?></p>
                                        <p class="text-white/30 text-[10px] uppercase tracking-widest"><?php echo e($sc->instructor->name ?? ''); ?></p>
                                    </div>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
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
<?php /**PATH C:\Users\Ved Patel\Desktop\my laravel learning managment system\resources\views/courses/lesson.blade.php ENDPATH**/ ?>