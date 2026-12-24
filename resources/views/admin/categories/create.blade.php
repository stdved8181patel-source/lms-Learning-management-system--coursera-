<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white/90 leading-tight">
            {{ __('Add New Category') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-transparent min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 rounded-3xl shadow-xl border border-white/10 p-8">
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-6">
                        <x-input-label for="name" :value="__('Category Name')" class="text-sm font-bold uppercase tracking-wider text-white/50 mb-2" />
                        <x-text-input id="name" name="name" type="text" class="block mt-1 w-full bg-white text-black border-2 border-white/10 focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100 rounded-2xl p-4 transition-all" placeholder="e.g. Web Development" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-50 mt-8">
                        <a href="{{ route('admin.categories.index') }}" class="text-sm font-bold text-white/50 hover:text-white/70 transition-colors">
                            Cancel
                        </a>
                        <x-primary-button class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-2xl shadow-lg shadow-indigo-100 transition-all active:scale-95">
                            {{ __('Save Category') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
