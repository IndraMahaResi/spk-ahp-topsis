@extends('layouts.app')

@section('title', isset($kriteria) ? 'Edit Kriteria' : 'Tambah Kriteria')
@section('subtitle', isset($kriteria) ? 'Perbarui data kriteria' : 'Tambah kriteria baru')

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- Main Form Card -->
    <div class="bg-white rounded-lg shadow">
        <!-- Card Header -->
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center">
                            <i class="fas fa-list-check text-blue-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-800">
                            {{ isset($kriteria) ? 'Edit' : 'Tambah' }} Kriteria
                        </h3>
                        <p class="text-sm text-gray-600">
                            {{ isset($kriteria) ? 'Perbarui data kriteria: ' . $kriteria->nama : 'Tambahkan kriteria baru untuk sistem penilaian' }}
                        </p>
                    </div>
                </div>
                
                @isset($kriteria)
                <div class="flex items-center space-x-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        {{ $kriteria->kode }}
                    </span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $kriteria->jenis == 'benefit' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        <i class="fas {{ $kriteria->jenis == 'benefit' ? 'fa-arrow-up' : 'fa-arrow-down' }} mr-1"></i>
                        {{ ucfirst($kriteria->jenis) }}
                    </span>
                </div>
                @endisset
            </div>
        </div>
        
        <!-- Form -->
        <form method="POST" action="{{ isset($kriteria) ? route('kriteria.update', $kriteria->id) : route('kriteria.store') }}">
            @csrf
            @isset($kriteria)
                @method('PUT')
            @endisset
            
            <div class="p-6 space-y-6">
                <!-- Kode Kriteria -->
                <div>
                    <label for="kode" class="block text-sm font-medium text-gray-700 mb-1">
                        Kode Kriteria <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-hashtag text-gray-400"></i>
                        </div>
                        <input type="text" 
                               id="kode" 
                               name="kode"
                               value="{{ old('kode', $kriteria->kode ?? '') }}"
                               class="pl-10 pr-4 py-3 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors @error('kode') border-red-500 @enderror"
                               placeholder="Contoh: C1, KUAL, HARGA"
                               required>
                    </div>
                    @error('kode')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-sm text-gray-500">
                        Gunakan kode unik untuk identifikasi kriteria
                    </p>
                </div>
                
                <!-- Nama Kriteria -->
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">
                        Nama Kriteria <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-font text-gray-400"></i>
                        </div>
                        <input type="text" 
                               id="nama" 
                               name="nama"
                               value="{{ old('nama', $kriteria->nama ?? '') }}"
                               class="pl-10 pr-4 py-3 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors @error('nama') border-red-500 @enderror"
                               placeholder="Contoh: Kualitas, Harga, Fitur"
                               required>
                    </div>
                    @error('nama')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-sm text-gray-500">
                        Deskripsi singkat tentang kriteria penilaian
                    </p>
                </div>
                
                <!-- Jenis Kriteria -->
                <div>
                    <label for="jenis" class="block text-sm font-medium text-gray-700 mb-1">
                        Jenis Kriteria <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-chart-line text-gray-400"></i>
                        </div>
                        <select id="jenis" 
                                name="jenis"
                                class="pl-10 pr-4 py-3 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors @error('jenis') border-red-500 @enderror"
                                required>
                            <option value="">Pilih Jenis Kriteria</option>
                            <option value="benefit" {{ old('jenis', $kriteria->jenis ?? '') == 'benefit' ? 'selected' : '' }}>
                                Benefit (Semakin besar nilai semakin baik)
                            </option>
                            <option value="cost" {{ old('jenis', $kriteria->jenis ?? '') == 'cost' ? 'selected' : '' }}>
                                Cost (Semakin kecil nilai semakin baik)
                            </option>
                        </select>
                    </div>
                    @error('jenis')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    
                    <!-- Jenis Info Cards -->
                    <div class="mt-3 grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div class="border border-green-200 rounded-lg p-3 bg-green-50">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-arrow-up text-green-500"></i>
                                </div>
                                <div class="ml-2">
                                    <h4 class="text-sm font-medium text-green-800">Benefit</h4>
                                    <p class="text-xs text-green-600">Nilai tinggi = Lebih baik</p>
                                </div>
                            </div>
                        </div>
                        <div class="border border-red-200 rounded-lg p-3 bg-red-50">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-arrow-down text-red-500"></i>
                                </div>
                                <div class="ml-2">
                                    <h4 class="text-sm font-medium text-red-800">Cost</h4>
                                    <p class="text-xs text-red-600">Nilai rendah = Lebih baik</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Bobot AHP -->
                @isset($kriteria)
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Bobot AHP
                    </label>
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-600">Bobot Nilai</p>
                                <p class="text-lg font-bold text-blue-600">
                                    @if($kriteria->bobot)
                                        {{ number_format($kriteria->bobot, 4) }}
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Persentase</p>
                                <p class="text-lg font-bold text-blue-600">
                                    @if($kriteria->bobot)
                                        {{ number_format($kriteria->bobot * 100, 2) }}%
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        <p class="mt-2 text-sm text-gray-500">
                            Bobot akan dihitung otomatis setelah perbandingan AHP
                        </p>
                    </div>
                </div>
                @endisset
                
                <!-- Additional Info -->
                @isset($kriteria)
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                    <h4 class="text-sm font-medium text-gray-900 mb-2">Informasi Sistem</h4>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-gray-600">Dibuat pada</p>
                            <p class="font-medium text-gray-900">{{ $kriteria->created_at->format('d M Y H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600">Terakhir diupdate</p>
                            <p class="font-medium text-gray-900">{{ $kriteria->updated_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                </div>
                @endisset
            </div>
            
            <!-- Card Footer -->
            <div class="px-6 py-4 bg-gray-50 rounded-b-lg border-t border-gray-200">
                <div class="flex justify-between items-center">
                    <a href="{{ route('kriteria.index') }}" 
                       class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
                        <i class="fas fa-times mr-2"></i>
                        Batal
                    </a>
                    
                    <div class="flex space-x-3">
                        <button type="button" 
                                onclick="window.location.href='{{ route('kriteria.index') }}'"
                                class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Kembali ke Daftar
                        </button>
                        
                        <button type="submit" 
                                class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                            <i class="fas fa-save mr-2"></i>
                            {{ isset($kriteria) ? 'Simpan Perubahan' : 'Simpan Kriteria' }}
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    
    <!-- Danger Zone (Only for Edit) -->
    @isset($kriteria)
    <div class="mt-6 bg-white rounded-lg shadow border border-red-200">
        <div class="px-6 py-4 border-b border-red-200 bg-red-50">
            <h3 class="text-lg font-semibold text-red-800">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                Zona Berbahaya
            </h3>
        </div>
        <div class="p-6">
            <div class="mb-4">
                <h4 class="text-sm font-medium text-gray-900 mb-2">Konsekuensi Penghapusan</h4>
                <ul class="text-sm text-gray-600 space-y-1">
                    <li class="flex items-start">
                        <i class="fas fa-times text-red-500 mr-2 mt-0.5"></i>
                        <span>Semua data perbandingan AHP untuk kriteria ini akan dihapus</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-times text-red-500 mr-2 mt-0.5"></i>
                        <span>Semua nilai alternatif untuk kriteria ini akan dihapus</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-times text-red-500 mr-2 mt-0.5"></i>
                        <span>Hasil perhitungan TOPSIS perlu dihitung ulang</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-times text-red-500 mr-2 mt-0.5"></i>
                        <span>Tindakan ini tidak dapat dibatalkan</span>
                    </li>
                </ul>
            </div>
            
            <form method="POST" action="{{ route('kriteria.destroy', $kriteria->id) }}" 
                  id="deleteForm">
                @csrf
                @method('DELETE')
                <button type="button" 
                        onclick="confirmDelete()"
                        class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors">
                    <i class="fas fa-trash mr-2"></i>
                    Hapus Kriteria
                </button>
            </form>
        </div>
    </div>
    @endisset
</div>

@push('scripts')
<script>
    function confirmDelete() {
        const kriteriaName = "{{ $kriteria->nama ?? '' }}";
        if (confirm(`Apakah Anda yakin ingin menghapus kriteria "${kriteriaName}"?\n\nTindakan ini akan menghapus semua data terkait termasuk perbandingan AHP dan nilai alternatif.`)) {
            document.getElementById('deleteForm').submit();
        }
    }
    
    // Real-time validation feedback
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('form');
        const inputs = form.querySelectorAll('input[required], select[required]');
        
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                if (!this.value.trim()) {
                    this.classList.add('border-red-300');
                } else {
                    this.classList.remove('border-red-300');
                }
            });
            
            // Instant feedback on input
            input.addEventListener('input', function() {
                if (this.value.trim()) {
                    this.classList.remove('border-red-300');
                }
            });
        });
    });
</script>

<style>
    /* Smooth transitions */
    input, select, button {
        transition: all 0.2s ease-in-out;
    }
    
    /* Focus states */
    input:focus, select:focus {
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    /* Button hover effects */
    .btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
    }
    
    .btn-danger:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
    }
</style>
@endpush
@endsection