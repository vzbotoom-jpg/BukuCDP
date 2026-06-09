@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

<!-- ===================== HERO SECTION ===================== -->
<div class="relative w-full bg-gradient-to-r from-blue-700 to-blue-500 text-white py-20 overflow-hidden" 
     style="background-image: linear-gradient(rgba(29, 78, 137, 0.85), rgba(37, 99, 235, 0.85)), url(''); background-size: cover; background-position: center;">
    
    <!-- Background Pattern (Optional - Uncomment untuk pattern) -->
    <!-- <div class="absolute inset-0 opacity-10">
        <svg class="w-full h-full" viewBox="0 0 1200 600">
            <pattern id="dots" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                <circle cx="20" cy="20" r="2" fill="white"/>
            </pattern>
            <rect width="1200" height="600" fill="url(#dots)"/>
        </svg>
    </div> -->
    
    <div class="relative min-h-[500px] flex items-center bg-gray-100 overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/hero-bg.png') }}" class="w-full h-full object-cover" alt="Background">
        <div class="absolute inset-0 bg-blue-900/20"></div> </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 w-full py-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            
            <div class="text-left">
                <div class="inline-block bg-black/60 backdrop-blur-sm text-white px-4 py-1 rounded-md text-sm font-medium mb-4">
                    Ayo, bertualang!
                </div>
                <div class="bg-black/60 backdrop-blur-md p-8 rounded-2xl max-w-xl border border-white/10">
                    <h1 class="text-4xl md:text-6xl font-bold text-white leading-tight">
                        Temukan keseruan dan keajaiban dari setiap kisah di dalam buku digital.
                    </h1>
                </div>
            </div>
            
            <div class="bg-white/90 backdrop-blur-md rounded-2xl shadow-2xl p-8 border border-white">
                <h2 class="text-gray-800 text-2xl font-bold mb-8 uppercase tracking-tight">Pencarian BUDI</h2>
                
                <form action="{{ route('books.search') }}" method="GET" class="space-y-5">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="block text-xs font-black text-gray-900 uppercase">Jenjang</label>
                            <select name="level" class="w-full border-gray-300 rounded-lg py-2.5 text-sm focus:ring-blue-500">
                                <option>Semua Jenjang</option>
                                <option>PAUD</option>
                                <option>SD</option>
                                <option>SMP</option>
                                <option>SMA</option>
                            </select>
                        </div>
                        <div class="space-y-1">
                            <label class="block text-xs font-black text-gray-900 uppercase">Tema</label>
                            <select name="theme" class="w-full border-gray-300 rounded-lg py-2.5 text-sm focus:ring-blue-500">
                                <option>Semua Tema</option>
                                <option>Alam</option>
                                <option>Petualangan</option>
                            </select>
                        </div>
                        <div class="space-y-1">
                            <label class="block text-xs font-black text-gray-900 uppercase">Bahasa</label>
                            <select name="lang" class="w-full border-gray-300 rounded-lg py-2.5 text-sm focus:ring-blue-500">
                                <option>Semua Bahasa</option>
                                <option>Indonesia</option>
                                <option>Inggris</option>
                            </select>
                        </div>
                        <div class="space-y-1">
                            <label class="block text-xs font-black text-gray-900 uppercase">Format</label>
                            <select name="format" class="w-full border-gray-300 rounded-lg py-2.5 text-sm focus:ring-blue-500">
                                <option>Semua Format</option>
                                <option>PDF</option>
                                <option>Audio</option>
                            </select>
                        </div>
                    </div>

                    <div class="space-y-1">
                        <label class="block text-xs font-black text-gray-900 uppercase">Kata Kunci</label>
                        <div class="relative">
                            <input type="text" placeholder="Masukkan kata kunci yang akan dicari..." 
                                   class="w-full border-gray-300 rounded-lg py-3 px-4 text-sm focus:ring-blue-500 pr-10">
                            <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-blue-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 1a3 3 0 00-3 3v8a3 3 0 006 0V4a3 3 0 00-3-3z"></path>
                                    <path d="M19 10v1a7 7 0 01-14 0v-1m7 11v-3m-3 3h6"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="w-full lg:w-auto bg-black text-white px-10 py-3 rounded-lg font-bold text-sm hover:bg-gray-800 transition shadow-lg">
                        CARI BUDI
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>
</div>

