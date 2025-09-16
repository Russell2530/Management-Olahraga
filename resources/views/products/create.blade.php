@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<!-- Updated to match form create design with same structure and styling -->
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
            <span class="text-white">Tambah Produk</span>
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </div>
                <h2 class="text-4xl font-bold text-white mb-3">Tambah Produk Baru</h2>
                <p class="text-gray-300 text-lg">Lengkapi formulir di bawah untuk menambahkan produk ke inventory</p>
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

            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf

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
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        <!-- Nama Barang -->
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-gray-300">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                    </svg>
                                    Nama Barang
                                </span>
                            </label>
                            <input type="text" name="nama_barang" value="{{ old('nama_barang') }}"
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

                        <!-- Jumlah Barang -->
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-gray-300">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                                    </svg>
                                    Jumlah Barang
                                </span>
                            </label>
                            <input type="number" name="jumlah_barang" value="{{ old('jumlah_barang') }}"
                                   class="w-full bg-gray-800/60 border border-gray-700/60 rounded-xl p-4 text-white placeholder-gray-400 focus:ring-2 focus:ring-blue-500/60 focus:border-blue-500/60 transition-all duration-300 backdrop-blur-sm hover:bg-gray-800/80"
                                   placeholder="Masukkan jumlah" min="0">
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

                <!-- Status and Image Section -->
                <div class="bg-gray-800/30 backdrop-blur-sm rounded-2xl p-6 border border-gray-700/30">
                    <h3 class="text-xl font-semibold text-white mb-6 flex items-center">
                        <div class="w-8 h-8 bg-purple-500/20 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        Status & Gambar
                    </h3>

                    <div class="grid md:grid-cols-2 gap-6">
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
                                <option value="1" {{ old('status_barang') == 1 ? 'selected' : '' }} class="bg-gray-800 text-white">✅ Baik</option>
                                <option value="0" {{ old('status_barang') == 0 ? 'selected' : '' }} class="bg-gray-800 text-white">❌ Rusak</option>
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

                        <!-- Gambar Barang -->
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-gray-300">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    Gambar Barang
                                </span>
                            </label>
                            
                            <!-- File Input with Custom Styling -->
                            <div class="relative">
                                <input type="file" name="gambar_barang" id="gambarInput" accept="image/*"
                                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                <div class="bg-gray-800/60 border-2 border-dashed border-gray-700/60 rounded-xl p-6 text-center hover:border-purple-400 hover:bg-gray-800/80 transition-all duration-300">
                                    <svg class="w-8 h-8 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                    </svg>
                                    <p class="text-gray-300 font-medium">Klik atau drag gambar ke sini</p>
                                    <p class="text-gray-500 text-sm mt-1">PNG, JPG, JPEG hingga 2MB</p>
                                </div>
                            </div>
                            
                            @error('gambar_barang') 
                                <p class="text-red-400 text-sm flex items-center mt-2">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    {{ $message }}
                                </p> 
                            @enderror

                            <!-- Preview Section -->
                            <div class="mt-4">
                                <div class="bg-gray-800/60 border border-gray-700/60 rounded-xl p-4 min-h-[150px] flex items-center justify-center">
                                    <img id="previewImage" class="max-w-full max-h-32 object-cover rounded-lg shadow-lg hidden">
                                    <div id="placeholderText" class="text-gray-500 text-center">
                                        <svg class="w-12 h-12 mx-auto mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        <p>Preview gambar</p>
                                    </div>
                                </div>
                            </div>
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
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Simpan Produk
                            </span>
                            <div class="absolute inset-0 bg-gradient-to-r from-purple-600 to-blue-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Updated JavaScript to match form create functionality -->
<script>
    document.getElementById('gambarInput').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('previewImage');
        const placeholder = document.getElementById('placeholderText');

        if (file) {
            // Validate file type
            const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
            if (!validTypes.includes(file.type)) {
                alert('Hanya file gambar (JPG, JPEG, PNG) yang diperbolehkan!');
                this.value = '';
                return;
            }

            // Validate file size (2MB)
            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran file maksimal 2MB!');
                this.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
            }
            reader.readAsDataURL(file);
        } else {
            preview.src = "";
            preview.classList.add('hidden');
            placeholder.classList.remove('hidden');
        }
    });
</script>
@endsection
