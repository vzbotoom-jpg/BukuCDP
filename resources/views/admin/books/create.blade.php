@extends('layouts.admin')

@section('title', 'Tambah Buku Baru')

@section('header', 'Tambah Buku Baru')

@section('content')
<div class="w-full" x-data="{ 
    currentStep: 1,
    formData: {
        title: '',
        author: '',
        category_id: '',
        status: 'draft'
    }
}">
    <!-- STEP INDICATOR -->
    <div class="mb-8">
        <div class="flex justify-between items-center mb-8">
            <!-- Step 1 -->
            <div class="flex flex-col items-center flex-1">
                <div class="w-12 h-12 rounded-full flex items-center justify-center text-white font-bold mb-3 transition-all"
                     :class="currentStep >= 1 ? 'bg-blue-600 shadow-lg' : 'bg-gray-300'">
                    <span x-show="currentStep > 1">✓</span>
                    <span x-show="currentStep <= 1">1</span>
                </div>
                <p class="text-sm font-semibold text-gray-700 text-center">Informasi Dasar</p>
            </div>
            
            <div class="flex-1 h-1 mx-2 mb-8 transition-all" :class="currentStep > 1 ? 'bg-blue-600' : 'bg-gray-300'"></div>
            
            <!-- Step 2 -->
            <div class="flex flex-col items-center flex-1">
                <div class="w-12 h-12 rounded-full flex items-center justify-center text-white font-bold mb-3 transition-all"
                     :class="currentStep >= 2 ? 'bg-blue-600 shadow-lg' : 'bg-gray-300'">
                    <span x-show="currentStep > 2">✓</span>
                    <span x-show="currentStep <= 2">2</span>
                </div>
                <p class="text-sm font-semibold text-gray-700 text-center">Halaman Judul</p>
            </div>
            
            <div class="flex-1 h-1 mx-2 mb-8 transition-all" :class="currentStep > 2 ? 'bg-blue-600' : 'bg-gray-300'"></div>
            
            <!-- Step 3 -->
            <div class="flex flex-col items-center flex-1">
                <div class="w-12 h-12 rounded-full flex items-center justify-center text-white font-bold mb-3 transition-all"
                     :class="currentStep >= 3 ? 'bg-blue-600 shadow-lg' : 'bg-gray-300'">
                    <span x-show="currentStep > 3">✓</span>
                    <span x-show="currentStep <= 3">3</span>
                </div>
                <p class="text-sm font-semibold text-gray-700 text-center">Daftar Pustaka</p>
            </div>
            
            <div class="flex-1 h-1 mx-2 mb-8 transition-all" :class="currentStep > 3 ? 'bg-blue-600' : 'bg-gray-300'"></div>
            
            <!-- Step 4 -->
            <div class="flex flex-col items-center flex-1">
                <div class="w-12 h-12 rounded-full flex items-center justify-center text-white font-bold mb-3 transition-all"
                     :class="currentStep >= 4 ? 'bg-green-600 shadow-lg' : 'bg-gray-300'">
                    <span x-show="currentStep >= 4">✓</span>
                    <span x-show="currentStep < 4">4</span>
                </div>
                <p class="text-sm font-semibold text-gray-700 text-center">Konfirmasi</p>
            </div>
        </div>
    </div>

    <!-- FORM WIZARD -->
    <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data" 
          @submit="if(currentStep === 4) return true; else { event.preventDefault(); return false; }">
        @csrf

        <!-- STEP 1: INFORMASI DASAR -->
        <div x-show="currentStep == 1" x-transition class="bg-white rounded-lg shadow p-8">
            <h3 class="text-xl font-bold mb-6 text-gray-800">📖 Informasi Dasar Buku</h3>
            
            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Judul Buku *</label>
                    <input type="text" name="title" value="{{ old('title') }}" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Masukkan judul buku" required
                           x-model="formData.title">
                    @error('title') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Penulis *</label>
                    <input type="text" name="author" value="{{ old('author') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Nama penulis/pengarang" required
                           x-model="formData.author">
                    @error('author') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Ilustrator</label>
                    <input type="text" name="illustrator" value="{{ old('illustrator') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Nama ilustrator (opsional)">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Kategori *</label>
                    <select name="category_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required
                            x-model="formData.category_id">
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Cover Buku *</label>
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center cursor-pointer hover:border-blue-400 transition"
                         onclick="document.getElementById('cover_input').click()">
                        <div id="cover_preview_container" class="hidden mb-3">
                            <img id="cover_preview" src="" alt="Preview" class="mx-auto h-32 rounded-lg shadow">
                        </div>
                        <svg id="cover_icon" class="mx-auto h-12 w-12 text-gray-400 mb-2" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-8l-3.172-3.172a4 4 0 00-5.656 0L28 20M9 20l3.172-3.172a4 4 0 015.656 0L28 20"></path>
                        </svg>
                        <p class="text-gray-600">Klik untuk upload cover buku</p>
                        <p class="text-xs text-gray-400 mt-1">PNG, JPG, maksimal 2MB</p>
                    </div>
                    <input type="file" name="cover_image" id="cover_input" accept="image/*" class="hidden" 
                           onchange="previewCover(this)">
                    @error('cover_image') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Sinopsis</label>
                    <textarea name="synopsis" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Deskripsi singkat tentang buku">{{ old('synopsis') }}</textarea>
                </div>
            </div>
        </div>

        <!-- STEP 2: HALAMAN JUDUL -->
        <div x-show="currentStep == 2" x-transition class="bg-white rounded-lg shadow p-8">
            <h3 class="text-xl font-bold mb-6 text-gray-800">📰 Halaman Judul & Pembukaan</h3>
            
            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Halaman Judul</label>
                    <textarea name="title_page" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Konten halaman judul buku">{{ old('title_page') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Sambutan</label>
                    <textarea name="welcome_message" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Tuliskan sambutan untuk pembaca">{{ old('welcome_message') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Kata Pengantar</label>
                    <textarea name="foreword" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Tuliskan kata pengantar">{{ old('foreword') }}</textarea>
                </div>
            </div>
        </div>

        <!-- STEP 3: DAFTAR PUSTAKA -->
        <div x-show="currentStep == 3" x-transition class="bg-white rounded-lg shadow p-8">
            <h3 class="text-xl font-bold mb-6 text-gray-800">📚 Daftar Pustaka & Metadata</h3>
            
            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Daftar Pustaka</label>
                    <textarea name="bibliography" rows="6" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 font-mono text-sm"
                              placeholder="Daftarkan referensi dan sumber yang digunakan, satu per baris">{{ old('bibliography') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tentang Penulis</label>
                    <textarea name="about_author" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Informasi dan biografi singkat tentang penulis">{{ old('about_author') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Status Publikasi *</label>
                    <div class="space-y-3">
                        <label class="flex items-center p-3 border border-gray-300 rounded-lg cursor-pointer hover:border-blue-500">
                            <input type="radio" name="status" value="draft" {{ old('status', 'draft') == 'draft' ? 'checked' : '' }} class="mr-3" x-model="formData.status">
                            <div>
                                <p class="font-medium text-gray-800">Draft (Belum Publish)</p>
                                <p class="text-xs text-gray-500">Buku tidak akan muncul di halaman utama</p>
                            </div>
                        </label>
                        <label class="flex items-center p-3 border border-gray-300 rounded-lg cursor-pointer hover:border-green-500">
                            <input type="radio" name="status" value="published" {{ old('status') == 'published' ? 'checked' : '' }} class="mr-3" x-model="formData.status">
                            <div>
                                <p class="font-medium text-gray-800">Publish (Tampil di Beranda)</p>
                                <p class="text-xs text-gray-500">Buku akan langsung terlihat di halaman utama</p>
                            </div>
                        </label>
                    </div>
                    @error('status') <span class="text-red-500 text-xs mt-2 block">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <!-- STEP 4: KONFIRMASI -->
        <div x-show="currentStep == 4" x-transition class="bg-white rounded-lg shadow p-8">
            <h3 class="text-xl font-bold mb-6 text-gray-800">✅ Konfirmasi Data Buku</h3>
            
            <div class="bg-green-50 border border-green-200 rounded-lg p-5 mb-6">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-green-600 mt-0.5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <p class="text-green-800">Semua informasi buku telah diisi. Klik "Simpan" untuk menyimpan buku.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-xs text-gray-500 uppercase">Judul Buku</p>
                    <p class="font-bold text-gray-800" x-text="formData.title || '-'"></p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-xs text-gray-500 uppercase">Penulis</p>
                    <p class="font-bold text-gray-800" x-text="formData.author || '-'"></p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-xs text-gray-500 uppercase">Kategori</p>
                    <p class="font-bold text-gray-800" x-text="$el.querySelector('select[name=category_id] option:checked')?.text || '-'"></p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-xs text-gray-500 uppercase">Status</p>
                    <p class="font-bold" :class="formData.status === 'published' ? 'text-green-700' : 'text-yellow-700'"
                       x-text="formData.status === 'published' ? 'Publish' : 'Draft'"></p>
                </div>
            </div>
        </div>

        <!-- NAVIGATION BUTTONS -->
        <div class="flex justify-between mt-6 gap-3">
            <button type="button" x-show="currentStep > 1" @click="currentStep--; window.scrollTo({top:0, behavior:'smooth'})" 
                    class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 font-semibold hover:bg-gray-50 transition">
                ← Kembali
            </button>
            
            <div class="flex gap-3 ml-auto">
                <a href="{{ route('admin.books.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 font-semibold hover:bg-gray-50 transition">
                    ✕ Batal
                </a>
                
                <button type="button" x-show="currentStep < 4" @click="currentStep++" 
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">
                    Lanjut →
                </button>
                
                <button type="submit" x-show="currentStep == 4" 
                        class="px-6 py-2 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition">
                    💾 Simpan Buku
                </button>
            </div>
        </div>
    </form>
</div>

<script>
function previewCover(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const previewImg = document.getElementById('cover_preview');
            const previewContainer = document.getElementById('cover_preview_container');
            const icon = document.getElementById('cover_icon');
            
            previewImg.src = e.target.result;
            previewContainer.classList.remove('hidden');
            if (icon) icon.style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<style>
[x-cloak] { display: none; }
</style>
@endsection