@extends('layouts.app')

@section('title', 'Edit Alternatif')
@section('subtitle', 'Perbarui data alternatif')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow">
        <!-- Card Header -->
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                            <i class="fas fa-edit text-blue-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-800">Edit Alternatif</h3>
                        <p class="text-sm text-gray-600">Perbarui data alternatif: {{ $alternatif->nama }}</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        {{ $alternatif->kode }}
                    </span>
                </div>
            </div>
        </div>
        
        <!-- Form -->
        <form method="POST" action="{{ route('alternatif.update', $alternatif->id) }}">
            @csrf
            @method('PUT')
            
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
                               value="{{ old('kode', $alternatif->kode) }}"
                               class="pl-10 pr-4 py-3 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors"
                               placeholder="Contoh: A1, ALT01"
                               required>
                    </div>
                    @error('kode')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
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
                               value="{{ old('nama', $alternatif->nama) }}"
                               class="pl-10 pr-4 py-3 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors"
                               placeholder="Contoh: Mahasiswa A, Produk X"
                               required>
                    </div>
                    @error('nama')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Additional Info -->
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                    <h4 class="text-sm font-medium text-gray-900 mb-2">Informasi Sistem</h4>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-gray-600">Dibuat pada</p>
                            <p class="font-medium text-gray-900">{{ $alternatif->created_at->format('d M Y H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600">Terakhir diupdate</p>
                            <p class="font-medium text-gray-900">{{ $alternatif->updated_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Card Footer -->
            <div class="px-6 py-4 bg-gray-50 rounded-b-lg border-t border-gray-200">
                <div class="flex justify-between items-center">
                    <a href="{{ route('alternatif.index') }}" 
                       class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
                        <i class="fas fa-times mr-2"></i>
                        Batal
                    </a>
                    
                    <div class="flex space-x-3">
                        <button type="button" 
                                onclick="window.location.href='{{ route('alternatif.index') }}'"
                                class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Kembali
                        </button>
                        
                        <button type="submit" 
                                class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                            <i class="fas fa-save mr-2"></i>
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    
    <!-- Danger Zone -->
    <div class="mt-6 bg-white rounded-lg shadow border border-red-200">
        <div class="px-6 py-4 border-b border-red-200">
            <h3 class="text-lg font-semibold text-red-800">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                Zona Berbahaya
            </h3>
        </div>
        <div class="p-6">
            <p class="text-sm text-gray-600 mb-4">
                Hapus alternatif ini secara permanen dari sistem. Tindakan ini tidak dapat dibatalkan.
            </p>
            <form method="POST" action="{{ route('alternatif.destroy', $alternatif->id) }}" 
                  onsubmit="return confirmDelete()">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors">
                    <i class="fas fa-trash mr-2"></i>
                    Hapus Alternatif
                </button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function confirmDelete() {
        const alternatifName = "{{ $alternatif->nama }}";
        return confirm(`Apakah Anda yakin ingin menghapus alternatif "${alternatifName}"?\n\nTindakan ini akan menghapus semua data terkait termasuk nilai yang sudah diinput.`);
    }
    
    // Real-time validation
    const inputs = document.querySelectorAll('input[required]');
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (!this.value.trim()) {
                this.classList.add('border-red-300');
            } else {
                this.classList.remove('border-red-300');
            }
        });
    });
</script>
@endpush
@endsection