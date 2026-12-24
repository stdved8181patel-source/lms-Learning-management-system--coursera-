<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-emerald-800 leading-tight">
            {{ __('Edit Course') }}: {{ $course->title }}
        </h2>
    </x-slot>

    <div class="py-12 bg-transparent min-h-screen font-sans">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 rounded-3xl shadow-xl border border-white/10 p-8 md:p-12 transition-all">
                <form action="{{ route('instructor.courses.update', $course->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                        <div>
                            <x-input-label for="title" :value="__('Course Title')" class="text-xs font-black uppercase text-white/50 tracking-widest mb-2" />
                            <x-text-input id="title" name="title" type="text" class="block w-full bg-white text-black border-2 border-white/10 focus:border-emerald-400 focus:ring-4 focus:ring-emerald-100 rounded-2xl p-4 transition-all" placeholder="e.g. Master Laravel from Scratch" :value="old('title', $course->title)" required />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="category_id" :value="__('Category')" class="text-xs font-black uppercase text-white/50 tracking-widest mb-2" />
                            <select id="category_id" name="category_id" class="block w-full bg-white border-2 border-white/10 text-black focus:border-emerald-400 focus:ring-4 focus:ring-emerald-100 rounded-2xl p-4 transition-all appearance-none" style="color: black; background-color: white;" required>
                                <option value="" class="text-black" style="color: black; background-color: white;">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" class="text-black" style="color: black; background-color: white;" {{ old('category_id', $course->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                        </div>
                    </div>

                    <div class="mb-8">
                        <x-input-label for="description" :value="__('Course Description')" class="text-xs font-black uppercase text-white/50 tracking-widest mb-2" />
                        <textarea id="description" name="description" rows="5" class="block w-full bg-white text-black border-2 border-white/10 focus:border-emerald-400 focus:ring-4 focus:ring-emerald-100 rounded-2xl p-4 transition-all" placeholder="What will students learn?">{{ old('description', $course->description) }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                        <div>
                            <x-input-label for="price" :value="__('Course Price (₹)')" class="text-xs font-black uppercase text-white/50 tracking-widest mb-2" />
                            <x-text-input id="price" name="price" type="number" step="0.01" class="block w-full bg-white text-black border-2 border-white/10 focus:border-emerald-400 focus:ring-4 focus:ring-emerald-100 rounded-2xl p-4 transition-all" placeholder="0.00" :value="old('price', $course->price)" required />
                            <x-input-error :messages="$errors->get('price')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="image" :value="__('Course Cover Image (Leave blank to keep current)')" class="text-xs font-black uppercase text-white/50 tracking-widest mb-2" />
                            <div class="relative">
                                <input id="image" name="image" type="file" class="hidden" accept="image/*" onchange="previewImage(event)">
                                <label for="image" class="flex items-center justify-center border-2 border-dashed border-white/10 hover:border-emerald-400 hover:bg-emerald-50 rounded-2xl p-4 cursor-pointer transition-all group h-14">
                                    <span class="text-white/60 font-bold group-hover:text-emerald-600 truncate" id="file-chosen">Choose cover image...</span>
                                </label>
                            </div>
                            <x-input-error :messages="$errors->get('image')" class="mt-2" />
                            
                            <!-- Display Current Image or New Preview -->
                            <div id="image-preview" class="mt-4 {{ $course->image ? '' : 'hidden' }}">
                                <img src="{{ $course->image ? asset('storage/' . $course->image) : '' }}" alt="Course Image" class="w-full h-48 object-cover rounded-2xl shadow-sm border border-white/10">
                            </div>
                        </div>
                    </div>

                    <div class="mb-8">
                        <x-input-label for="status" :value="__('Course Status')" class="text-xs font-black uppercase text-white/50 tracking-widest mb-2" />
                        <select id="status" name="status" class="block w-full bg-white border-2 border-white/10 text-black focus:border-emerald-400 focus:ring-4 focus:ring-emerald-100 rounded-2xl p-4 transition-all appearance-none" required>
                            <option value="draft" class="text-black" {{ old('status', $course->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" class="text-black" {{ old('status', $course->status) === 'published' ? 'selected' : '' }}>Published</option>
                        </select>
                        <x-input-error :messages="$errors->get('status')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-between pt-8 border-t border-gray-50 mt-10">
                        <a href="{{ route('instructor.courses.index') }}" class="text-sm font-black uppercase tracking-widest text-white/50 hover:text-white/70 transition-colors">
                            Back to List
                        </a>
                        <x-primary-button class="bg-emerald-600 hover:bg-emerald-700 text-white font-black uppercase tracking-widest py-4 px-10 rounded-2xl shadow-xl shadow-emerald-100 transition-all active:scale-95">
                            {{ __('Update Course') }}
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
