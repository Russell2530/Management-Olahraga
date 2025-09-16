@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<!-- Redesigned to match form create design with glassmorphism and dark theme -->
<div class="max-w-4xl mx-auto">
    <!-- Breadcrumb -->
    <div class="mb-6">
        <nav class="flex items-center space-x-2 text-sm text-gray-400">
            <a href="{{ route('dashboard') }}" class="hover:text-white transition-colors">Dashboard</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
            <a href="{{ route('products.index') }}" class="hover:text-white transition-colors">Produk</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
            <span class="text-white">Edit Produk</span>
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                </div>
                <h2 class="text-4xl font-bold text-white mb-3">Edit Produk</h2>
                <p class="text-gray-300 text-lg">Perbarui informasi produk di bawah ini</p>
            </div>
        </div>

        <!-- Form Content -->
        <div class="p-8">
            <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf
                @method('PUT')

                <!-- Product Information Section -->
                <div class="bg-gray-800/30 backdrop-blur-sm rounded-2xl p-6 border border-gray-700/30">
                    <h3 class="text-xl font-semibold text-white mb-6 flex items-center">
                        <div class="w-8 h-8 bg-blue-500/20 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                        Informasi Produk
                    </h3>
                    
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-gray-300">
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                                Nama Barang
                            </span>
                        </label>
                        <input type="text" name="nama_barang" value="{{ old('nama_barang', $product->nama_barang) }}"
                               class="w-full bg-gray-800/60 border border-gray-700/60 rounded-xl p-4 text-white placeholder-gray-400 focus:ring-2 focus:ring-blue-500/60 focus:border-blue-500/60 transition-all duration-300 backdrop-blur-sm hover:bg-gray-800/80"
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
                </div>

                <!-- Quantity and Status Section -->
                <div class="bg-gray-800/30 backdrop-blur-sm rounded-2xl p-6 border border-gray-700/30">
                    <h3 class="text-xl font-semibold text-white mb-6 flex items-center">
                        <div class="w-8 h-8 bg-purple-500/20 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                            </svg>
                        </div>
                        Detail Barang
                    </h3>

                    <div class="grid md:grid-cols-2 gap-6">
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
                            <input type="number" name="jumlah_barang" value="{{ old('jumlah_barang', $product->jumlah_barang) }}"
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

                        <!-- Status Barang -->
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-gray-300">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Status Barang
                                </span>
                            </label>
                            <select name="status_barang" class="w-full bg-gray-800/60 border border-gray-700/60 rounded-xl p-4 text-white focus:ring-2 focus:ring-purple-500/60 focus:border-purple-500/60 transition-all duration-300 backdrop-blur-sm hover:bg-gray-800/80">
                                <option value="1" {{ old('status_barang', $product->status_barang) == 1 ? 'selected' : '' }}>Baik</option>
                                <option value="0" {{ old('status_barang', $product->status_barang) == 0 ? 'selected' : '' }}>Rusak</option>
                            </select>
                            @error('status_barang') 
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

                <!-- Image Section -->
                <div class="bg-gray-800/30 backdrop-blur-sm rounded-2xl p-6 border border-gray-700/30">
                    <h3 class="text-xl font-semibold text-white mb-6 flex items-center">
                        <div class="w-8 h-8 bg-green-500/20 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        Gambar Produk
                    </h3>

                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-gray-300">
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                Upload Gambar Baru
                            </span>
                        </label>
                        <input type="file" name="gambar_barang" id="gambarInput" 
                               class="w-full bg-gray-800/60 border border-gray-700/60 rounded-xl p-4 text-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-500/20 file:text-blue-400 hover:file:bg-blue-500/30 transition-all duration-300 backdrop-blur-sm hover:bg-gray-800/80">

                        @if($product->gambar_barang)
                            <div class="mt-6 p-4 bg-gray-700/30 rounded-xl border border-gray-600/30">
                                <p class="text-sm text-gray-300 mb-3 flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    Gambar Saat Ini:
                                </p>
                                <img src="{{ asset('storage/'.$product->gambar_barang) }}" class="w-40 h-40 object-cover rounded-xl border border-gray-600/50 shadow-lg">
                            </div>
                        @endif

                        <!-- Preview Baru -->
                        <div class="mt-6 p-4 bg-gray-700/30 rounded-xl border border-gray-600/30 hidden" id="previewContainer">
                            <p class="text-sm text-gray-300 mb-3 flex items-center">
                                <svg class="w-4 h-4 mr-2 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                Preview Gambar Baru:
                            </p>
                            <img id="previewImage" class="w-40 h-40 object-cover rounded-xl border border-gray-600/50 shadow-lg">
                        </div>
                    </div>
                </div>

                <!-- Submit Section -->
                <div class="bg-gradient-to-r from-gray-800/30 to-gray-700/30 backdrop-blur-sm rounded-2xl p-8 border border-gray-700/30">
                    <div class="flex flex-col sm:flex-row justify-center items-center space-y-4 sm:space-y-0 sm:space-x-6">
                        <a href="{{ route('products.index') }}" 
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
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                                Update Produk
                            </span>
                            <div class="absolute inset-0 bg-gradient-to-r from-purple-600 to-blue-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Script Preview Gambar -->
<script>
    document.getElementById('gambarInput').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('previewImage');
        const container = document.getElementById('previewContainer');

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                container.classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        } else {
            preview.src = "";
            container.classList.add('hidden');
        }
    });
</script>
@endsection