<!-- ===================== SELAMAT DATANG ===================== -->
<div class="max-w-7xl mx-auto px-4 py-12">
    <div class="text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-2">Selamat Datang di Buku Digital!</h2>
        <p class="text-gray-500 mb-8">Bahan bacaan literasi yang menarik tersedia untukmu.</p>
    </div>
    
    <!-- Filter Tabs -->
    <div class="flex flex-wrap justify-center gap-3 mb-10">
        <a href="{{ route('home') }}" class="px-6 py-2 {{ !request('category') ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700' }} rounded-full text-sm font-semibold hover:bg-blue-700 transition">Lihat Semua</a>
        @foreach($categories as $category)
            <a href="{{ route('books.by-category', $category->slug) }}" class="px-6 py-2 {{ request('category') == $category->slug ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700' }} rounded-full text-sm font-semibold hover:bg-gray-300 transition">{{ $category->name }}</a>
        @endforeach
    </div>
    
    <!-- Books Grid 1 -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-6">
        <!-- Book Card 1 -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
            <div class="relative aspect-[2/3] bg-gradient-to-br from-blue-400 to-blue-600">
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-2">
                    <div class="flex justify-between text-white text-xs">
                        <span>👁 1239</span>
                        <span>⭐ 3.8</span>
                    </div>
                </div>
            </div>
            <div class="p-3">
                <h3 class="font-bold text-sm text-gray-800 mb-1">Gaga Gajah di Sekolah Baru</h3>
                <p class="text-xs text-gray-500">Penulis: Shinta Handini</p>
                <p class="text-xs text-gray-500">Ilustrator: Meols</p>
            </div>
        </div>
        
        <!-- Book Card 2 -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
            <div class="relative aspect-[2/3] bg-gradient-to-br from-green-400 to-green-600">
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-2">
                    <div class="flex justify-between text-white text-xs">
                        <span>👁 1239</span>
                        <span>⭐ 3.8</span>
                    </div>
                </div>
            </div>
            <div class="p-3">
                <h3 class="font-bold text-sm text-gray-800 mb-1">Selamat Tidur Kola</h3>
                <p class="text-xs text-gray-500">Penulis: Veronika W</p>
                <p class="text-xs text-gray-500">Ilustrator: -</p>
            </div>
        </div>
        
        <!-- Book Card 3 -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
            <div class="relative aspect-[2/3] bg-gradient-to-br from-purple-400 to-purple-600">
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-2">
                    <div class="flex justify-between text-white text-xs">
                        <span>👁 26</span>
                        <span>⭐ 5.0</span>
                    </div>
                </div>
            </div>
            <div class="p-3">
                <h3 class="font-bold text-sm text-gray-800 mb-1">Rahasia Teba</h3>
                <p class="text-xs text-gray-500">Penulis: Sarah Fauzia</p>
                <p class="text-xs text-gray-500">Ilustrator: Widya Sari</p>
            </div>
        </div>
        
        <!-- Book Card 4 -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
            <div class="relative aspect-[2/3] bg-gradient-to-br from-orange-400 to-orange-600">
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-2">
                    <div class="flex justify-between text-white text-xs">
                        <span>👁 2192</span>
                        <span>⭐ 2.8</span>
                    </div>
                </div>
            </div>
            <div class="p-3">
                <h3 class="font-bold text-sm text-gray-800 mb-1">Loli dari Tobati</h3>
                <p class="text-xs text-gray-500">Penulis: Dizkiy el Khudi</p>
                <p class="text-xs text-gray-500">Ilustrator: Rousyan</p>
            </div>
        </div>
        
        <!-- Book Card 5 -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
            <div class="relative aspect-[2/3] bg-gradient-to-br from-pink-400 to-pink-600">
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-2">
                    <div class="flex justify-between text-white text-xs">
                        <span>👁 707</span>
                        <span>⭐ 3.3</span>
                    </div>
                </div>
            </div>
            <div class="p-3">
                <h3 class="font-bold text-sm text-gray-800 mb-1">Mato si Pohan Matoa</h3>
                <p class="text-xs text-gray-500">Penulis: Watiek Ideo</p>
                <p class="text-xs text-gray-500">Ilustrator: -</p>
            </div>
        </div>
        
        <!-- Book Card 6 -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
            <div class="relative aspect-[2/3] bg-gradient-to-br from-teal-400 to-teal-600">
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-2">
                    <div class="flex justify-between text-white text-xs">
                        <span>👁 1</span>
                        <span>⭐ 0.0</span>
                    </div>
                </div>
            </div>
            <div class="p-3">
                <h3 class="font-bold text-sm text-gray-800 mb-1">Labi Percaya Diri</h3>
                <p class="text-xs text-gray-500">Penulis: Sarah Fauzia</p>
                <p class="text-xs text-gray-500">Ilustrator: Widya Sari</p>
            </div>
        </div>
    </div>
    
    <!-- Row 2 Books -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-6 mt-6">
        <!-- Book Card 7 -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
            <div class="relative aspect-[2/3] bg-gradient-to-br from-indigo-400 to-indigo-600">
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-2">
                    <div class="flex justify-between text-white text-xs">
                        <span>👁 1239</span>
                        <span>⭐ 3.8</span>
                    </div>
                </div>
            </div>
            <div class="p-3">
                <h3 class="font-bold text-sm text-gray-800 mb-1">Ke Mana Balon Itu Pergi</h3>
                <p class="text-xs text-gray-500">Penulis: Watiek Ideo</p>
                <p class="text-xs text-gray-500">Ilustrator: Sicaa Angreani</p>
            </div>
        </div>
        
        <!-- Book Card 8 -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
            <div class="relative aspect-[2/3] bg-gradient-to-br from-red-400 to-red-600">
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-2">
                    <div class="flex justify-between text-white text-xs">
                        <span>👁 808</span>
                        <span>⭐ 2.9</span>
                    </div>
                </div>
            </div>
            <div class="p-3">
                <h3 class="font-bold text-sm text-gray-800 mb-1">Cring Cring</h3>
                <p class="text-xs text-gray-500">Penulis: Dewi Cholidul</p>
                <p class="text-xs text-gray-500">Ilustrator: Felisha</p>
            </div>
        </div>
        
        <!-- Book Card 9 -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
            <div class="relative aspect-[2/3] bg-gradient-to-br from-yellow-400 to-yellow-600">
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-2">
                    <div class="flex justify-between text-white text-xs">
                        <span>👁 107</span>
                        <span>⭐ 1.7</span>
                    </div>
                </div>
            </div>
            <div class="p-3">
                <h3 class="font-bold text-sm text-gray-800 mb-1">Lomba Tebak Cepat</h3>
                <p class="text-xs text-gray-500">Penulis: Dian Sukma K</p>
                <p class="text-xs text-gray-500">Ilustrator: -</p>
            </div>
        </div>
        
        <!-- Book Card 10 -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
            <div class="relative aspect-[2/3] bg-gradient-to-br from-cyan-400 to-cyan-600">
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-2">
                    <div class="flex justify-between text-white text-xs">
                        <span>👁 0</span>
                        <span>⭐ 0.0</span>
                    </div>
                </div>
            </div>
            <div class="p-3">
                <h3 class="font-bold text-sm text-gray-800 mb-1">Tarik Dorong</h3>
                <p class="text-xs text-gray-500">Penulis: Puspa Im</p>
                <p class="text-xs text-gray-500">Ilustrator: Rizkyka C</p>
            </div>
        </div>
        
        <!-- Book Card 11 -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
            <div class="relative aspect-[2/3] bg-gradient-to-br from-lime-400 to-lime-600">
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-2">
                    <div class="flex justify-between text-white text-xs">
                        <span>👁 2</span>
                        <span>⭐ 0.0</span>
                    </div>
                </div>
            </div>
            <div class="p-3">
                <h3 class="font-bold text-sm text-gray-800 mb-1">Biru dan Nyjur</h3>
                <p class="text-xs text-gray-500">Penulis: Tria Ayu K</p>
                <p class="text-xs text-gray-500">Ilustrator: -</p>
            </div>
        </div>
        
        <!-- Book Card 12 -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
            <div class="relative aspect-[2/3] bg-gradient-to-br from-amber-400 to-amber-600">
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-2">
                    <div class="flex justify-between text-white text-xs">
                        <span>👁 0</span>
                        <span>⭐ 0.0</span>
                    </div>
                </div>
            </div>
            <div class="p-3">
                <h3 class="font-bold text-sm text-gray-800 mb-1">Bermain di Kampung Naga</h3>
                <p class="text-xs text-gray-500">Penulis: Tuli Adhayati</p>
                <p class="text-xs text-gray-500">Ilustrator: Maman S</p>
            </div>
        </div>
    </div>
