@extends('layouts.app')

@section('title', 'Tambah Alternatif')
@section('subtitle', 'Tambahkan alternatif baru ke sistem')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow">
        <!-- Card Header -->
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                        <i class="fas fa-user-plus text-blue-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-800">Tambah Alternatif Baru</h3>
                    <p class="text-sm text-gray-600">Isi form berikut untuk menambahkan alternatif baru</p>
                </div>
            </div>
        </div>
        
        <!-- Form -->
        <form method="POST" action="{{ route('alternatif.store') }}">
            @csrf
            
            <div class="p-6 space-y-6">
                <!-- Kode Alternatif -->
                <div>
                    <label for="kode" class="block text-sm font-medium text-gray-700 mb-1">
                        Kode Alternatif <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-hashtag text-gray-400"></i>
                        </div>
                        <input type="text" 
                               id="kode" 
                               name="kode"
                               value="{{ old('kode') }}"
                               class="pl-10 pr-4 py-3 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors"
                               placeholder="Contoh: A1, ALT01"
                               required>
                    </div>
                    @error('kode')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Gunakan format kode yang konsisten (misal: A1, A2, ALT01, ALT02)</p>
                </div>
                
                <!-- Nama Alternatif -->
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">
                        Nama Alternatif <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-font text-gray-400"></i>
                        </div>
                        <input type="text" 
                               id="nama" 
                               name="nama"
                               value="{{ old('nama') }}"
                               class="pl-10 pr-4 py-3 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors"
                               placeholder="Contoh: Mahasiswa A, Produk X"
                               required>
                    </div>
                    @error('nama')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Nama lengkap atau deskripsi dari alternatif</p>
                </div>
                
                <!-- Divider -->
                <div class="border-t border-gray-200 pt-6">
                    <h4 class="text-sm font-medium text-gray-900 mb-4">Informasi Tambahan</h4>
                    
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-lightbulb text-blue-400"></i>
                            </div>
                            <div class="ml-3">
                                <h5 class="text-sm font-medium text-blue-800">Tips Pengisian</h5>
                                <ul class="mt-2 text-sm text-blue-700 list-disc list-inside space-y-1">
                                    <li>Pastikan kode alternatif unik dan mudah dikenali</li>
                                    <li>Nama alternatif sebaiknya deskriptif dan jelas</li>
                                    <li>Setiap alternatif akan dinilai berdasarkan kriteria yang telah ditentukan</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Card Footer -->
            <div class="px-6 py-4 bg-gray-50 rounded-b-lg border-t border-gray-200">
                <div class="flex justify-between items-center">
                    <a href="{{ route('alternatif.index') }}" 
                       class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali
                    </a>
                    
                    <div class="flex space-x-3">
                        <button type="reset" 
                                class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
                            <i class="fas fa-redo mr-2"></i>
                            Reset
                        </button>
                        
                        <button type="submit" 
                                class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                            <i class="fas fa-save mr-2"></i>
                            Simpan Alternatif
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    
    <!-- Quick Stats -->
    <div class="mt-6 grid grid-cols-2 gap-4">
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                        <i class="fas fa-check text-green-600"></i>
                    </div>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-gray-600">Alternatif Aktif</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $totalAlternatif }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                        <i class="fas fa-list text-blue-600"></i>
                    </div>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-gray-600">Kriteria Tersedia</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $totalKriteria ?? 0 }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Auto-generate kode based on nama
    document.getElementById('nama').addEventListener('input', function(e) {
        const kodeInput = document.getElementById('kode');
        if (!kodeInput.value) {
            const nama = e.target.value;
            // Generate simple kode: take first letter and add number
            if (nama.length > 0) {
                const firstLetter = nama.charAt(0).toUpperCase();
                // Find next available number
                kodeInput.value = firstLetter + '1';
            }
        }
    });
    
    // Form validation
    document.querySelector('form').addEventListener('submit', function(e) {
        const kode = document.getElementById('kode').value.trim();
        const nama = document.getElementById('nama').value.trim();
        
        if (!kode || !nama) {
            e.preventDefault();
            alert('Harap isi semua field yang wajib diisi!');
            return false;
        }
        
        // Validate kode format (alphanumeric)
        const kodeRegex = /^[A-Za-z0-9]+$/;
        if (!kodeRegex.test(kode)) {
            e.preventDefault();
            alert('Kode hanya boleh berisi huruf dan angka!');
            return false;
        }
        
        return true;
    });
</script>
@endpush
@endsection