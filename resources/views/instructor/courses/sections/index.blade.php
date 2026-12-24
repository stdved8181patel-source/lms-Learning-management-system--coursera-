<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4">
            <a href="{{ route('instructor.courses.index') }}" class="p-2 bg-gray-100 rounded-xl hover:bg-gray-200 transition-colors">
                <svg class="w-6 h-6 text-white/70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h2 class="font-semibold text-2xl text-emerald-800 leading-tight">
                Curriculum: {{ $course->title }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12 bg-transparent min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Add Section Form -->
            <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 rounded-3xl shadow-sm border border-white/10 p-6 mb-8">
                <form action="{{ route('instructor.courses.sections.store', $course) }}" method="POST" class="flex items-end space-x-4">
                    @csrf
                    <div class="flex-1">
                        <x-input-label for="title" :value="__('New Section Title')" class="text-xs font-black uppercase text-white/50 tracking-widest mb-2" />
                        <x-text-input id="title" name="title" type="text" class="block w-full bg-white text-black border-2 border-white/10 focus:border-emerald-400 focus:ring-4 focus:ring-emerald-100 rounded-2xl p-4 transition-all" placeholder="e.g. Introduction to Laravel" required />
                    </div>
                    <x-primary-button class="bg-emerald-600 hover:bg-emerald-700 text-white font-black uppercase tracking-widest py-4 px-8 rounded-2xl shadow-lg shadow-emerald-100 transition-all h-[58px]">
                        Add Section
                    </x-primary-button>
                </form>
            </div>

            <!-- Sections List -->
            <div class="space-y-6">
                @foreach($sections as $section)
                    <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 rounded-3xl shadow-sm border border-white/10 overflow-hidden group">
                        <div class="p-6 bg-transparent flex items-center justify-between border-b border-white/10">
                            <div class="flex items-center space-x-3">
                                <span class="w-8 h-8 bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 border border-white/10 text-white/50 rounded-lg flex items-center justify-center font-bold text-sm">
                                    {{ $section->order }}
                                </span>
                                <h3 class="text-lg font-bold text-white/90">{{ $section->title }}</h3>
                            </div>
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('instructor.sections.lessons.index', $section) }}" class="px-4 py-2 bg-indigo-50 text-indigo-700 rounded-xl text-xs font-black uppercase tracking-widest hover:bg-indigo-100 transition-all">
                                    Manage Lessons ({{ $section->lessons->count() }})
                                </a>
                                <form action="{{ route('instructor.courses.sections.destroy', [$course, $section]) }}" method="POST" onsubmit="return confirm('Delete this section and all its lessons?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-red-400 hover:text-red-600 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                        
                        <!-- Mini Lessons List -->
                        <div class="p-4 space-y-2">
                            @forelse($section->lessons as $lesson)
                                <div class="flex items-center justify-between p-3 rounded-2xl bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 border border-gray-50 group-hover:border-white/10 transition-all">
                                    <div class="flex items-center space-x-3">
                                        <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        <span class="text-sm font-medium text-white/70">{{ $lesson->title }}</span>
                                    </div>
                                    <span class="text-[10px] font-black uppercase text-gray-300 tracking-widest">{{ $lesson->video_url ? 'Video' : 'Text' }}</span>
                                </div>
                            @empty
                                <p class="text-center py-4 text-xs font-bold text-gray-300 uppercase tracking-widest italic">No lessons in this section</p>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </div>

            @if($sections->isEmpty())
                <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 rounded-3xl p-12 border border-dashed border-white/10 text-center">
                    <p class="text-white/50 font-bold uppercase tracking-widest italic">No sections created yet. Add your first section above.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
