@extends('layouts.app')

@section('title', 'Pustakaku')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">📚 Pustakaku</h1>
    
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif
    
    @if($downloadedBooks->count() > 0)
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-6">
            @foreach($downloadedBooks as $book)
            <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition">
                <a href="{{ route('book.show', $book->slug) }}">
                    <div class="aspect-[2/3] bg-gradient-to-br from-blue-400 to-blue-600 relative">
                        @if($book->cover_image)
                            <img src="{{ Storage::url($book->cover_image) }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <svg class="w-12 h-12 text-white opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                            </div>
                        @endif
                    </div>
                </a>
                <div class="p-3">
                    <h3 class="font-bold text-sm text-gray-800 line-clamp-2">{{ $book->title }}</h3>
                    <p class="text-xs text-gray-500 mt-1">{{ $book->author }}</p>
                    <div class="flex justify-between items-center mt-2">
                        <a href="{{ route('book.read', $book->slug) }}" class="text-xs text-blue-600 hover:text-blue-800">Baca →</a>
                        <form action="{{ route('user.book.remove', $book) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-red-600 hover:text-red-800" onclick="return confirm('Hapus buku dari pustaka?')">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="mt-8">
            {{ $downloadedBooks->links() }}
        </div>
    @else
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
            </svg>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Pustaka Masih Kosong</h3>
            <p class="text-gray-500 mb-4">Anda belum memiliki buku di pustaka. Yuk, download buku favorit Anda!</p>
            <a href="{{ route('home') }}" class="inline-block px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Jelajahi Buku
            </a>
        </div>
    @endif
</div>
@endsection