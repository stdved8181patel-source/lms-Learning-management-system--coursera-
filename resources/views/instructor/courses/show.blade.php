<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <a href="{{ route('instructor.courses.index') }}" class="p-2 bg-gray-100 rounded-xl hover:bg-gray-200 transition-colors">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <h2 class="font-semibold text-2xl text-emerald-800 leading-tight">{{ $course->title }}</h2>
            </div>
            <a href="{{ route('instructor.courses.edit', $course) }}" class="px-4 py-2 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 transition-all">Edit Course</a>
        </div>
    </x-slot>

    <div class="py-12 bg-transparent min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- Stats --}}
            <div class="grid grid-cols-3 gap-6">
                <div class="bg-[#0f0f1e]/90 border border-white/10 rounded-2xl p-6 text-center">
                    <p class="text-3xl font-black text-white">{{ $stats['enrollments'] }}</p>
                    <p class="text-xs text-white/50 uppercase font-bold mt-1">Students Enrolled</p>
                </div>
                <div class="bg-[#0f0f1e]/90 border border-white/10 rounded-2xl p-6 text-center">
                    <p class="text-3xl font-black text-white">{{ $stats['total_sections'] }}</p>
                    <p class="text-xs text-white/50 uppercase font-bold mt-1">Sections</p>
                </div>
                <div class="bg-[#0f0f1e]/90 border border-white/10 rounded-2xl p-6 text-center">
                    <p class="text-3xl font-black text-white">{{ $stats['total_lessons'] }}</p>
                    <p class="text-xs text-white/50 uppercase font-bold mt-1">Lessons</p>
                </div>
            </div>

            {{-- Course Info --}}
            <div class="bg-[#0f0f1e]/90 border border-white/10 rounded-3xl p-6">
                <h3 class="text-lg font-bold text-white mb-4">Course Details</h3>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div><span class="text-white/50">Category:</span> <span class="text-white font-semibold">{{ $course->category->name ?? 'None' }}</span></div>
                    <div><span class="text-white/50">Price:</span> <span class="text-white font-semibold">₹{{ number_format($course->price, 2) }}</span></div>
                    <div><span class="text-white/50">Status:</span>
                        <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $course->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">{{ ucfirst($course->status) }}</span>
                    </div>
                    <div><span class="text-white/50">Created:</span> <span class="text-white font-semibold">{{ $course->created_at->format('M d, Y') }}</span></div>
                </div>
                @if($course->description)
                    <p class="mt-4 text-white/60 text-sm">{{ $course->description }}</p>
                @endif
            </div>

            {{-- Sections & Lessons --}}
            <div class="bg-[#0f0f1e]/90 border border-white/10 rounded-3xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-white">Sections & Lessons</h3>
                    <a href="{{ route('instructor.courses.sections.index', $course) }}" class="text-sm text-indigo-400 font-bold hover:underline">Manage Sections →</a>
                </div>
                @forelse($course->sections as $section)
                    <div class="mb-4 border border-white/10 rounded-xl p-4">
                        <p class="font-bold text-white mb-2">{{ $section->title }}</p>
                        @if($section->lessons->count())
                            <ul class="space-y-1 ml-4">
                                @foreach($section->lessons as $lesson)
                                    <li class="text-white/60 text-sm flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-indigo-400 inline-block"></span>{{ $lesson->title }}
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-white/40 text-xs ml-4 italic">No lessons yet.</p>
                        @endif
                    </div>
                @empty
                    <p class="text-white/40 italic text-sm">No sections yet. <a href="{{ route('instructor.courses.sections.index', $course) }}" class="text-indigo-400 hover:underline">Add sections →</a></p>
                @endforelse
            </div>

            {{-- Quizzes --}}
            <div class="bg-[#0f0f1e]/90 border border-white/10 rounded-3xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-white">Quizzes</h3>
                    <a href="{{ route('instructor.courses.quizzes.index', $course) }}" class="text-sm text-indigo-400 font-bold hover:underline">Manage Quizzes →</a>
                </div>
                @forelse($course->quizzes as $quiz)
                    <div class="flex items-center justify-between p-3 border border-white/10 rounded-xl mb-2">
                        <span class="text-white font-semibold">{{ $quiz->title }}</span>
                        <a href="{{ route('instructor.quizzes.questions.index', $quiz) }}" class="text-xs text-indigo-400 hover:underline">Questions →</a>
                    </div>
                @empty
                    <p class="text-white/40 italic text-sm">No quizzes yet.</p>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
