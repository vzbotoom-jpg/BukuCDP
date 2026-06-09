<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>404 - Halaman Tidak Ditemukan | Buku Digital</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Nunito', sans-serif;
        }
        body {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>
    <div class="text-center px-4 py-8">
        <!-- Ilustrasi Buku Bergaya -->
        <div class="mb-8 relative">
            <div class="w-64 h-64 mx-auto relative">
                <!-- Buku 3D Style -->
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="relative">
                        <!-- Cover Buku -->
                        <div class="w-48 h-56 bg-blue-600 rounded-lg shadow-2xl relative transform rotate-6 transition-transform hover:rotate-12 duration-300">
                            <div class="absolute inset-0 bg-gradient-to-br from-blue-500 to-blue-700 rounded-lg"></div>
                            <div class="absolute top-4 left-4 right-4">
                                <div class="w-8 h-8 bg-yellow-400 rounded-full mb-2"></div>
                                <div class="w-16 h-1 bg-white opacity-50 mb-2"></div>
                                <div class="w-24 h-1 bg-white opacity-30 mb-1"></div>
                                <div class="w-20 h-1 bg-white opacity-20"></div>
                            </div>
                            <div class="absolute bottom-4 left-4 right-4">
                                <div class="w-32 h-1 bg-white opacity-30 mx-auto"></div>
                            </div>
                            <!-- Halaman Buku Terbuka -->
                            <div class="absolute -top-2 -right-2 w-10 h-10 bg-amber-100 rounded-full flex items-center justify-center shadow-md">
                                <span class="text-blue-600 font-bold text-xs">404</span>
                            </div>
                        </div>
                        <!-- Halaman buku bertebaran -->
                        <div class="absolute -top-8 -right-8 w-12 h-16 bg-gray-200 rounded shadow-md transform rotate-12 opacity-70">
                            <div class="p-1 text-[8px] text-gray-400">📖</div>
                        </div>
                        <div class="absolute -bottom-4 -left-6 w-10 h-14 bg-gray-300 rounded shadow-md transform -rotate-12 opacity-60">
                            <div class="p-1 text-[7px] text-gray-500">📚</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Error Code dengan Style Buku -->
        <div class="relative inline-block mb-4">
            <h1 class="text-8xl md:text-9xl font-extrabold text-blue-600 tracking-tighter">404</h1>
            <div class="absolute -top-3 -right-3 w-8 h-8 bg-yellow-400 rounded-full flex items-center justify-center text-white font-bold text-sm">
                !
            </div>
        </div>
        
        <!-- Pesan Error -->
        <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-3">Halaman Tidak Ditemukan</h2>
        
        <div class="w-20 h-1 bg-blue-600 mx-auto my-4 rounded-full"></div>
        
        <p class="text-gray-600 text-base max-w-md mx-auto mb-6">
            Maaf, halaman yang Anda cari tidak tersedia atau telah dipindahkan.
        </p>
        
        <!-- Tombol Kembali dengan Style Website -->
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('home') }}" 
               class="inline-flex items-center justify-center gap-2 bg-blue-600 text-white px-5 py-2.5 rounded-lg font-semibold hover:bg-blue-700 transition-all duration-200 hover:scale-105 shadow-md">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Kembali ke Beranda
            </a>
            
            <a href="{{ route('books.search') }}" 
               class="inline-flex items-center justify-center gap-2 border-2 border-blue-600 text-blue-600 bg-white px-5 py-2.5 rounded-lg font-semibold hover:bg-blue-50 transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                Cari Buku
            </a>
        </div>
        
        <!-- Link Bantuan -->
        <div class="mt-6 flex justify-center gap-4 text-sm">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-blue-600 transition">Beranda</a>
            <span class="text-gray-300">|</span>
            <a href="{{ route('login') }}" class="text-gray-500 hover:text-blue-600 transition">Login</a>
            <span class="text-gray-300">|</span>
            <a href="{{ route('register') }}" class="text-gray-500 hover:text-blue-600 transition">Daftar</a>
            <span class="text-gray-300">|</span>
            <a href="#" class="text-gray-500 hover:text-blue-600 transition">Bantuan</a>
        </div>
        
        <!-- Quote / Motivasi -->
        <div class="mt-8 pt-4 border-t border-gray-200 max-w-sm mx-auto">
            <p class="text-gray-400 text-xs italic">
                "Buku adalah jendela dunia. Mari jelajahi halaman lainnya."
            </p>
        </div>
    </div>
</body>
</html>