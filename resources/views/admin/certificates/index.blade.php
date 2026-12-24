<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white/90 leading-tight">
            {{ __('Manage Certificates') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-transparent min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-6 py-4 rounded-2xl font-bold">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-2xl font-bold">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 rounded-3xl shadow-sm border border-white/10 overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-transparent border-b border-white/10">
                        <tr>
                            <th class="px-6 py-4 text-xs font-black text-white/50 uppercase tracking-widest">Student</th>
                            <th class="px-6 py-4 text-xs font-black text-white/50 uppercase tracking-widest">Course</th>
                            <th class="px-6 py-4 text-xs font-black text-white/50 uppercase tracking-widest">Progress</th>
                            <th class="px-6 py-4 text-xs font-black text-white/50 uppercase tracking-widest">Status</th>
                            <th class="px-6 py-4 text-xs font-black text-white/50 uppercase tracking-widest text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($enrollments as $enrollment)
                            <tr class="hover:bg-transparent transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                                            <span class="font-black text-indigo-600 text-sm">{{ substr($enrollment->user->name, 0, 1) }}</span>
                                        </div>
                                        <div>
                                            <div class="font-bold text-white/90">{{ $enrollment->user->name }}</div>
                                            <div class="text-xs text-white/50">{{ $enrollment->user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-white/80 text-sm">{{ $enrollment->course->title }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="flex-1 bg-gray-200 rounded-full h-2 w-24">
                                            @php
                                                $percent = $enrollment->total_lessons > 0 
                                                    ? round(($enrollment->completed_lessons / $enrollment->total_lessons) * 100) 
                                                    : 0;
                                            @endphp
                                            <div class="h-2 rounded-full {{ $percent == 100 ? 'bg-emerald-500' : 'bg-indigo-500' }}" style="width: {{ $percent }}%"></div>
                                        </div>
                                        <span class="text-xs font-bold text-white/60">{{ $enrollment->completed_lessons }}/{{ $enrollment->total_lessons }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @if($enrollment->certificate)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-emerald-50 text-emerald-600 border border-emerald-200">
                                            🎓 Certified — {{ $enrollment->certificate->certificate_code }}
                                        </span>
                                    @elseif($enrollment->is_course_completed)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-yellow-50 text-yellow-600 border border-yellow-200">
                                            ✅ Completed — Awaiting Certificate
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-gray-100 text-white/60">
                                            📖 In Progress
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @if($enrollment->certificate)
                                        <form action="{{ route('admin.certificates.destroy', $enrollment->certificate) }}" method="POST" class="inline" onsubmit="return confirm('Revoke this certificate?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-4 py-2 bg-red-50 text-red-600 rounded-xl text-xs font-black uppercase tracking-widest hover:bg-red-100 transition-all">
                                                Revoke
                                            </button>
                                        </form>
                                    @elseif($enrollment->is_course_completed)
                                        <form action="{{ route('admin.certificates.store') }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="user_id" value="{{ $enrollment->user_id }}">
                                            <input type="hidden" name="course_id" value="{{ $enrollment->course_id }}">
                                            <button type="submit" class="px-4 py-2 bg-emerald-500 text-white rounded-xl text-xs font-black uppercase tracking-widest hover:bg-emerald-600 transition-all shadow-lg shadow-emerald-100">
                                                🎓 Issue Certificate
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-gray-300 font-bold italic">Not eligible</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-white/60 italic font-medium">
                                    No enrollments found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
