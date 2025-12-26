@extends('layouts.app')

@section('title', 'Tambah Alternatif')
@section('subtitle', 'Tambahkan alternatif baru ke sistem')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <!-- Card Header -->
        <div class="px-8 py-6 bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-gray-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-md">
                        <i class="fas fa-user-plus text-white text-lg"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-xl font-bold text-gray-800">Tambah Alternatif Baru</h3>
                    <p class="text-sm text-gray-600">Isi form berikut untuk menambahkan alternatif baru ke sistem</p>
                </div>
            </div>
        </div>
        
        <!-- Form -->
        <form method="POST" action="{{ route('alternatif.store') }}" id="alternatifForm">
            @csrf
            
            <div class="p-8 space-y-8">
                <!-- Kode Alternatif -->
                <div>
                    <label for="kode" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-hashtag text-blue-500 mr-1"></i>
                        Kode Alternatif <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-tag text-gray-400"></i>
                        </div>
                        <input type="text" 
                               id="kode" 
                               name="kode"
                               value="{{ old('kode') }}"
                               class="pl-10 pr-4 py-3.5 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                               placeholder="Contoh: M1, ALT01, PROD001"
                               required
                               maxlength="20">
                    </div>
                    @error('kode')
                        <div class="mt-2 flex items-center text-sm text-red-600">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            {{ $message }}
                        </div>
                    @enderror
                    <div class="mt-2 flex items-center text-xs text-gray-500">
                        <i class="fas fa-info-circle mr-1.5"></i>
                        Gunakan format yang konsisten untuk kemudahan identifikasi
                    </div>
                </div>
                
                <!-- Nama Alternatif -->
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-font text-blue-500 mr-1"></i>
                        Nama Alternatif <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-user text-gray-400"></i>
                        </div>
                        <input type="text" 
                               id="nama" 
                               name="nama"
                               value="{{ old('nama') }}"
                               class="pl-10 pr-4 py-3.5 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                               placeholder="Contoh: Toyota Avanza, Honda Civic, Produk A"
                               required
                               maxlength="100">
                    </div>
                    @error('nama')
                        <div class="mt-2 flex items-center text-sm text-red-600">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            {{ $message }}
                        </div>
                    @enderror
                    <div class="mt-2 flex items-center text-xs text-gray-500">
                        <i class="fas fa-info-circle mr-1.5"></i>
                        Berikan nama yang deskriptif dan mudah dipahami
                    </div>
                </div>
                
                <!-- Deskripsi (Opsional) -->
                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-align-left text-blue-500 mr-1"></i>
                        Deskripsi
                        <span class="text-xs text-gray-500 font-normal ml-1">(Opsional)</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 pt-3 pointer-events-none">
                            <i class="fas fa-sticky-note text-gray-400"></i>
                        </div>
                        <textarea id="deskripsi" 
                                  name="deskripsi"
                                  rows="4"
                                  class="pl-10 pr-4 py-3.5 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 resize-none"
                                  placeholder="Deskripsi tambahan tentang alternatif (opsional)...">{{ old('deskripsi') }}</textarea>
                    </div>
                    @error('deskripsi')
                        <div class="mt-2 flex items-center text-sm text-red-600">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            {{ $message }}
                        </div>
                    @enderror
                    <div class="mt-2 flex justify-between text-xs text-gray-500">
                        <div class="flex items-center">
                            <i class="fas fa-info-circle mr-1.5"></i>
                            Informasi tambahan untuk referensi
                        </div>
                        <span id="charCount">0/500 karakter</span>
                    </div>
                </div>
                
                <!-- Tips Section -->
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-l-4 border-blue-500 rounded-r-lg p-5 mt-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center">
                                <i class="fas fa-lightbulb text-blue-600"></i>
                            </div>
                        </div>
                        <div class="ml-4">
                            <h4 class="text-sm font-semibold text-blue-800 mb-2">Tips Pengisian Alternatif</h4>
                            <ul class="text-sm text-blue-700 space-y-1.5">
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle text-green-500 mt-0.5 mr-2 text-xs"></i>
                                    <span>Kode harus unik dan tidak boleh duplikat</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle text-green-500 mt-0.5 mr-2 text-xs"></i>
                                    <span>Gunakan nama yang jelas dan representatif</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle text-green-500 mt-0.5 mr-2 text-xs"></i>
                                    <span>Alternatif akan dinilai berdasarkan kriteria yang telah ditentukan</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle text-green-500 mt-0.5 mr-2 text-xs"></i>
                                    <span>Pastikan alternatif relevan dengan konteks keputusan</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Card Footer -->
            <div class="px-8 py-6 bg-gray-50 border-t border-gray-200">
                <div class="flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0">
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-info-circle mr-2 text-blue-500"></i>
                        <span>Pastikan data yang dimasukkan sudah benar</span>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-3 w-full sm:w-auto">
                        <a href="{{ route('alternatif.index') }}" 
                           class="inline-flex items-center justify-center px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-all duration-200 font-medium">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Kembali ke Daftar
                        </a>
                        
                        <div class="flex space-x-3">
                            <button type="reset" 
                                    class="inline-flex items-center justify-center px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-all duration-200 font-medium">
                                <i class="fas fa-redo mr-2"></i>
                                Reset Form
                            </button>
                            
                            <button type="submit" 
                                    class="inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-lg hover:from-blue-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200 font-medium shadow-md hover:shadow-lg">
                                <i class="fas fa-save mr-2"></i>
                                Simpan Alternatif
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
    
    <!-- Quick Stats -->
    @if(isset($totalAlternatif) || isset($totalKriteria))
    <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-blue-100 to-blue-50 flex items-center justify-center shadow-sm">
                        <i class="fas fa-users text-blue-600 text-lg"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Alternatif</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalAlternatif ?? 0 }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-green-100 to-green-50 flex items-center justify-center shadow-sm">
                        <i class="fas fa-check-circle text-green-600 text-lg"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Alternatif Aktif</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $aktifCount ?? $totalAlternatif ?? 0 }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-purple-100 to-purple-50 flex items-center justify-center shadow-sm">
                        <i class="fas fa-list-check text-purple-600 text-lg"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Kriteria Tersedia</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalKriteria ?? 0 }}</p>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
    // Auto-generate kode based on nama
    document.getElementById('nama').addEventListener('input', function(e) {
        const kodeInput = document.getElementById('kode');
        const nama = e.target.value.trim();
        
        // Only auto-generate if kode is empty or hasn't been manually edited
        if (!kodeInput.dataset.manuallyEdited && nama.length > 0) {
            // Take first 3 letters of the name (or all if less than 3)
            const prefix = nama.substring(0, 3).toUpperCase().replace(/\s/g, '');
            
            // Generate simple numeric suffix (you might want to fetch next available number from server)
            const timestamp = new Date().getTime();
            const suffix = (timestamp % 100).toString().padStart(2, '0');
            
            kodeInput.value = prefix + suffix;
        }
    });

    // Mark kode as manually edited when user types in it
    document.getElementById('kode').addEventListener('input', function(e) {
        this.dataset.manuallyEdited = 'true';
    });

    // Character counter for deskripsi
    const deskripsiTextarea = document.getElementById('deskripsi');
    const charCount = document.getElementById('charCount');
    
    if (deskripsiTextarea && charCount) {
        function updateCharCount() {
            const length = deskripsiTextarea.value.length;
            charCount.textContent = `${length}/500 karakter`;
            
            // Change color based on length
            if (length > 450) {
                charCount.classList.remove('text-gray-500');
                charCount.classList.add('text-red-500', 'font-medium');
            } else if (length > 400) {
                charCount.classList.remove('text-gray-500', 'text-red-500');
                charCount.classList.add('text-yellow-500', 'font-medium');
            } else {
                charCount.classList.remove('text-yellow-500', 'text-red-500', 'font-medium');
                charCount.classList.add('text-gray-500');
            }
        }
        
        deskripsiTextarea.addEventListener('input', updateCharCount);
        updateCharCount(); // Initialize on page load
    }

    // Enhanced form validation
    document.getElementById('alternatifForm').addEventListener('submit', function(e) {
        const kode = document.getElementById('kode').value.trim();
        const nama = document.getElementById('nama').value.trim();
        const deskripsi = document.getElementById('deskripsi').value.trim();
        
        // Basic validation
        const errors = [];
        
        if (!kode) {
            errors.push('Kode alternatif wajib diisi');
        } else if (!/^[A-Za-z0-9\-_]+$/.test(kode)) {
            errors.push('Kode hanya boleh berisi huruf, angka, dash (-), dan underscore (_)');
        }
        
        if (!nama) {
            errors.push('Nama alternatif wajib diisi');
        }
        
        if (deskripsi.length > 500) {
            errors.push('Deskripsi tidak boleh lebih dari 500 karakter');
        }
        
        if (errors.length > 0) {
            e.preventDefault();
            
            // Show error modal or alert
            const errorMessage = errors.map(error => `• ${error}`).join('\n');
            
            // Using SweetAlert2 for better UX (if available)
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'Validasi Gagal',
                    html: errors.map(error => `<div class="text-left">• ${error}</div>`).join(''),
                    confirmButtonText: 'Perbaiki',
                    confirmButtonColor: '#3b82f6',
                });
            } else {
                alert('Terjadi kesalahan:\n' + errorMessage);
            }
            
            return false;
        }
        
        // Optional: Show loading state
        const submitBtn = this.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Menyimpan...';
            submitBtn.disabled = true;
        }
        
        return true;
    });

    // Form reset handler
    document.querySelector('button[type="reset"]').addEventListener('click', function() {
        // Clear manually edited flag
        document.getElementById('kode').dataset.manuallyEdited = '';
        
        // Reset character counter
        if (deskripsiTextarea && charCount) {
            setTimeout(() => {
                updateCharCount();
            }, 0);
        }
        
        // Optional: Show confirmation
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'info',
                title: 'Form Direset',
                text: 'Semua input telah dikembalikan ke keadaan awal',
                timer: 1500,
                showConfirmButton: false
            });
        }
    });

    // Real-time validation
    const kodeInput = document.getElementById('kode');
    const namaInput = document.getElementById('nama');
    
    function validateKode() {
        const kode = kodeInput.value.trim();
        const kodeError = document.getElementById('kode-error');
        
        if (!kodeError) return;
        
        if (!kode) {
            kodeError.textContent = 'Kode wajib diisi';
            kodeError.classList.remove('hidden');
        } else if (!/^[A-Za-z0-9\-_]+$/.test(kode)) {
            kodeError.textContent = 'Hanya huruf, angka, dash (-), dan underscore (_) yang diperbolehkan';
            kodeError.classList.remove('hidden');
        } else {
            kodeError.classList.add('hidden');
        }
    }
    
    function validateNama() {
        const nama = namaInput.value.trim();
        const namaError = document.getElementById('nama-error');
        
        if (!namaError) return;
        
        if (!nama) {
            namaError.textContent = 'Nama wajib diisi';
            namaError.classList.remove('hidden');
        } else if (nama.length < 2) {
            namaError.textContent = 'Nama minimal 2 karakter';
            namaError.classList.remove('hidden');
        } else {
            namaError.classList.add('hidden');
        }
    }
    
    // Add error message containers if they don't exist
    if (!document.getElementById('kode-error')) {
        const kodeContainer = kodeInput.parentElement.parentElement;
        const kodeError = document.createElement('div');
        kodeError.id = 'kode-error';
        kodeError.className = 'mt-2 flex items-center text-sm text-red-600 hidden';
        kodeError.innerHTML = '<i class="fas fa-exclamation-circle mr-2"></i><span></span>';
        kodeContainer.appendChild(kodeError);
    }
    
    if (!document.getElementById('nama-error')) {
        const namaContainer = namaInput.parentElement.parentElement;
        const namaError = document.createElement('div');
        namaError.id = 'nama-error';
        namaError.className = 'mt-2 flex items-center text-sm text-red-600 hidden';
        namaError.innerHTML = '<i class="fas fa-exclamation-circle mr-2"></i><span></span>';
        namaContainer.appendChild(namaError);
    }
    
    // Add validation on input
    kodeInput.addEventListener('input', validateKode);
    namaInput.addEventListener('input', validateNama);
    
    // Initialize validation
    validateKode();
    validateNama();
</script>
@endpush
@endsection