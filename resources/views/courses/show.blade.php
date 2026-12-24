<x-app-layout>
    <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-20 flex flex-col md:flex-row items-center gap-12">
            <!-- Hero Left -->
            <div class="flex-1">
                <nav class="flex mb-6 text-sm font-black uppercase tracking-widest text-indigo-500">
                    <a href="{{ route('courses.index') }}" class="hover:text-indigo-700">Courses</a>
                    <span class="mx-3 text-gray-300">/</span>
                    <span>{{ $course->category->name ?? 'Uncategorized' }}</span>
                </nav>
                <h1 class="text-4xl md:text-6xl font-black text-white leading-tight mb-8">
                    {{ $course->title }}
                </h1>
                <div class="flex items-center space-x-8 mb-10">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-indigo-100 rounded-2xl flex items-center justify-center mr-4 shadow-sm border border-indigo-50">
                            <span class="text-lg font-black text-indigo-600">{{ substr($course->instructor->name, 0, 1) }}</span>
                        </div>
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-widest text-white/50">Expert Instructor</p>
                            <p class="font-bold text-white/90">{{ $course->instructor->name }}</p>
                        </div>
                    </div>
                </div>
                
                @if(!$isEnrolled)
                    <form action="{{ route('courses.enroll', $course) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full md:w-auto px-12 py-5 bg-indigo-600 text-white font-black uppercase tracking-[0.2em] rounded-2xl shadow-2xl shadow-indigo-100 hover:bg-indigo-700 hover:-translate-y-1 transition-all duration-300 flex items-center justify-center">
                            @if($course->price > 0)
                                Buy Course - ₹{{ number_format($course->price, 2) }}
                            @else
                                Enroll for Free
                            @endif
                            <svg class="ml-3 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7-7 7m-7-11l7 7-7 7"></path></svg>
                        </button>
                    </form>
                @else
                    <div class="space-y-4">
                        <div class="flex items-center space-x-4 flex-wrap gap-y-3">
                            <span class="px-6 py-4 bg-emerald-50 text-emerald-700 font-black uppercase tracking-widest text-xs rounded-2xl border-2 border-emerald-100 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                Enrolled
                            </span>
                            @php
                                $firstLesson = $course->sections->first()?->lessons->first();
                            @endphp
                            @if($firstLesson)
                                <a href="{{ route('lessons.show', $firstLesson) }}" class="px-8 py-4 bg-indigo-600 text-white font-black uppercase tracking-widest text-xs rounded-2xl shadow-xl shadow-indigo-100 hover:bg-indigo-700 transition-all">
                                    Continue Learning
                                </a>
                            @endif
                            @if($certificate)
                                <a href="{{ route('courses.certificate', $course) }}" class="px-8 py-4 bg-gradient-to-r from-yellow-400 to-amber-500 text-white font-black uppercase tracking-widest text-xs rounded-2xl shadow-xl shadow-amber-100 hover:from-yellow-500 hover:to-amber-600 transition-all flex items-center">
                                    🎓 View Certificate
                                </a>
                            @endif
                        </div>

                        {{-- Progress Bar --}}
                        @if($totalLessons > 0)
                            @php $progressPercent = round(($completedLessons / $totalLessons) * 100); @endphp
                            <div class="flex items-center space-x-4 mt-2">
                                <div class="flex-1 bg-gray-200 rounded-full h-3 max-w-xs">
                                    <div class="h-3 rounded-full transition-all duration-500 {{ $progressPercent == 100 ? 'bg-emerald-500' : 'bg-indigo-500' }}" style="width: {{ $progressPercent }}%"></div>
                                </div>
                                <span class="text-sm font-bold {{ $progressPercent == 100 ? 'text-emerald-600' : 'text-white/60' }}">
                                    {{ $completedLessons }}/{{ $totalLessons }} Lessons ({{ $progressPercent }}%)
                                </span>
                                @if($progressPercent == 100 && !$certificate)
                                    <span class="text-xs font-bold text-amber-500 italic">✨ Course completed! Certificate pending...</span>
                                @endif
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Hero Right -->
            <div class="w-full md:w-96">
                <div class="relative group">
                    <div class="absolute -inset-2 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-[3rem] opacity-20 blur-2xl group-hover:opacity-30 transition-all"></div>
                    @if($course->image)
                        <img src="{{ asset('storage/' . $course->image) }}" class="relative w-full aspect-square md:aspect-auto h-[400px] object-cover rounded-[2.5rem] shadow-2xl border-8 border-white" alt="{{ $course->title }}">
                    @else
                        <div class="relative w-full h-[400px] bg-gradient-to-br from-indigo-500 to-purple-600 rounded-[2.5rem] shadow-2xl border-8 border-white flex items-center justify-center">
                            <span class="text-white text-9xl font-black opacity-30 italic">{{ substr($course->title, 0, 1) }}</span>
                        </div>
                    @endif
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
                            {!! nl2br(e($course->description)) !!}
                        </div>
                    </section>

                    <!-- Curriculum -->
                    <section>
                        <h3 class="text-2xl font-black text-white mb-8 flex items-center">
                            <span class="w-1.5 h-8 bg-purple-600 rounded-full mr-4"></span>
                            Curriculum
                        </h3>
                        <div class="space-y-6">
                            @forelse($course->sections as $section)
                                <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 rounded-3xl shadow-sm border border-white/10 overflow-hidden">
                                    <div class="p-6 bg-transparent flex items-center justify-between">
                                        <h4 class="font-black text-white/90 tracking-tight flex items-center italic">
                                            <span class="text-indigo-400 mr-2 text-sm not-italic font-black">S{{ $section->order }}:</span>
                                            {{ $section->title }}
                                        </h4>
                                        <span class="text-xs font-black text-white/50 uppercase tracking-widest">{{ $section->lessons->count() }} Lessons</span>
                                    </div>
                                    <div class="p-4 space-y-2">
                                        @forelse($section->lessons as $lesson)
                                            <div class="flex items-center justify-between p-4 rounded-2xl border border-transparent hover:border-indigo-100 hover:bg-indigo-50 group transition-all duration-300">
                                                <div class="flex items-center space-x-4">
                                                    @if($lesson->video_url)
                                                        <div class="w-10 h-10 bg-red-50 text-red-500 rounded-xl flex items-center justify-center group-hover:bg-red-500 group-hover:text-white transition-all">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path></svg>
                                                        </div>
                                                    @else
                                                        <div class="w-10 h-10 bg-blue-50 text-blue-500 rounded-xl flex items-center justify-center group-hover:bg-blue-500 group-hover:text-white transition-all">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                                        </div>
                                                    @endif
                                                    <span class="font-bold text-white/80 group-hover:text-white">{{ $lesson->title }}</span>
                                                </div>
                                                @if($isEnrolled)
                                                    <a href="{{ route('lessons.show', $lesson) }}" class="text-[10px] font-black uppercase tracking-widest text-indigo-400 group-hover:text-indigo-600 transition-colors">Start Lesson</a>
                                                @else
                                                    <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                                @endif
                                            </div>
                                        @empty
                                            <p class="text-center py-4 text-xs font-black text-gray-300 uppercase tracking-widest italic">Wait for curriculum update</p>
                                        @endforelse
                                    </div>
                                </div>
                            @empty
                                <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 rounded-3xl p-12 border border-dashed border-white/10 text-center">
                                    <p class="text-white/50 font-black uppercase tracking-widest italic italic">Coming Soon...</p>
                                </div>
                            @endforelse
                        </div>
                    </section>

                    <!-- Exams & Quizzes -->
                    @if($course->quizzes->count() > 0)
                    <section>
                        <h3 class="text-2xl font-black text-white mb-8 flex items-center">
                            <span class="w-1.5 h-8 bg-orange-500 rounded-full mr-4"></span>
                            Exams & Quizzes
                        </h3>
                        <div class="space-y-4">
                            @foreach($course->quizzes as $quiz)
                                <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 rounded-3xl shadow-sm border border-white/10 overflow-hidden p-6 flex items-center justify-between hover:shadow-md transition-all">
                                    <div class="flex items-center space-x-4">
                                        <div class="w-12 h-12 bg-orange-50 text-orange-500 rounded-2xl flex items-center justify-center flex-shrink-0">
                                            <span class="text-xl">📝</span>
                                        </div>
                                        <div>
                                            <h4 class="text-lg font-bold text-white/90">{{ $quiz->title }}</h4>
                                            <p class="text-xs text-white/50 font-bold uppercase tracking-widest mt-1">
                                                {{ $quiz->questions_count }} Questions
                                                @if($isEnrolled && isset($quizResults[$quiz->id]))
                                                    <span class="ml-3 {{ $quizResults[$quiz->id]->score >= ($quizResults[$quiz->id]->total_questions / 2) ? 'text-emerald-500' : 'text-red-400' }}">
                                                        • Last Score: {{ $quizResults[$quiz->id]->score }}/{{ $quizResults[$quiz->id]->total_questions }}
                                                    </span>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    @if($isEnrolled)
                                        <a href="{{ route('quizzes.show', $quiz) }}" class="px-6 py-3 bg-orange-500 text-white font-black uppercase tracking-widest text-xs rounded-2xl shadow-lg shadow-orange-100 hover:bg-orange-600 transition-all whitespace-nowrap flex items-center">
                                            @if(isset($quizResults[$quiz->id]))
                                                Retake Exam
                                            @else
                                                Take Exam
                                            @endif
                                            <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7-7 7"></path></svg>
                                        </a>
                                    @else
                                        <div class="flex items-center space-x-2 text-gray-300">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                            <span class="text-xs font-black uppercase tracking-widest">Enroll to access</span>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </section>
                    @endif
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
    @if($relatedCourses->count() > 0)
    <div class="py-20 bg-[#0f0f1e]/50 backdrop-blur-sm border-t border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-12">
                <div>
                    <h3 class="text-3xl font-black text-white italic">Related Courses</h3>
                    <p class="text-white/50 font-bold uppercase tracking-widest text-xs mt-2">Discover more courses in {{ $course->category->name ?? 'this category' }}</p>
                </div>
                <a href="{{ route('courses.index', ['category' => $course->category->slug ?? '']) }}" class="text-indigo-400 font-black uppercase tracking-widest text-xs hover:text-indigo-300 transition-colors flex items-center">
                    View All
                    <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($relatedCourses as $related)
                    <div class="group relative bg-[#1a1a2e]/80 border border-white/10 rounded-[2.5rem] overflow-hidden hover:-translate-y-2 transition-all duration-500 shadow-2xl">
                        <!-- Course Image -->
                        <div class="relative aspect-video overflow-hidden">
                            @if($related->image)
                                <img src="{{ asset('storage/' . $related->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="{{ $related->title }}">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-indigo-600 to-purple-700 flex items-center justify-center">
                                    <span class="text-white text-5xl font-black opacity-30 italic">{{ substr($related->title, 0, 1) }}</span>
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-[#1a1a2e] to-transparent opacity-60"></div>
                            <div class="absolute top-4 left-4">
                                <span class="px-4 py-1.5 bg-indigo-600/90 backdrop-blur-md text-white text-[10px] font-black uppercase tracking-widest rounded-full border border-white/20 shadow-lg">
                                    {{ $related->category->name ?? 'Uncategorized' }}
                                </span>
                            </div>
                        </div>

                        <!-- Course Content -->
                        <div class="p-8">
                            <div class="flex items-center space-x-3 mb-4">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-indigo-500 to-purple-500 flex items-center justify-center text-[10px] font-black text-white border border-white/20">
                                    {{ substr($related->instructor->name, 0, 1) }}
                                </div>
                                <span class="text-xs font-bold text-white/60 tracking-wider uppercase">{{ $related->instructor->name }}</span>
                            </div>

                            <h4 class="text-xl font-black text-white mb-4 line-clamp-2 leading-tight group-hover:text-indigo-400 transition-colors italic">
                                {{ $related->title }}
                            </h4>

                            <div class="flex items-center justify-between mt-auto pt-6 border-t border-white/5">
                                <div class="flex flex-col">
                                    <span class="text-[10px] font-black text-white/30 uppercase tracking-widest">Price</span>
                                    <span class="text-lg font-black text-white italic">
                                        @if($related->price > 0)
                                            ₹{{ number_format($related->price, 2) }}
                                        @else
                                            <span class="text-emerald-400">FREE</span>
                                        @endif
                                    </span>
                                </div>
                                <a href="{{ route('courses.show', $related) }}" class="p-3 bg-white/5 rounded-2xl hover:bg-indigo-600 transition-all duration-300 group/btn">
                                    <svg class="w-6 h-6 text-white group-hover/btn:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7-7 7m-7-11l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
</x-app-layout>
