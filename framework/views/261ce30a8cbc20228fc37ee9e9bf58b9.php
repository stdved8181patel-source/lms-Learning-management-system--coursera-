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
    <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-20 flex flex-col md:flex-row items-center gap-12">
            <!-- Hero Left -->
            <div class="flex-1">
                <nav class="flex mb-6 text-sm font-black uppercase tracking-widest text-indigo-500">
                    <a href="<?php echo e(route('courses.index')); ?>" class="hover:text-indigo-700">Courses</a>
                    <span class="mx-3 text-gray-300">/</span>
                    <span><?php echo e($course->category->name ?? 'Uncategorized'); ?></span>
                </nav>
                <h1 class="text-4xl md:text-6xl font-black text-white leading-tight mb-8">
                    <?php echo e($course->title); ?>

                </h1>
                <div class="flex items-center space-x-8 mb-10">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-indigo-100 rounded-2xl flex items-center justify-center mr-4 shadow-sm border border-indigo-50">
                            <span class="text-lg font-black text-indigo-600"><?php echo e(substr($course->instructor->name, 0, 1)); ?></span>
                        </div>
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-widest text-white/50">Expert Instructor</p>
                            <p class="font-bold text-white/90"><?php echo e($course->instructor->name); ?></p>
                        </div>
                    </div>
                </div>
                
                <?php if(!$isEnrolled): ?>
                    <form action="<?php echo e(route('courses.enroll', $course)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="w-full md:w-auto px-12 py-5 bg-indigo-600 text-white font-black uppercase tracking-[0.2em] rounded-2xl shadow-2xl shadow-indigo-100 hover:bg-indigo-700 hover:-translate-y-1 transition-all duration-300 flex items-center justify-center">
                            <?php if($course->price > 0): ?>
                                Buy Course - ₹<?php echo e(number_format($course->price, 2)); ?>

                            <?php else: ?>
                                Enroll for Free
                            <?php endif; ?>
                            <svg class="ml-3 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7-7 7m-7-11l7 7-7 7"></path></svg>
                        </button>
                    </form>
                <?php else: ?>
                    <div class="space-y-4">
                        <div class="flex items-center space-x-4 flex-wrap gap-y-3">
                            <span class="px-6 py-4 bg-emerald-50 text-emerald-700 font-black uppercase tracking-widest text-xs rounded-2xl border-2 border-emerald-100 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                Enrolled
                            </span>
                            <?php
                                $firstLesson = $course->sections->first()?->lessons->first();
                            ?>
                            <?php if($firstLesson): ?>
                                <a href="<?php echo e(route('lessons.show', $firstLesson)); ?>" class="px-8 py-4 bg-indigo-600 text-white font-black uppercase tracking-widest text-xs rounded-2xl shadow-xl shadow-indigo-100 hover:bg-indigo-700 transition-all">
                                    Continue Learning
                                </a>
                            <?php endif; ?>
                            <?php if($certificate): ?>
                                <a href="<?php echo e(route('courses.certificate', $course)); ?>" class="px-8 py-4 bg-gradient-to-r from-yellow-400 to-amber-500 text-white font-black uppercase tracking-widest text-xs rounded-2xl shadow-xl shadow-amber-100 hover:from-yellow-500 hover:to-amber-600 transition-all flex items-center">
                                    🎓 View Certificate
                                </a>
                            <?php endif; ?>
                        </div>

                        
                        <?php if($totalLessons > 0): ?>
                            <?php $progressPercent = round(($completedLessons / $totalLessons) * 100); ?>
                            <div class="flex items-center space-x-4 mt-2">
                                <div class="flex-1 bg-gray-200 rounded-full h-3 max-w-xs">
                                    <div class="h-3 rounded-full transition-all duration-500 <?php echo e($progressPercent == 100 ? 'bg-emerald-500' : 'bg-indigo-500'); ?>" style="width: <?php echo e($progressPercent); ?>%"></div>
                                </div>
                                <span class="text-sm font-bold <?php echo e($progressPercent == 100 ? 'text-emerald-600' : 'text-white/60'); ?>">
                                    <?php echo e($completedLessons); ?>/<?php echo e($totalLessons); ?> Lessons (<?php echo e($progressPercent); ?>%)
                                </span>
                                <?php if($progressPercent == 100 && !$certificate): ?>
                                    <span class="text-xs font-bold text-amber-500 italic">✨ Course completed! Certificate pending...</span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Hero Right -->
            <div class="w-full md:w-96">
                <div class="relative group">
                    <div class="absolute -inset-2 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-[3rem] opacity-20 blur-2xl group-hover:opacity-30 transition-all"></div>
                    <?php if($course->image): ?>
                        <img src="<?php echo e(asset('storage/' . $course->image)); ?>" class="relative w-full aspect-square md:aspect-auto h-[400px] object-cover rounded-[2.5rem] shadow-2xl border-8 border-white" alt="<?php echo e($course->title); ?>">
                    <?php else: ?>
                        <div class="relative w-full h-[400px] bg-gradient-to-br from-indigo-500 to-purple-600 rounded-[2.5rem] shadow-2xl border-8 border-white flex items-center justify-center">
                            <span class="text-white text-9xl font-black opacity-30 italic"><?php echo e(substr($course->title, 0, 1)); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Details & Curriculum -->
    <div class="py-20 bg-transparent">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-16">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-16">
                    <!-- About -->
                    <section>
                        <h3 class="text-2xl font-black text-white mb-8 flex items-center">
                            <span class="w-1.5 h-8 bg-indigo-600 rounded-full mr-4"></span>
                            Course Overview
                        </h3>
                        <div class="prose prose-lg prose-indigo text-white/70 leading-relaxed max-w-none">
                            <?php echo nl2br(e($course->description)); ?>

                        </div>
                    </section>

                    <!-- Curriculum -->
                    <section>
                        <h3 class="text-2xl font-black text-white mb-8 flex items-center">
                            <span class="w-1.5 h-8 bg-purple-600 rounded-full mr-4"></span>
                            Curriculum
                        </h3>
                        <div class="space-y-6">
                            <?php $__empty_1 = true; $__currentLoopData = $course->sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 rounded-3xl shadow-sm border border-white/10 overflow-hidden">
                                    <div class="p-6 bg-transparent flex items-center justify-between">
                                        <h4 class="font-black text-white/90 tracking-tight flex items-center italic">
                                            <span class="text-indigo-400 mr-2 text-sm not-italic font-black">S<?php echo e($section->order); ?>:</span>
                                            <?php echo e($section->title); ?>

                                        </h4>
                                        <span class="text-xs font-black text-white/50 uppercase tracking-widest"><?php echo e($section->lessons->count()); ?> Lessons</span>
                                    </div>
                                    <div class="p-4 space-y-2">
                                        <?php $__empty_2 = true; $__currentLoopData = $section->lessons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lesson): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                            <div class="flex items-center justify-between p-4 rounded-2xl border border-transparent hover:border-indigo-100 hover:bg-indigo-50 group transition-all duration-300">
                                                <div class="flex items-center space-x-4">
                                                    <?php if($lesson->video_url): ?>
                                                        <div class="w-10 h-10 bg-red-50 text-red-500 rounded-xl flex items-center justify-center group-hover:bg-red-500 group-hover:text-white transition-all">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path></svg>
                                                        </div>
                                                    <?php else: ?>
                                                        <div class="w-10 h-10 bg-blue-50 text-blue-500 rounded-xl flex items-center justify-center group-hover:bg-blue-500 group-hover:text-white transition-all">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                                        </div>
                                                    <?php endif; ?>
                                                    <span class="font-bold text-white/80 group-hover:text-white"><?php echo e($lesson->title); ?></span>
                                                </div>
                                                <?php if($isEnrolled): ?>
                                                    <a href="<?php echo e(route('lessons.show', $lesson)); ?>" class="text-[10px] font-black uppercase tracking-widest text-indigo-400 group-hover:text-indigo-600 transition-colors">Start Lesson</a>
                                                <?php else: ?>
                                                    <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                            <p class="text-center py-4 text-xs font-black text-gray-300 uppercase tracking-widest italic">Wait for curriculum update</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 rounded-3xl p-12 border border-dashed border-white/10 text-center">
                                    <p class="text-white/50 font-black uppercase tracking-widest italic italic">Coming Soon...</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </section>

                    <!-- Exams & Quizzes -->
                    <?php if($course->quizzes->count() > 0): ?>
                    <section>
                        <h3 class="text-2xl font-black text-white mb-8 flex items-center">
                            <span class="w-1.5 h-8 bg-orange-500 rounded-full mr-4"></span>
                            Exams & Quizzes
                        </h3>
                        <div class="space-y-4">
                            <?php $__currentLoopData = $course->quizzes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $quiz): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 rounded-3xl shadow-sm border border-white/10 overflow-hidden p-6 flex items-center justify-between hover:shadow-md transition-all">
                                    <div class="flex items-center space-x-4">
                                        <div class="w-12 h-12 bg-orange-50 text-orange-500 rounded-2xl flex items-center justify-center flex-shrink-0">
                                            <span class="text-xl">📝</span>
                                        </div>
                                        <div>
                                            <h4 class="text-lg font-bold text-white/90"><?php echo e($quiz->title); ?></h4>
                                            <p class="text-xs text-white/50 font-bold uppercase tracking-widest mt-1">
                                                <?php echo e($quiz->questions_count); ?> Questions
                                                <?php if($isEnrolled && isset($quizResults[$quiz->id])): ?>
                                                    <span class="ml-3 <?php echo e($quizResults[$quiz->id]->score >= ($quizResults[$quiz->id]->total_questions / 2) ? 'text-emerald-500' : 'text-red-400'); ?>">
                                                        • Last Score: <?php echo e($quizResults[$quiz->id]->score); ?>/<?php echo e($quizResults[$quiz->id]->total_questions); ?>

                                                    </span>
                                                <?php endif; ?>
                                            </p>
                                        </div>
                                    </div>
                                    <?php if($isEnrolled): ?>
                                        <a href="<?php echo e(route('quizzes.show', $quiz)); ?>" class="px-6 py-3 bg-orange-500 text-white font-black uppercase tracking-widest text-xs rounded-2xl shadow-lg shadow-orange-100 hover:bg-orange-600 transition-all whitespace-nowrap flex items-center">
                                            <?php if(isset($quizResults[$quiz->id])): ?>
                                                Retake Exam
                                            <?php else: ?>
                                                Take Exam
                                            <?php endif; ?>
                                            <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7-7 7"></path></svg>
                                        </a>
                                    <?php else: ?>
                                        <div class="flex items-center space-x-2 text-gray-300">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                            <span class="text-xs font-black uppercase tracking-widest">Enroll to access</span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </section>
                    <?php endif; ?>
                </div>

                <!-- Sidebar Info -->
                <div class="space-y-8">
                    <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 rounded-[2.5rem] shadow-xl shadow-gray-200 border border-gray-50 p-8">
                        <h4 class="text-xl font-black text-white mb-6 italic">Course Includes</h4>
                        <ul class="space-y-4">
                            <li class="flex items-center text-white/70 font-bold">
                                <span class="w-8 h-8 rounded-full bg-indigo-50 flex items-center justify-center mr-4 text-xs italic">✓</span>
                                Full Lifetime Access
                            </li>
                            <li class="flex items-center text-white/70 font-bold">
                                <span class="w-8 h-8 rounded-full bg-indigo-50 flex items-center justify-center mr-4 text-xs italic">✓</span>
                                Access on Mobile & TV
                            </li>
                            <li class="flex items-center text-white/70 font-bold">
                                <span class="w-8 h-8 rounded-full bg-indigo-50 flex items-center justify-center mr-4 text-xs italic">✓</span>
                                Certificate of Completion
                            </li>
                            <li class="flex items-center text-white/70 font-bold">
                                <span class="w-8 h-8 rounded-full bg-indigo-50 flex items-center justify-center mr-4 text-xs italic">✓</span>
                                24/7 Support
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Related Courses -->
    <?php if($relatedCourses->count() > 0): ?>
    <div class="py-20 bg-[#0f0f1e]/50 backdrop-blur-sm border-t border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-12">
                <div>
                    <h3 class="text-3xl font-black text-white italic">Related Courses</h3>
                    <p class="text-white/50 font-bold uppercase tracking-widest text-xs mt-2">Discover more courses in <?php echo e($course->category->name ?? 'this category'); ?></p>
                </div>
                <a href="<?php echo e(route('courses.index', ['category' => $course->category->slug ?? ''])); ?>" class="text-indigo-400 font-black uppercase tracking-widest text-xs hover:text-indigo-300 transition-colors flex items-center">
                    View All
                    <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php $__currentLoopData = $relatedCourses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="group relative bg-[#1a1a2e]/80 border border-white/10 rounded-[2.5rem] overflow-hidden hover:-translate-y-2 transition-all duration-500 shadow-2xl">
                        <!-- Course Image -->
                        <div class="relative aspect-video overflow-hidden">
                            <?php if($related->image): ?>
                                <img src="<?php echo e(asset('storage/' . $related->image)); ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="<?php echo e($related->title); ?>">
                            <?php else: ?>
                                <div class="w-full h-full bg-gradient-to-br from-indigo-600 to-purple-700 flex items-center justify-center">
                                    <span class="text-white text-5xl font-black opacity-30 italic"><?php echo e(substr($related->title, 0, 1)); ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="absolute inset-0 bg-gradient-to-t from-[#1a1a2e] to-transparent opacity-60"></div>
                            <div class="absolute top-4 left-4">
                                <span class="px-4 py-1.5 bg-indigo-600/90 backdrop-blur-md text-white text-[10px] font-black uppercase tracking-widest rounded-full border border-white/20 shadow-lg">
                                    <?php echo e($related->category->name ?? 'Uncategorized'); ?>

                                </span>
                            </div>
                        </div>

                        <!-- Course Content -->
                        <div class="p-8">
                            <div class="flex items-center space-x-3 mb-4">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-indigo-500 to-purple-500 flex items-center justify-center text-[10px] font-black text-white border border-white/20">
                                    <?php echo e(substr($related->instructor->name, 0, 1)); ?>

                                </div>
                                <span class="text-xs font-bold text-white/60 tracking-wider uppercase"><?php echo e($related->instructor->name); ?></span>
                            </div>

                            <h4 class="text-xl font-black text-white mb-4 line-clamp-2 leading-tight group-hover:text-indigo-400 transition-colors italic">
                                <?php echo e($related->title); ?>

                            </h4>

                            <div class="flex items-center justify-between mt-auto pt-6 border-t border-white/5">
                                <div class="flex flex-col">
                                    <span class="text-[10px] font-black text-white/30 uppercase tracking-widest">Price</span>
                                    <span class="text-lg font-black text-white italic">
                                        <?php if($related->price > 0): ?>
                                            ₹<?php echo e(number_format($related->price, 2)); ?>

                                        <?php else: ?>
                                            <span class="text-emerald-400">FREE</span>
                                        <?php endif; ?>
                                    </span>
                                </div>
                                <a href="<?php echo e(route('courses.show', $related)); ?>" class="p-3 bg-white/5 rounded-2xl hover:bg-indigo-600 transition-all duration-300 group/btn">
                                    <svg class="w-6 h-6 text-white group-hover/btn:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7-7 7m-7-11l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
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
<?php /**PATH C:\Users\Ved Patel\Desktop\my laravel learning managment system\resources\views/courses/show.blade.php ENDPATH**/ ?>