</div>

<!-- ===================== COBA BACA BUKU INI ===================== -->
<div class="bg-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Coba baca buku ini,</h2>
                <p class="text-gray-500">Sepertinya cocok untukmu</p>
            </div>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            <!-- Recommended Book 1 -->
            <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition">
                <div class="aspect-[2/3] bg-gradient-to-br from-blue-400 to-blue-600"></div>
                <div class="p-3">
                    <h3 class="font-bold text-sm text-gray-800">Lomba Tebak Cepat</h3>
                    <div class="flex justify-between items-center mt-1">
                        <span class="text-xs text-gray-500">👁 99</span>
                        <span class="text-xs text-orange-500">⭐ 2.9</span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Penulis: Dian Sukma K</p>
                </div>
            </div>
            
            <!-- Recommended Book 2 -->
            <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition">
                <div class="aspect-[2/3] bg-gradient-to-br from-green-400 to-green-600"></div>
                <div class="p-3">
                    <h3 class="font-bold text-sm text-gray-800">Misi Kirana Pasukan Pramuka</h3>
                    <div class="flex justify-between items-center mt-1">
                        <span class="text-xs text-gray-500">👁 988</span>
                        <span class="text-xs text-orange-500">⭐ 1.9</span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Penulis: Dian Sukma K</p>
                </div>
            </div>
            
            <!-- Recommended Book 3 -->
            <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition">
                <div class="aspect-[2/3] bg-gradient-to-br from-purple-400 to-purple-600"></div>
                <div class="p-3">
                    <h3 class="font-bold text-sm text-gray-800">Merah</h3>
                    <div class="flex justify-between items-center mt-1">
                        <span class="text-xs text-gray-500">👁 98</span>
                        <span class="text-xs text-orange-500">⭐ 3.2</span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Penulis: Andrea Sharon</p>
                </div>
            </div>
            
            <!-- Recommended Book 4 -->
            <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition">
                <div class="aspect-[2/3] bg-gradient-to-br from-orange-400 to-orange-600"></div>
                <div class="p-3">
                    <h3 class="font-bold text-sm text-gray-800">Celengan Ruru</h3>
                    <div class="flex justify-between items-center mt-1">
                        <span class="text-xs text-gray-500">👁 967</span>
                        <span class="text-xs text-orange-500">⭐ 2.3</span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Penulis: Supriyatin</p>
                </div>
            </div>
            
            <!-- Recommended Book 5 -->
            <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition">
                <div class="aspect-[2/3] bg-gradient-to-br from-pink-400 to-pink-600"></div>
                <div class="p-3">
                    <h3 class="font-bold text-sm text-gray-800">Cerita Putri Gema</h3>
                    <div class="flex justify-between items-center mt-1">
                        <span class="text-xs text-gray-500">👁 9560</span>
                        <span class="text-xs text-orange-500">⭐ 2.6</span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Penulis: Herviana Artha</p>
                </div>
            </div>
            
            <!-- Recommended Book 6 -->
            <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition">
                <div class="aspect-[2/3] bg-gradient-to-br from-teal-400 to-teal-600"></div>
                <div class="p-3">
                    <h3 class="font-bold text-sm text-gray-800">Jujur Itu Keren</h3>
                    <div class="flex justify-between items-center mt-1">
                        <span class="text-xs text-gray-500">👁 90</span>
                        <span class="text-xs text-orange-500">⭐ 1.6</span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Penulis: Wiyyera W</p>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-8">
            <a href="#" class="inline-block border-2 border-blue-600 text-blue-600 px-6 py-2 rounded-lg font-semibold hover:bg-blue-600 hover:text-white transition">LIHAT BUKU LAINNYA</a>
        </div>
    </div>
