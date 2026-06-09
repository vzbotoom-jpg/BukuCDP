@extends('layouts.admin')

@section('title', 'Edit Buku - ' . $book->title)

@section('header', 'Edit Buku: ' . $book->title)

@section('content')
<div class="max-w-4xl mx-auto">
    <form action="{{ route('admin.books.update', $book) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- INFORMASI DASAR -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">ℹ️ Informasi Dasar Buku</h3>
            
            <div class="space-y-4">
                <!-- Judul -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul Buku *</label>
                    <input type="text" name="title" value="{{ old('title', $book->title) }}" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Masukkan judul buku" required>
                    @error('title') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <!-- Penulis -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Penulis *</label>
                    <input type="text" name="author" value="{{ old('author', $book->author) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Nama penulis/pengarang" required>
                    @error('author') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <!-- Ilustrator -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ilustrator</label>
                    <input type="text" name="illustrator" value="{{ old('illustrator', $book->illustrator) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Nama ilustrator (opsional)">
                </div>

                <!-- Kategori -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori *</label>
                    <select name="category_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <!-- Sinopsis -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sinopsis</label>
                    <textarea name="synopsis" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                              placeholder="Deskripsi singkat tentang buku">{{ old('synopsis', $book->synopsis) }}</textarea>
                </div>
            </div>
        </div>

        <!-- COVER BUKU -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">🖼️ Cover Buku</h3>
            
            <div class="space-y-4">
                @if($book->cover_image)
                    <div class="flex items-center gap-4">
                        <img src="{{ Storage::url($book->cover_image) }}" alt="Cover" class="w-32 h-48 object-cover rounded-lg shadow">
                        <button type="button" class="px-3 py-1 text-sm bg-red-600 text-white rounded hover:bg-red-700"
                                onclick="document.getElementById('coverPreview').style.display = 'none'; document.querySelector('input[name=cover_image]').value = '';">
                            Hapus Cover
                        </button>
                    </div>
                @endif

                <div id="coverPreview" style="display: none;" class="mb-4">
                    <img id="coverImg" src="" alt="Preview" class="w-32 h-48 object-cover rounded-lg shadow">
                </div>

                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center cursor-pointer hover:bg-gray-50 transition"
                     @click="$refs.coverInput.click()" @drop.prevent="$refs.coverInput.files = $event.dataTransfer.files"
                     @dragover.prevent @dragleave.prevent>
                    <svg class="mx-auto h-12 w-12 text-gray-400 mb-2" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-8l-3.172-3.172a4 4 0 00-5.656 0L28 20M9 20l3.172-3.172a4 4 0 015.656 0L28 20"></path>
                    </svg>
                    <p class="text-gray-600">Klik atau drag cover buku baru di sini</p>
                    <p class="text-xs text-gray-500 mt-1">PNG, JPG, maksimal 2MB</p>
                </div>
                <input type="file" name="cover_image" accept="image/*" class="hidden" ref="coverInput"
                       @change="previewCover($event)">
                @error('cover_image') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- HALAMAN SPESIAL -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">📖 Halaman Spesial</h3>
            
            <div class="space-y-4">
                <!-- Halaman Judul -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Halaman Judul</label>
                    <textarea name="title_page" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                              placeholder="Konten halaman judul">{{ old('title_page', $book->title_page) }}</textarea>
                </div>

                <!-- Sambutan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sambutan</label>
                    <textarea name="welcome_message" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                              placeholder="Tuliskan sambutan untuk pembaca">{{ old('welcome_message', $book->welcome_message) }}</textarea>
                </div>

                <!-- Kata Pengantar -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kata Pengantar</label>
                    <textarea name="foreword" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                              placeholder="Tuliskan kata pengantar">{{ old('foreword', $book->foreword) }}</textarea>
                </div>

                <!-- Preface / Pendahuluan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Preface/Pendahuluan</label>
                    <textarea name="preface" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                              placeholder="Tuliskan preface/pendahuluan">{{ old('preface', $book->preface) }}</textarea>
                </div>

                <!-- Pengakuan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pengakuan/Apresiasi</label>
                    <textarea name="acknowledgments" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                              placeholder="Tuliskan apresiasi dan pengakuan">{{ old('acknowledgments', $book->acknowledgments) }}</textarea>
                </div>

                <!-- Daftar Isi -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Daftar Isi</label>
                    <textarea name="index" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                              placeholder="Daftar isi akan di-generate otomatis dari chapter">{{ old('index', $book->index) }}</textarea>
                </div>
            </div>
        </div>

        <!-- BACK MATTER -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">📚 Back Matter (Bagian Belakang)</h3>
            
            <div class="space-y-4">
                <!-- Daftar Pustaka -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Daftar Pustaka</label>
                    <textarea name="bibliography" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent font-mono text-sm"
                              placeholder="Daftarkan referensi dan sumber yang digunakan, satu per baris">{{ old('bibliography', $book->bibliography) }}</textarea>
                </div>

                <!-- Glosarium -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Glosarium</label>
                    <textarea name="glossary" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                              placeholder="Daftar istilah dan penjelasan">{{ old('glossary', $book->glossary) }}</textarea>
                </div>

                <!-- Tentang Penulis -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tentang Penulis</label>
                    <textarea name="about_author" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                              placeholder="Informasi biografi penulis">{{ old('about_author', $book->about_author) }}</textarea>
                </div>
            </div>
        </div>

        <!-- STATUS PUBLIKASI -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">📢 Status Publikasi</h3>
            
            <div class="space-y-3">
                <label class="flex items-center">
                    <input type="radio" name="status" value="draft" {{ old('status', $book->status) == 'draft' ? 'checked' : '' }} class="mr-3">
                    <span class="text-sm font-medium">🔒 Draft (Belum dipublikasikan)</span>
                </label>
                <label class="flex items-center">
                    <input type="radio" name="status" value="published" {{ old('status', $book->status) == 'published' ? 'checked' : '' }} class="mr-3">
                    <span class="text-sm font-medium">✅ Publish (Tampil di beranda)</span>
                </label>
            </div>
            @error('status') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
        </div>

        <!-- ACTION BUTTONS -->
        <div class="flex gap-3">
            <a href="{{ route('admin.books.chapters', $book) }}" class="flex-1 px-4 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700 text-center transition">
                📖 Kelola Chapter
            </a>
            <a href="{{ route('admin.books.index') }}" class="flex-1 px-4 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 text-center transition">
                ← Batal
            </a>
            <button type="submit" class="flex-1 px-4 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                💾 Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('alpine:init', () => {
    window.previewCover = function(event) {
        const file = event.target.files[0];
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('coverImg').src = e.target.result;
                document.getElementById('coverPreview').style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    };
});
</script>

@endsection
 