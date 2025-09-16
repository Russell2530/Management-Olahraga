@extends('layouts.app')

@section('title', 'Form Peminjaman')

@section('content')
<!-- Enhanced form design with better glassmorphism and animations -->
<div class="max-w-4xl mx-auto">
    <!-- Breadcrumb -->
    <div class="mb-6">
        <nav class="flex items-center space-x-2 text-sm text-gray-400">
            <a href="{{ route('dashboard') }}" class="hover:text-white transition-colors">Dashboard</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
            <span class="text-white">Form Peminjaman</span>
        </nav>
    </div>

    <!-- Main Form Card -->
    <div class="bg-gray-900/60 backdrop-blur-2xl border border-gray-800/60 rounded-3xl overflow-hidden shadow-2xl">
        <!-- Header with gradient -->
        <div class="relative p-8 bg-gradient-to-r from-blue-600/20 to-purple-600/20 border-b border-gray-800/50">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-600/10 to-purple-600/10 backdrop-blur-sm"></div>
            <div class="relative text-center">
                <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <h2 class="text-4xl font-bold text-white mb-3">Form Peminjaman</h2>
                <p class="text-gray-300 text-lg">Lengkapi formulir di bawah untuk mengajukan peminjaman barang</p>
            </div>
        </div>

        <!-- Form Content -->
        <div class="p-8">
            @if(session('success'))
                <div class="mb-8 bg-green-500/20 border border-green-500/40 text-green-300 px-6 py-4 rounded-2xl backdrop-blur-xl animate-pulse">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-green-500/30 rounded-full flex items-center justify-center mr-4">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold">Berhasil!</p>
                            <p class="text-sm text-green-400">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <form action="{{ route('form.store') }}" method="POST" class="space-y-8">
                @csrf

                <!-- Personal Information Section -->
                <div class="bg-gray-800/30 backdrop-blur-sm rounded-2xl p-6 border border-gray-700/30">
                    <h3 class="text-xl font-semibold text-white mb-6 flex items-center">
                        <div class="w-8 h-8 bg-blue-500/20 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        Informasi Peminjam
                    </h3>
                    
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-gray-300">
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Nama Peminjam
                            </span>
                        </label>
                        <input type="text" name="nama_peminjam" value="{{ old('nama_peminjam') }}"
                               class="w-full bg-gray-800/60 border border-gray-700/60 rounded-xl p-4 text-white placeholder-gray-400 focus:ring-2 focus:ring-blue-500/60 focus:border-blue-500/60 transition-all duration-300 backdrop-blur-sm hover:bg-gray-800/80"
                               placeholder="Masukkan nama lengkap Anda">
                        @error('nama_peminjam') 
                            <p class="text-red-400 text-sm flex items-center mt-2">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ $message }}
                            </p> 
                        @enderror
                    </div>
                </div>

                <!-- Item Information Section -->
                <div class="bg-gray-800/30 backdrop-blur-sm rounded-2xl p-6 border border-gray-700/30">
                    <h3 class="text-xl font-semibold text-white mb-6 flex items-center">
                        <div class="w-8 h-8 bg-purple-500/20 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                        Informasi Barang
                    </h3>

                    <div class="grid md:grid-cols-2 gap-6">
                        <!-- Nama Barang -->
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-gray-300">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                    </svg>
                                    Nama Barang
                                </span>
                            </label>
                            <input type="text" name="nama_barang" value="{{ old('nama_barang') }}"
                                   class="w-full bg-gray-800/60 border border-gray-700/60 rounded-xl p-4 text-white placeholder-gray-400 focus:ring-2 focus:ring-purple-500/60 focus:border-purple-500/60 transition-all duration-300 backdrop-blur-sm hover:bg-gray-800/80"
                                   placeholder="Masukkan nama barang">
                            @error('nama_barang') 
                                <p class="text-red-400 text-sm flex items-center mt-2">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    {{ $message }}
                                </p> 
                            @enderror
                        </div>

                        <!-- Jumlah Barang -->
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-gray-300">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                                    </svg>
                                    Jumlah Barang
                                </span>
                            </label>
                            <input type="number" name="jumlah_barang" value="{{ old('jumlah_barang') }}"
                                   class="w-full bg-gray-800/60 border border-gray-700/60 rounded-xl p-4 text-white placeholder-gray-400 focus:ring-2 focus:ring-purple-500/60 focus:border-purple-500/60 transition-all duration-300 backdrop-blur-sm hover:bg-gray-800/80"
                                   placeholder="Masukkan jumlah" min="1">
                            @error('jumlah_barang') 
                                <p class="text-red-400 text-sm flex items-center mt-2">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    {{ $message }}
                                </p> 
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Date Information Section -->
                <div class="bg-gray-800/30 backdrop-blur-sm rounded-2xl p-6 border border-gray-700/30">
                    <h3 class="text-xl font-semibold text-white mb-6 flex items-center">
                        <div class="w-8 h-8 bg-green-500/20 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        Jadwal Peminjaman
                    </h3>

                    <div class="grid md:grid-cols-2 gap-6">
                        <!-- Tanggal Pinjam -->
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-gray-300">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    Tanggal Pinjam
                                </span>
                            </label>
                            <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam') }}"
                                   class="w-full bg-gray-800/60 border border-gray-700/60 rounded-xl p-4 text-white focus:ring-2 focus:ring-green-500/60 focus:border-green-500/60 transition-all duration-300 backdrop-blur-sm hover:bg-gray-800/80">
                            @error('tanggal_pinjam') 
                                <p class="text-red-400 text-sm flex items-center mt-2">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    {{ $message }}
                                </p> 
                            @enderror
                        </div>

                        <!-- Tanggal Kembali -->
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-gray-300">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    Tanggal Kembali
                                </span>
                            </label>
                            <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali') }}"
                                   class="w-full bg-gray-800/60 border border-gray-700/60 rounded-xl p-4 text-white focus:ring-2 focus:ring-green-500/60 focus:border-green-500/60 transition-all duration-300 backdrop-blur-sm hover:bg-gray-800/80">
                            @error('tanggal_kembali') 
                                <p class="text-red-400 text-sm flex items-center mt-2">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    {{ $message }}
                                </p> 
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Submit Section -->
                <div class="bg-gradient-to-r from-gray-800/30 to-gray-700/30 backdrop-blur-sm rounded-2xl p-8 border border-gray-700/30">
                    <div class="flex flex-col sm:flex-row justify-center items-center space-y-4 sm:space-y-0 sm:space-x-6">
                        <a href="{{ route('form.index') }}" 
                           class="px-8 py-4 bg-gray-700/60 hover:bg-gray-600/60 text-gray-300 hover:text-white font-semibold rounded-xl border border-gray-600/50 hover:border-gray-500/50 transition-all duration-300 backdrop-blur-sm transform hover:scale-105">
                            <span class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                </svg>
                                Kembali
                            </span>
                        </a>
                        <button type="submit"
                                class="px-12 py-4 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-bold rounded-xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105 relative overflow-hidden group">
                            <span class="relative z-10 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                </svg>
                                Submit Peminjaman
                            </span>
                            <div class="absolute inset-0 bg-gradient-to-r from-purple-600 to-blue-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
