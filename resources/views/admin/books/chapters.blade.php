@extends('layouts.admin')

@section('title', 'Kelola Chapter - ' . $book->title)

@section('header', 'Kelola Chapter: ' . $book->title)

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- BOOK INFO HEADER -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <div class="flex items-center gap-4">
            @if($book->cover_image)
                <img src="{{ Storage::url($book->cover_image) }}" class="w-20 h-32 object-cover rounded-lg">
            @else
                <div class="w-20 h-32 bg-gray-200 rounded-lg flex items-center justify-center">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
            @endif
            
            <div class="flex-1">
                <h2 class="text-2xl font-bold text-gray-800">{{ $book->title }}</h2>
                <p class="text-gray-600">Penulis: <span class="font-semibold">{{ $book->author }}</span></p>
                <p class="text-gray-600">Kategori: <span class="font-semibold">{{ $book->category->name }}</span></p>
                <div class="mt-2 flex gap-4">
                    <span class="text-sm px-3 py-1 rounded-full {{ $book->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                        Status: {{ $book->status }}
                    </span>
                    <span class="text-sm px-3 py-1 bg-blue-100 text-blue-800 rounded-full">
                        {{ $chapters->count() }} Chapter
                    </span>
                </div>
            </div>
            
            <div class="space-y-2">
                <a href="{{ route('admin.books.edit', $book) }}" class="block px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-center">
                    Edit Info Buku
                </a>
                <a href="{{ route('admin.books.index') }}" class="block px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 text-center">
                    Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- TAMBAH CHAPTER FORM -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h3 class="text-lg font-semibold mb-4">➕ Tambah Chapter Baru</h3>
        
        <form action="{{ route('admin.books.add-chapter', $book) }}" method="POST" class="space-y-4">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul Chapter *</label>
                    <input type="text" name="title" value="{{ old('title') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Contoh: Bab 1 - Pengenalan" required>
                    @error('title') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Urutan Chapter</label>
                    <input type="number" value="{{ $chapters->count() + 1 }}" disabled
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100"
                           placeholder="Auto-increment">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Konten/Deskripsi</label>
                <textarea name="content" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                          placeholder="Tuliskan konten atau deskripsi chapter">{{ old('content') }}</textarea>
            </div>

            <div class="flex items-center gap-4">
                <label class="flex items-center">
                    <input type="checkbox" name="is_free" value="1" {{ old('is_free') ? 'checked' : '' }} class="rounded mr-2">
                    <span class="text-sm text-gray-700">Preview Gratis (Bab ini dapat dibaca tanpa login)</span>
                </label>
            </div>

            <button type="submit" class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                ✅ Tambah Chapter
            </button>
        </form>
    </div>

    <!-- DAFTAR CHAPTER -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <h3 class="text-lg font-semibold text-gray-800">📖 Daftar Chapter ({{ $chapters->count() }})</h3>
        </div>

        @if($chapters->count() > 0)
            <div class="divide-y">
                @foreach($chapters as $index => $chapter)
                    <div class="p-6 hover:bg-gray-50 transition" x-data="{ expanded: false }">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-3">
                                    <span class="text-lg font-bold text-blue-600 w-8">{{ $chapter->chapter_number }}</span>
                                    <div>
                                        <h4 class="font-semibold text-gray-800">{{ $chapter->title }}</h4>
                                        <p class="text-sm text-gray-600 mt-1">{{ Str::limit($chapter->content, 100) }}</p>
                                    </div>
                                </div>
                                
                                <div class="mt-2 flex gap-3 text-sm">
                                    <span class="text-gray-500">
                                        📷 {{ $chapter->media->count() }} Media
                                    </span>
                                    @if($chapter->is_free)
                                        <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs">
                                            🔓 Preview Gratis
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="flex gap-2">
                                <button @click="expanded = !expanded" class="px-3 py-2 text-sm bg-gray-200 hover:bg-gray-300 rounded transition">
                                    Media
                                </button>
                                <a href="{{ route('admin.books.edit-chapter', [$book, $chapter]) }}" class="px-3 py-2 text-sm bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                                    Edit
                                </a>
                                <form action="{{ route('admin.books.delete-chapter', [$book, $chapter]) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-2 text-sm bg-red-600 text-white rounded hover:bg-red-700 transition" onclick="return confirm('Yakin hapus chapter ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- MEDIA SECTION (EXPANDABLE) -->
                        <div x-show="expanded" class="mt-4 pt-4 border-t border-gray-200">
                            <h5 class="font-semibold text-gray-800 mb-3">Kelola Media dalam Chapter</h5>
                            
                            <!-- UPLOAD MEDIA FORM -->
                            <div class="bg-blue-50 rounded-lg p-4 mb-4">
                                <h6 class="font-medium text-gray-800 mb-3">➕ Tambah Media</h6>
                                <form action="{{ route('admin.chapters.add-media', $chapter) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                                    @csrf

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Media *</label>
                                            <select name="type" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm" required 
                                                    @change="$el.value === 'embed' ? $refs.fileInput.style.display = 'none' : $refs.fileInput.style.display = 'block'">
                                                <option value="">Pilih Tipe</option>
                                                <option value="image">📷 Gambar</option>
                                                <option value="video">🎥 Video (Upload)</option>
                                                <option value="embed">🌐 Embed (YouTube, dll)</option>
                                            </select>
                                        </div>

                                        <div ref="fileInput" class="hidden">
                                            <label class="block text-sm font-medium text-gray-700 mb-1">File *</label>
                                            <input type="file" name="file" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                        </div>

                                        <div id="embedInput" class="hidden">
                                            <label class="block text-sm font-medium text-gray-700 mb-1">URL Embed</label>
                                            <input type="url" name="embed_url" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"
                                                   placeholder="https://youtube.com/watch?v=...">
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan/Caption</label>
                                        <input type="text" name="caption" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"
                                               placeholder="Tuliskan keterangan media (opsional)">
                                    </div>

                                    <button type="submit" class="w-full px-3 py-2 text-sm bg-green-600 text-white rounded hover:bg-green-700 transition">
                                        Simpan Media
                                    </button>
                                </form>
                            </div>

                            <!-- DAFTAR MEDIA -->
                            @if($chapter->media->count() > 0)
                                <div class="space-y-2">
                                    <h6 class="font-medium text-gray-800">Media dalam Chapter:</h6>
                                    @foreach($chapter->media as $media)
                                        <div class="flex items-center justify-between p-3 bg-gray-100 rounded-lg">
                                            <div class="flex-1">
                                                <span class="text-sm font-medium">
                                                    @if($media->type === 'image')
                                                        📷
                                                    @elseif($media->type === 'video')
                                                        🎥
                                                    @else
                                                        🌐
                                                    @endif
                                                    {{ ucfirst($media->type) }}
                                                </span>
                                                @if($media->caption)
                                                    <p class="text-xs text-gray-600">{{ $media->caption }}</p>
                                                @endif
                                            </div>
                                            <form action="{{ route('admin.media.delete', $media) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2 py-1 text-xs bg-red-600 text-white rounded hover:bg-red-700"
                                                        onclick="return confirm('Hapus media ini?')">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-sm text-gray-500 italic">Belum ada media dalam chapter ini</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="px-6 py-12 text-center">
                <svg class="mx-auto w-12 h-12 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
                <p class="text-gray-500">Belum ada chapter. Tambahkan chapter pertama di atas!</p>
            </div>
        @endif
    </div>

    <!-- NEXT STEP -->
    <div class="mt-6 flex gap-3">
        <a href="{{ route('admin.books.index') }}" class="flex-1 px-4 py-3 border border-gray-300 rounded-lg text-center hover:bg-gray-50 transition">
            ← Kembali ke Daftar Buku
        </a>
        @if($chapters->count() > 0 && $book->status === 'draft')
            <form action="{{ route('admin.books.update', $book) }}" method="POST" class="flex-1">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" value="published">
                <button type="submit" class="w-full px-4 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                    ✅ Publikasikan Buku
                </button>
            </form>
        @endif
    </div>
</div>

<script>
    // Handle embed URL visibility
    document.querySelector('select[name="type"]')?.addEventListener('change', function() {
        const embedInput = document.getElementById('embedInput');
        const fileInput = document.querySelector('[ref="fileInput"]');
        
        if (this.value === 'embed') {
            embedInput.classList.remove('hidden');
            fileInput.classList.add('hidden');
        } else {
            embedInput.classList.add('hidden');
            fileInput.classList.remove('hidden');
        }
    });
</script>

@endsection
