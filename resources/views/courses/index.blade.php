<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
            <h2 class="font-semibold text-3xl text-indigo-900 leading-tight">
                {{ __('Explore Courses') }}
            </h2>
            <div class="flex items-center space-x-4">
                <span class="text-sm font-black uppercase tracking-widest text-white/50">Filter By:</span>
                <div class="flex overflow-x-auto space-x-2 pb-2 md:pb-0">
                    <a href="{{ route('courses.index') }}" class="px-4 py-2 {{ !request('category') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-100' : 'bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 text-white/70 hover:bg-transparent' }} rounded-xl text-xs font-bold transition-all whitespace-nowrap">All</a>
                    @foreach($categories as $category)
                        <a href="{{ route('courses.index', ['category' => $category->slug]) }}" class="px-4 py-2 {{ request('category') == $category->slug ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-100' : 'bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 text-white/70 hover:bg-transparent' }} rounded-xl text-xs font-bold transition-all whitespace-nowrap">{{ $category->name }}</a>
                    @endforeach
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-transparent min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @forelse($courses as $course)
                    <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 rounded-[2rem] overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 group border border-white/10 flex flex-col h-full">
                        <div class="relative h-56 overflow-hidden">
                            @if($course->image)
                                <img src="{{ asset('storage/' . $course->image) }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="{{ $course->title }}">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-indigo-600 to-purple-700 flex items-center justify-center transition-transform duration-700 group-hover:scale-110">
                                    <span class="text-white text-6xl font-black italic opacity-20">{{ substr($course->title, 0, 1) }}</span>
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-500"></div>
                            @if($course->price == 0)
                                <div class="absolute top-4 right-4 px-4 py-2 bg-emerald-500 text-white text-[10px] font-black uppercase tracking-widest rounded-full shadow-lg">Free</div>
                            @endif
                        </div>
                        
                        <div class="p-8 flex flex-col flex-1">
                            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-indigo-500 mb-3">{{ $course->category->name ?? 'Uncategorized' }}</span>
                            <h3 class="text-xl font-bold text-white mb-4 line-clamp-2 leading-tight group-hover:text-indigo-600 transition-colors">{{ $course->title }}</h3>
                            
                            <div class="flex items-center mt-auto pt-6 border-t border-gray-50">
                                <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center mr-3 border-2 border-white shadow-sm overflow-hidden">
                                    <span class="text-xs font-bold text-white/60 uppercase">{{ substr($course->instructor->name, 0, 1) }}</span>
                                </div>
                                <div class="flex-1">
                                    <p class="text-xs font-bold text-white/50 uppercase tracking-widest mb-0.5">Instructor</p>
                                    <p class="text-sm font-bold text-white/90">{{ $course->instructor->name }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-2xl font-black text-indigo-600 italic">
                                        {{ $course->price > 0 ? '₹' . number_format($course->price, 2) : 'FREE' }}
                                    </p>
                                </div>
                            </div>

                            <a href="{{ route('courses.show', $course) }}" class="mt-8 w-full py-4 bg-gray-900 text-white text-center rounded-2xl font-black uppercase tracking-[0.2em] text-xs hover:bg-indigo-600 transition-all shadow-xl shadow-gray-100 hover:shadow-indigo-100">
                                View Course
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-20 text-center">
                        <div class="text-6xl mb-4">🔍</div>
                        <h3 class="text-2xl font-bold text-white mb-2 font-sans italic">No courses found matching your criteria</h3>
                        <p class="text-white/50 font-bold uppercase tracking-widest">Try a different category or check back later!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
