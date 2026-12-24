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
                    📊 Exam Results
                </h2>
                <p class="text-sm text-gray-500 mt-1"><?php echo e($quiz->title); ?> — <?php echo e($course->title); ?></p>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            
            <?php
                $percentage = round(($result->score / max($result->total_questions, 1)) * 100);
            ?>
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-8 md:p-10 mb-10 text-center">
                <div class="w-24 h-24 mx-auto rounded-full flex items-center justify-center mb-6 <?php echo e($percentage >= 80 ? 'bg-emerald-50 border-4 border-emerald-200' : ($percentage >= 50 ? 'bg-yellow-50 border-4 border-yellow-200' : 'bg-red-50 border-4 border-red-200')); ?>">
                    <?php if($percentage >= 80): ?>
                        <span class="text-4xl">🌟</span>
                    <?php elseif($percentage >= 50): ?>
                        <span class="text-4xl">👍</span>
                    <?php else: ?>
                        <span class="text-4xl">😞</span>
                    <?php endif; ?>
                </div>

                <h3 class="text-5xl font-black <?php echo e($percentage >= 80 ? 'text-emerald-600' : ($percentage >= 50 ? 'text-yellow-600' : 'text-red-500')); ?> mb-2">
                    <?php echo e($result->score); ?> / <?php echo e($result->total_questions); ?>

                </h3>
                <p class="text-lg font-bold text-gray-400 mb-4"><?php echo e($percentage); ?>% Score</p>

                <?php if($percentage >= 80): ?>
                    <span class="inline-block px-6 py-2 bg-emerald-50 text-emerald-700 font-black text-sm uppercase tracking-widest rounded-2xl border border-emerald-200">🎉 Excellent! Well Done!</span>
                <?php elseif($percentage >= 50): ?>
                    <span class="inline-block px-6 py-2 bg-yellow-50 text-yellow-700 font-black text-sm uppercase tracking-widest rounded-2xl border border-yellow-200">✅ Passed! Keep Learning!</span>
                <?php else: ?>
                    <span class="inline-block px-6 py-2 bg-red-50 text-red-600 font-black text-sm uppercase tracking-widest rounded-2xl border border-red-200">❌ Failed — Review & Try Again</span>
                <?php endif; ?>

                <div class="flex items-center justify-center space-x-8 mt-8 pt-6 border-t border-gray-100">
                    <div>
                        <p class="text-2xl font-black text-emerald-500"><?php echo e($result->score); ?></p>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Correct</p>
                    </div>
                    <div class="w-px h-10 bg-gray-200"></div>
                    <div>
                        <p class="text-2xl font-black text-red-400"><?php echo e($result->total_questions - $result->score); ?></p>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Wrong</p>
                    </div>
                    <div class="w-px h-10 bg-gray-200"></div>
                    <div>
                        <p class="text-2xl font-black text-gray-800"><?php echo e($result->total_questions); ?></p>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Total</p>
                    </div>
                </div>
            </div>

            
            <h3 class="text-xl font-black text-gray-800 mb-6 flex items-center">
                <span class="w-1.5 h-6 bg-indigo-600 rounded-full mr-3"></span>
                Detailed Answers
            </h3>

            <div class="space-y-6">
                <?php $__currentLoopData = $quiz->questions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $qIndex => $question): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $selectedId = $selectedAnswers[$question->id] ?? null;
                        $correctAnswer = $question->answers->where('is_correct', true)->first();
                        $isCorrect = $selectedId && $correctAnswer && $correctAnswer->id == $selectedId;
                    ?>

                    <div class="bg-white rounded-3xl shadow-sm border-2 overflow-hidden <?php echo e($isCorrect ? 'border-emerald-200' : 'border-red-200'); ?>">
                        
                        <div class="px-6 py-4 flex items-center justify-between <?php echo e($isCorrect ? 'bg-emerald-50' : 'bg-red-50'); ?>">
                            <div class="flex items-center space-x-3">
                                <span class="w-10 h-10 rounded-xl flex items-center justify-center font-black text-sm flex-shrink-0 <?php echo e($isCorrect ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-600'); ?>">
                                    Q<?php echo e($qIndex + 1); ?>

                                </span>
                                <p class="font-bold text-gray-800"><?php echo e($question->question_text); ?></p>
                            </div>
                            <?php if($isCorrect): ?>
                                <span class="flex-shrink-0 px-3 py-1 bg-emerald-100 text-emerald-700 text-xs font-black uppercase tracking-widest rounded-xl">✓ Correct</span>
                            <?php else: ?>
                                <span class="flex-shrink-0 px-3 py-1 bg-red-100 text-red-600 text-xs font-black uppercase tracking-widest rounded-xl">✗ Wrong</span>
                            <?php endif; ?>
                        </div>

                        
                        <div class="p-6 space-y-3">
                            <?php $__currentLoopData = $question->answers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $answer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $isSelected = $selectedId == $answer->id;
                                    $isThisCorrect = $answer->is_correct;
                                ?>

                                <div class="flex items-center space-x-3 px-4 py-3 rounded-xl border-2 transition-all
                                    <?php if($isThisCorrect): ?>
                                        bg-emerald-50 border-emerald-300
                                    <?php elseif($isSelected && !$isThisCorrect): ?>
                                        bg-red-50 border-red-300
                                    <?php else: ?>
                                        bg-gray-50 border-gray-100
                                    <?php endif; ?>
                                ">
                                    
                                    <?php if($isThisCorrect): ?>
                                        <svg class="w-6 h-6 text-emerald-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    <?php elseif($isSelected && !$isThisCorrect): ?>
                                        <svg class="w-6 h-6 text-red-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
                                    <?php else: ?>
                                        <div class="w-6 h-6 rounded-full border-2 border-gray-300 flex-shrink-0"></div>
                                    <?php endif; ?>

                                    
                                    <span class="font-medium
                                        <?php if($isThisCorrect): ?>
                                            text-emerald-700 font-bold
                                        <?php elseif($isSelected && !$isThisCorrect): ?>
                                            text-red-600 line-through
                                        <?php else: ?>
                                            text-gray-500
                                        <?php endif; ?>
                                    "><?php echo e($answer->answer_text); ?></span>

                                    
                                    <?php if($isSelected && $isThisCorrect): ?>
                                        <span class="ml-auto text-xs font-black text-emerald-600 uppercase tracking-widest">Your Answer ✓</span>
                                    <?php elseif($isSelected && !$isThisCorrect): ?>
                                        <span class="ml-auto text-xs font-black text-red-500 uppercase tracking-widest">Your Answer ✗</span>
                                    <?php elseif($isThisCorrect): ?>
                                        <span class="ml-auto text-xs font-black text-emerald-600 uppercase tracking-widest">Correct Answer</span>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            
                            <?php if(!$isCorrect && $correctAnswer): ?>
                                <div class="mt-3 px-4 py-3 bg-blue-50 border border-blue-100 rounded-xl">
                                    <p class="text-sm text-blue-700 font-bold">
                                        💡 The correct answer is: <span class="text-blue-900"><?php echo e($correctAnswer->answer_text); ?></span>
                                    </p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            
            <div class="flex items-center justify-between mt-10 pt-8 border-t border-gray-200">
                <a href="<?php echo e(route('courses.show', $course)); ?>" class="text-sm font-black uppercase tracking-widest text-gray-400 hover:text-gray-600 transition-colors">
                    ← Back to Course
                </a>
                <a href="<?php echo e(route('quizzes.show', $quiz)); ?>" class="px-8 py-4 bg-indigo-600 text-white font-black uppercase tracking-widest text-xs rounded-2xl shadow-xl shadow-indigo-100 hover:bg-indigo-700 hover:-translate-y-0.5 transition-all active:scale-95 flex items-center">
                    🔄 Retake Exam
                </a>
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
<?php /**PATH C:\Users\Ved Patel\Desktop\my laravel learning managment system\resources\views/quizzes/result.blade.php ENDPATH**/ ?>