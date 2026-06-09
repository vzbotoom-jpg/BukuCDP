@extends('layouts.app')

@section('title', 'Semua Buku')

@section('content')
<div class="bg-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-10">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Semua Buku Digital</h1>
            <p class="text-gray-600">Temukan ribuan buku menarik untuk dibaca</p>
        </div>
        
        <!-- Filter & Search -->
        <div class="bg-white rounded-lg shadow p-4 mb-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select class="form-control" onchange="window.location.href=this.value">
                        <option value="{{ route('books.index') }}">Semua Kategori</option>
                        @foreach($categories as $category)
                        <option value="{{ route('books.index', ['theme' => $category->id]) }}" 
                            {{ request('theme') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipe</label>
                    <select class="form-control" onchange="window.location.href=this.value">
                        <option value="{{ route('books.index') }}">Semua Tipe</option>
                        <option value="{{ route('books.index', ['tipe' => 'audio']) }}" 
                            {{ request('tipe') == 'audio' ? 'selected' : '' }}>Buku Audio</option>
                        <option value="{{ route('books.index', ['tipe' => 'video']) }}" 
                            {{ request('tipe') == 'video' ? 'selected' : '' }}>Buku Video</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Urutkan</label>
                    <select class="form-control" onchange="window.location.href=this.value">
                        <option value="{{ route('books.index', array_merge(request()->all(), ['sort' => 'latest'])) }}">Terbaru</option>
                        <option value="{{ route('books.index', array_merge(request()->all(), ['sort' => 'popular'])) }}">Terpopuler</option>
                        <option value="{{ route('books.index', array_merge(request()->all(), ['sort' => 'title'])) }}">Judul A-Z</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Cari</label>
                    <form action="{{ route('books.search') }}" method="GET">
                        <input type="text" name="q" placeholder="Cari judul atau penulis..." 
                               class="form-control" value="{{ request('q') }}">
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Books Grid -->
        @if($books->count() > 0)
        <div class="books-grid">
            @foreach($books as $book)
            <a href="{{ route('book.show', $book->slug) }}" class="book-card-link">
                <div class="book-card">
                    <div class="book-cover">
                        @if($book->cover_image)
                            <img src="{{ Storage::url($book->cover_image) }}" alt="{{ $book->title }}" class="book-cover-img">
                        @else
                            <div class="book-cover-placeholder">
                                <svg class="placeholder-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                            </div>
                        @endif
                        <div class="book-cover-overlay">
                            <span class="book-views">👁 {{ number_format($book->total_views) }}</span>
                            <span class="book-rating">⭐ {{ number_format($book->rating ?? 0, 1) }}</span>
                        </div>
                    </div>
                    <div class="book-info">
                        <h3 class="book-title">{{ Str::limit($book->title, 40) }}</h3>
                        <p class="book-author"><span class="label-bold">Penulis:</span> {{ Str::limit($book->author, 20) }}</p>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="mt-8">
            {{ $books->links() }}
        </div>
        @else
        <div class="text-center py-12">
            <svg class="w-24 h-24 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada buku</h3>
            <p class="text-gray-500">Belum ada buku yang tersedia saat ini.</p>
        </div>
        @endif
    </div>
</div>
@endsection