</div>

<!-- ===================== AYO KIRIMKAN KARYAMU ===================== -->
<div class="bg-gradient-to-r from-blue-700 to-blue-500 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold mb-2">Ayo, kirimkan Karyamu</h2>
        <p class="text-lg mb-6">dan menjadi bagian dari komunitas penulis Budi!</p>
        <a href="#" class="inline-block bg-white text-blue-600 px-8 py-3 rounded-lg font-bold hover:bg-gray-100 transition">LIHAT SELENGKAPNYA</a>
    </div>
</div>

<!-- ===================== WAWASAN LITERASI ===================== -->
<div class="max-w-7xl mx-auto px-4 py-12">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Wawasan Literasi</h2>
        <a href="#" class="text-blue-600 font-semibold hover:underline">BACA ARTIKEL LAINNYA →</a>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="h-48 bg-gray-300"></div>
            <div class="p-4">
                <h3 class="font-bold text-gray-800 mb-2">Judul Artikel Literasi</h3>
                <p class="text-gray-500 text-sm">Lorem ipsum dolor sit amet consectetur adipisicing elit...</p>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="h-48 bg-gray-300"></div>
            <div class="p-4">
                <h3 class="font-bold text-gray-800 mb-2">Judul Artikel Literasi</h3>
                <p class="text-gray-500 text-sm">Lorem ipsum dolor sit amet consectetur adipisicing elit...</p>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="h-48 bg-gray-300"></div>
            <div class="p-4">
                <h3 class="font-bold text-gray-800 mb-2">Judul Artikel Literasi</h3>
                <p class="text-gray-500 text-sm">Lorem ipsum dolor sit amet consectetur adipisicing elit...</p>
            </div>
        </div>
    </div>
