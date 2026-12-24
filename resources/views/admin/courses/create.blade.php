<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white/90 leading-tight">
            {{ __('Create New Course') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-transparent min-h-screen font-sans">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 rounded-3xl shadow-xl border border-white/10 p-8 md:p-12 transition-all">
                <form action="{{ route('admin.courses.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                        <div>
                            <x-input-label for="title" :value="__('Course Title')" class="text-xs font-black uppercase text-white/50 tracking-widest mb-2" />
                            <x-text-input id="title" name="title" type="text" class="block w-full bg-white text-black border-2 border-white/10 focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100 rounded-2xl p-4 transition-all" placeholder="e.g. Master Laravel from Scratch" :value="old('title')" required />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="category_id" :value="__('Category')" class="text-xs font-black uppercase text-white/50 tracking-widest mb-2" />
                            <select id="category_id" name="category_id" class="block w-full border-2 border-white/10 bg-white text-black focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100 rounded-2xl p-4 transition-all appearance-none" style="color: black; background-color: white;" required>
                                <option value="" class="text-black" style="color: black; background-color: white;">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" class="text-black" style="color: black; background-color: white;" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                        </div>
                    </div>

                    <div class="mb-8">
                        <x-input-label for="instructor_id" :value="__('Assign Instructor')" class="text-xs font-black uppercase text-white/50 tracking-widest mb-2" />
                        <select id="instructor_id" name="instructor_id" class="block w-full border-2 border-white/10 bg-white text-black focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100 rounded-2xl p-4 transition-all appearance-none" required>
                            <option value="" class="text-black">Select Instructor</option>
                            @foreach($instructors as $instructor)
                                <option value="{{ $instructor->id }}" class="text-black" {{ old('instructor_id') == $instructor->id ? 'selected' : '' }}>{{ $instructor->name }} ({{ $instructor->email }})</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('instructor_id')" class="mt-2" />
                    </div>

                    <div class="mb-8">
                        <x-input-label for="description" :value="__('Course Description')" class="text-xs font-black uppercase text-white/50 tracking-widest mb-2" />
                        <textarea id="description" name="description" rows="5" class="block w-full bg-white text-black border-2 border-white/10 focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100 rounded-2xl p-4 transition-all" placeholder="What will students learn?">{{ old('description') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                        <div>
                            <x-input-label for="price" :value="__('Course Price (₹)')" class="text-xs font-black uppercase text-white/50 tracking-widest mb-2" />
                            <x-text-input id="price" name="price" type="number" step="0.01" class="block w-full bg-white text-black border-2 border-white/10 focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100 rounded-2xl p-4 transition-all" placeholder="0.00 (Enter 0 for free)" :value="old('price', '0')" required />
                            <x-input-error :messages="$errors->get('price')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="image" :value="__('Course Cover Image')" class="text-xs font-black uppercase text-white/50 tracking-widest mb-2" />
                            <div class="relative">
                                <input id="image" name="image" type="file" class="hidden" accept="image/*" onchange="previewImage(event)">
                                <label for="image" class="flex items-center justify-center border-2 border-dashed border-white/10 hover:border-indigo-400 hover:bg-indigo-50 rounded-2xl p-4 cursor-pointer transition-all group h-14">
                                    <span class="text-white/60 font-bold group-hover:text-indigo-600 truncate" id="file-chosen">Choose cover image...</span>
                                </label>
                            </div>
                            <x-input-error :messages="$errors->get('image')" class="mt-2" />
                            
                            <div id="image-preview" class="mt-4 hidden">
                                <img src="" alt="Preview" class="w-full h-48 object-cover rounded-2xl shadow-sm border border-white/10">
                            </div>
                        </div>
                    </div>

                    <div class="mb-8">
                        <x-input-label for="status" :value="__('Course Status')" class="text-xs font-black uppercase text-white/50 tracking-widest mb-2" />
                        <select id="status" name="status" class="block w-full border-2 border-white/10 bg-white text-black focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100 rounded-2xl p-4 transition-all appearance-none" required>
                            <option value="draft" class="text-black" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" class="text-black" {{ old('status') === 'published' ? 'selected' : '' }}>Published</option>
                        </select>
                        <x-input-error :messages="$errors->get('status')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-between pt-8 border-t border-gray-50 mt-10">
                        <a href="{{ route('admin.courses.index') }}" class="text-sm font-black uppercase tracking-widest text-white/50 hover:text-white/70 transition-colors">
                            Back to List
                        </a>
                        <x-primary-button class="bg-indigo-600 hover:bg-indigo-700 text-white font-black uppercase tracking-widest py-4 px-10 rounded-2xl shadow-xl shadow-indigo-100 transition-all active:scale-95">
                            {{ __('Create Course') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const reader = new FileReader();
            const fileChosen = document.getElementById('file-chosen');
            const preview = document.getElementById('image-preview');
            const previewImg = preview.querySelector('img');

            if (event.target.files.length > 0) {
                reader.onload = function() {
                    if (reader.readyState === 2) {
                        previewImg.src = reader.result;
                        preview.classList.remove('hidden');
                        fileChosen.textContent = event.target.files[0].name;
                    }
                }
                reader.readAsDataURL(event.target.files[0]);
            }
        }
    </script>
</x-app-layout>
