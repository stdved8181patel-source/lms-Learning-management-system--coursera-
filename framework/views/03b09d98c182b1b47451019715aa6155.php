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
        <div class="flex items-center space-x-4">
            <a href="<?php echo e(route('courses.show', $course)); ?>" class="p-2 bg-gray-100 rounded-xl hover:bg-gray-200 transition-colors">
                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h2 class="font-semibold text-2xl text-indigo-800 leading-tight">
                    📝 <?php echo e($quiz->title); ?>

                </h2>
                <p class="text-sm text-gray-500 mt-1"><?php echo e($course->title); ?></p>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <?php if(session('success')): ?>
                <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-6 py-4 rounded-2xl font-bold flex items-center">
                    <svg class="w-6 h-6 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-2xl font-bold">
                    <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>

            
            <?php if($previousResult): ?>
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 mb-8">
                    <h3 class="text-lg font-black text-gray-800 uppercase tracking-widest mb-6 flex items-center">
                        <span class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center mr-3">🏆</span>
                        Your Last Result
                    </h3>
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-4xl font-black <?php echo e($previousResult->score >= ($previousResult->total_questions / 2) ? 'text-emerald-600' : 'text-red-500'); ?>">
                                <?php echo e($previousResult->score); ?> / <?php echo e($previousResult->total_questions); ?>

                            </p>
                            <p class="text-sm text-gray-400 font-bold mt-1">
                                <?php echo e(round(($previousResult->score / max($previousResult->total_questions, 1)) * 100)); ?>% Score
                            </p>
                        </div>
                        <div class="text-right">
                            <?php
                                $percentage = round(($previousResult->score / max($previousResult->total_questions, 1)) * 100);
                            ?>
                            <?php if($percentage >= 80): ?>
                                <span class="px-4 py-2 bg-emerald-50 text-emerald-700 font-black text-xs uppercase tracking-widest rounded-xl border border-emerald-200">🌟 Excellent</span>
                            <?php elseif($percentage >= 50): ?>
                                <span class="px-4 py-2 bg-yellow-50 text-yellow-700 font-black text-xs uppercase tracking-widest rounded-xl border border-yellow-200">👍 Passed</span>
                            <?php else: ?>
                                <span class="px-4 py-2 bg-red-50 text-red-600 font-black text-xs uppercase tracking-widest rounded-xl border border-red-200">Try Again</span>
                            <?php endif; ?>
                            <p class="text-xs text-gray-400 mt-2">Attempted: <?php echo e($previousResult->attempted_at ? \Carbon\Carbon::parse($previousResult->attempted_at)->diffForHumans() : 'N/A'); ?></p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            
            <?php if($quiz->questions->count() > 0): ?>
                <form action="<?php echo e(route('quizzes.submit', $quiz)); ?>" method="POST">
                    <?php echo csrf_field(); ?>

                    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 md:p-8 mb-6">
                        <div class="flex items-center justify-between mb-8">
                            <p class="text-xs font-black uppercase tracking-widest text-gray-400">
                                <?php echo e($quiz->questions->count()); ?> Questions
                            </p>
                            <p class="text-xs font-black uppercase tracking-widest text-indigo-500">
                                Select the correct answer for each question
                            </p>
                        </div>

                        <div class="space-y-10">
                            <?php $__currentLoopData = $quiz->questions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $qIndex => $question): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="pb-8 <?php echo e(!$loop->last ? 'border-b border-gray-100' : ''); ?>">
                                    <div class="flex items-start space-x-4 mb-5">
                                        <span class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center font-black text-sm flex-shrink-0">
                                            <?php echo e($qIndex + 1); ?>

                                        </span>
                                        <p class="text-gray-800 font-bold text-lg pt-1.5"><?php echo e($question->question_text); ?></p>
                                    </div>

                                    <div class="ml-14 space-y-3">
                                        <?php $__currentLoopData = $question->answers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $answer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <label class="flex items-center space-x-3 p-4 rounded-2xl border-2 border-gray-100 hover:border-indigo-300 hover:bg-indigo-50 cursor-pointer transition-all group">
                                                <input type="radio" 
                                                       name="question_<?php echo e($question->id); ?>" 
                                                       value="<?php echo e($answer->id); ?>" 
                                                       class="w-5 h-5 text-indigo-600 border-gray-300 focus:ring-indigo-500"
                                                       required>
                                                <span class="text-gray-700 font-medium group-hover:text-gray-900"><?php echo e($answer->answer_text); ?></span>
                                            </label>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <a href="<?php echo e(route('courses.show', $course)); ?>" class="text-sm font-black uppercase tracking-widest text-gray-400 hover:text-gray-600 transition-colors">
                            ← Back to Course
                        </a>
                        <button type="submit" class="px-10 py-4 bg-indigo-600 text-white font-black uppercase tracking-widest rounded-2xl shadow-xl shadow-indigo-100 hover:bg-indigo-700 hover:-translate-y-0.5 transition-all active:scale-95">
                            Submit Exam 🚀
                        </button>
                    </div>
                </form>
            <?php else: ?>
                <div class="bg-white rounded-3xl p-12 border border-dashed border-gray-200 text-center">
                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-4xl">📝</span>
                    </div>
                    <h4 class="text-xl font-bold text-gray-900 mb-2">No Questions Yet</h4>
                    <p class="text-gray-500 mb-6">The instructor hasn't added questions to this quiz yet.</p>
                    <a href="<?php echo e(route('courses.show', $course)); ?>" class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 transition-all">
                        Back to Course
                    </a>
                </div>
            <?php endif; ?>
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
<?php /**PATH C:\Users\Ved Patel\Desktop\my laravel learning managment system\resources\views/quizzes/show.blade.php ENDPATH**/ ?>