</div>

<!-- ===================== PENGUMUMAN BUDI ===================== -->
<div class="bg-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Pengumuman BUDI</h2>
            <a href="#" class="text-blue-600 font-semibold hover:underline">BACA PENGUMUMAN LAINNYA →</a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="h-40 bg-gray-300"></div>
                <div class="p-4">
                    <h3 class="font-bold text-gray-800 mb-2">Judul Pengumuman</h3>
                    <p class="text-gray-500 text-sm">Lorem ipsum dolor sit amet consectetur...</p>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="h-40 bg-gray-300"></div>
                <div class="p-4">
                    <h3 class="font-bold text-gray-800 mb-2">Judul Pengumuman</h3>
                    <p class="text-gray-500 text-sm">Lorem ipsum dolor sit amet consectetur...</p>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="h-40 bg-gray-300"></div>
                <div class="p-4">
                    <h3 class="font-bold text-gray-800 mb-2">Judul Pengumuman</h3>
                    <p class="text-gray-500 text-sm">Lorem ipsum dolor sit amet consectetur...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===================== FOOTER BRAND ===================== -->
<div class="border-t border-gray-200 py-8">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-3">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
            </svg>
        </div>
        <p class="font-semibold text-gray-800">Pusat Pembinaan Bahasa dan Sastra</p>
        <p class="text-sm text-gray-500">Kementerian Pendidikan Dasar dan Menengah</p>
    </div>
</div>

@endsection