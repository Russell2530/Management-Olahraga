<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
            </style>
        @endif
    </head>
    <!-- Updated body with modern dark theme background and glassmorphism -->
    <body class="bg-gradient-to-br from-gray-900 via-black to-gray-800 text-white min-h-screen">
        <!-- Redesigned header with glassmorphism navigation -->
        <header class="fixed top-0 left-0 right-0 z-50 bg-black/20 backdrop-blur-xl border-b border-gray-800/50">
            <div class="max-w-7xl mx-auto px-6 py-4">
                @if (Route::has('login'))
                    <nav class="flex items-center justify-between">
                        <!-- Logo/Brand -->
                        <div class="flex items-center space-x-2">
                            <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                            </div>
                            <span class="text-xl font-bold bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">
                                Rapaka Sport Store
                            </span>
                        </div>

                        <!-- Navigation Links -->
                        <div class="flex items-center space-x-4">
                            @auth
                                <a href="{{ url('/dashboard') }}"
                                   class="px-6 py-2 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-semibold rounded-xl transition-all duration-200 transform hover:scale-105 shadow-lg">
                                    Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}"
                                   class="px-6 py-2 text-gray-300 hover:text-white border border-gray-700/50 hover:border-gray-600/50 rounded-xl transition-all duration-200 backdrop-blur-sm">
                                    Log in
                                </a>

                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}"
                                       class="px-6 py-2 bg-gray-800/50 hover:bg-gray-700/50 text-white border border-gray-700/50 hover:border-gray-600/50 rounded-xl transition-all duration-200 backdrop-blur-sm">
                                        Register
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </nav>
                @endif
            </div>
        </header>

        <!-- Added hero section with glassmorphism design -->
        <div class="pt-20 pb-12">
            <!-- Hero Section -->
            <div class="max-w-7xl mx-auto px-6 py-16 text-center">
                <div class="bg-black/20 backdrop-blur-xl border border-gray-800/50 rounded-3xl p-12 mb-12">
                    <h1 class="text-5xl md:text-6xl font-bold mb-6 bg-gradient-to-r from-blue-400 via-purple-400 to-pink-400 bg-clip-text text-transparent">
                        Sistem Peminjaman Barang
                    </h1>
                    <p class="text-xl text-gray-300 mb-8 max-w-3xl mx-auto">
                        Platform modern untuk mengelola peminjaman barang dengan mudah dan efisien. 
                        Temukan barang yang Anda butuhkan dan ajukan peminjaman dalam hitungan detik.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="{{ route('form.create') }}" 
                           class="px-8 py-4 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-semibold rounded-xl transition-all duration-200 transform hover:scale-105 shadow-lg">
                            <span class="flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Ajukan Peminjaman
                            </span>
                        </a>
                        @guest
                        <a href="{{ route('login') }}" 
                           class="px-8 py-4 bg-gray-800/50 hover:bg-gray-700/50 text-white border border-gray-700/50 hover:border-gray-600/50 rounded-xl transition-all duration-200 backdrop-blur-sm">
                            <span class="flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                                </svg>
                                Login untuk Admin
                            </span>
                        </a>
                        @endguest
                    </div>
                </div>
            </div>

            <!-- Redesigned products grid with modern dark cards -->
            <main class="max-w-7xl mx-auto px-6">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-center mb-4">Barang Tersedia</h2>
                    <p class="text-gray-400 text-center">Pilih barang yang ingin Anda pinjam dari koleksi kami</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @forelse($products as $product)
                        @if($product->status_barang == 1)
                            <div class="bg-gray-900/50 backdrop-blur-xl border border-gray-800/50 rounded-2xl overflow-hidden hover:border-gray-700/50 transition-all duration-300 transform hover:scale-105 hover:shadow-2xl group">
                                <div class="relative overflow-hidden">
                                    <img class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-300" 
                                        src="{{ asset('storage/' . $product->gambar_barang) }}" 
                                        alt="{{ $product->nama_barang }}" />
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                </div>
                                <div class="p-6">
                                    <h5 class="text-xl font-bold text-white mb-3 group-hover:text-blue-400 transition-colors duration-200">
                                        {{ $product->nama_barang }}
                                    </h5>
                                    <div class="flex items-center mb-4">
                                        <div class="w-2 h-2 bg-green-500 rounded-full mr-2"></div>
                                        <span class="text-green-400 text-sm font-medium">Status: Baik</span>
                                    </div>
                                    <a href="{{ route('form.create') }}"
                                       class="w-full inline-flex items-center justify-center px-4 py-3 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-semibold rounded-xl transition-all duration-200 transform hover:scale-105 shadow-lg">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                        Pinjam Sekarang
                                    </a>
                                </div>
                            </div>
                        @endif
                    @empty
                        <div class="col-span-full">
                            <div class="bg-gray-900/50 backdrop-blur-xl border border-gray-800/50 rounded-2xl p-12 text-center">
                                <svg class="w-16 h-16 text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                                <p class="text-gray-400 text-lg">Belum ada barang tersedia</p>
                                <p class="text-gray-500 text-sm mt-2">Silakan hubungi admin untuk informasi lebih lanjut</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </main>
        </div>

        <!-- Added footer with glassmorphism design -->
        <footer class="mt-20 bg-black/20 backdrop-blur-xl border-t border-gray-800/50">
            <div class="max-w-7xl mx-auto px-6 py-8">
                <div class="text-center">
                    <p class="text-gray-400">
                        © {{ date('Y') }} {{ config('app.name', 'Laravel') }}. Sistem Peminjaman Barang Modern.
                    </p>
                </div>
            </div>
        </footer>
    </body>
</html>
