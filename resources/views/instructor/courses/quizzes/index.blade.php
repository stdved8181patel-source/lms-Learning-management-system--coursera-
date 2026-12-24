<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4">
            <a href="{{ route('instructor.courses.index') }}" class="p-2 bg-gray-100 rounded-xl hover:bg-gray-200 transition-colors">
                <svg class="w-6 h-6 text-white/70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h2 class="font-semibold text-2xl text-emerald-800 leading-tight">
                Quizzes for {{ $course->title }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12 bg-transparent min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Create Quiz Form -->
            <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 rounded-3xl shadow-sm border border-white/10 p-6 mb-8">
                <form action="{{ route('instructor.courses.quizzes.store', $course) }}" method="POST" class="flex items-end space-x-4">
                    @csrf
                    <div class="flex-1">
                        <x-input-label for="title" :value="__('Quiz Title')" class="text-xs font-black uppercase text-white/50 tracking-widest mb-2" />
                        <x-text-input id="title" name="title" type="text" class="block w-full bg-white text-black border-2 border-white/10 focus:border-emerald-400 focus:ring-4 focus:ring-emerald-100 rounded-2xl p-4 transition-all" placeholder="e.g. Final Assessment" required />
                    </div>
                    <x-primary-button class="bg-indigo-600 hover:bg-indigo-700 text-white font-black uppercase tracking-widest py-4 px-8 rounded-2xl shadow-lg shadow-indigo-100 transition-all h-[58px]">
                        Create Quiz
                    </x-primary-button>
                </form>
            </div>

            <!-- Quizzes List -->
            <div class="space-y-6">
                @forelse($quizzes as $quiz)
                    <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 rounded-3xl shadow-sm border border-white/10 overflow-hidden flex items-center justify-between p-6">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center">
                                <span class="text-xl">📝</span>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-white/90">{{ $quiz->title }}</h3>
                                <p class="text-xs text-white/50 font-bold uppercase tracking-widest">{{ $quiz->questions_count }} Questions</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <a href="{{ route('instructor.quizzes.questions.index', $quiz) }}" class="px-4 py-2 bg-indigo-50 text-indigo-700 rounded-xl text-xs font-black uppercase tracking-widest hover:bg-indigo-100 transition-all">
                                Manage Questions
                            </a>
                            <form action="{{ route('instructor.courses.quizzes.destroy', [$course, $quiz]) }}" method="POST" onsubmit="return confirm('Delete this quiz?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-red-300 hover:text-red-500 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 rounded-3xl p-12 border border-dashed border-white/10 text-center">
                        <p class="text-white/50 font-bold uppercase tracking-widest italic">No quizzes created yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
