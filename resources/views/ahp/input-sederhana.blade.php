@extends('layouts.app')

@section('title', 'Perbandingan Sederhana AHP')
@section('subtitle', 'Input perbandingan dengan form yang lebih sederhana')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Perbandingan Sederhana</h2>
                <p class="text-gray-600">Input perbandingan berpasangan dengan format yang lebih mudah</p>
            </div>
            <a href="{{ route('ahp.index') }}" 
               class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                <i class="fas fa-table mr-2"></i>
                Mode Matriks Lengkap
            </a>
        </div>
    </div>
    
    @if($kriteria->count() < 2)
    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-exclamation-triangle text-yellow-400"></i>
            </div>
            <div class="ml-3">
                <p class="text-sm text-yellow-700">
                    <strong>Perhatian:</strong> Minimal diperlukan 2 kriteria.
                    <a href="{{ route('kriteria.index') }}" class="font-medium underline text-yellow-700 hover:text-yellow-600">
                        Tambah kriteria
                    </a>
                </p>
            </div>
        </div>
    </div>
    @else
    <!-- Petunjuk -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-info-circle text-blue-400"></i>
            </div>
            <div class="ml-3">
                <h4 class="text-sm font-medium text-blue-800">Cara Pengisian</h4>
                <p class="mt-1 text-sm text-blue-700">
                    Isi nilai perbandingan antara dua kriteria. Gunakan angka 1-9 atau pecahan.
                    <strong>Contoh:</strong> Jika "Harga" 3x lebih penting dari "Processor", isi: 3
                </p>
            </div>
        </div>
    </div>
    
    <!-- Form Perbandingan -->
    <form method="POST" action="{{ route('ahp.store-sederhana') }}">
        @csrf
        
        <div class="bg-white rounded-xl shadow mb-6">
            <div class="p-6 border-b">
                <h3 class="text-lg font-semibold text-gray-800">Daftar Perbandingan</h3>
            </div>
            
            <div class="p-6">
                <div class="space-y-4">
                    @php
                        $n = $kriteria->count();
                    @endphp
                    
                    @for($i = 0; $i < $n; $i++)
                        @for($j = $i + 1; $j < $n; $j++)
                            @php
                                $k1 = $kriteria[$i];
                                $k2 = $kriteria[$j];
                            @endphp
                            
                            <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:bg-gray-50">
                                <div class="flex-1">
                                    <div class="flex items-center">
                                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 text-blue-800 font-bold mr-3">
                                            {{ $i+1 }}-{{ $j+1 }}
                                        </span>
                                        <div>
                                            <p class="font-medium text-gray-900">{{ $k1->nama }} ({{ $k1->kode }})</p>
                                            <p class="text-sm text-gray-500">vs</p>
                                            <p class="font-medium text-gray-900">{{ $k2->nama }} ({{ $k2->kode }})</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="flex items-center space-x-4">
                                    <!-- Radio untuk pilihan cepat -->
                                    <div class="flex items-center space-x-2">
                                        <label class="inline-flex items-center">
                                            <input type="radio" 
                                                   name="perbandingan_radio[{{ $i }}_{{ $j }}]" 
                                                   value="9"
                                                   class="text-blue-600" 
                                                   onclick="document.getElementById('perbandingan_{{ $i }}_{{ $j }}').value = '9'">
                                            <span class="ml-2 text-sm text-gray-700">9</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input type="radio" 
                                                   name="perbandingan_radio[{{ $i }}_{{ $j }}]" 
                                                   value="5"
                                                   class="text-blue-600"
                                                   onclick="document.getElementById('perbandingan_{{ $i }}_{{ $j }}').value = '5'">
                                            <span class="ml-2 text-sm text-gray-700">5</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input type="radio" 
                                                   name="perbandingan_radio[{{ $i }}_{{ $j }}]" 
                                                   value="1"
                                                   class="text-blue-600"
                                                   onclick="document.getElementById('perbandingan_{{ $i }}_{{ $j }}').value = '1'">
                                            <span class="ml-2 text-sm text-gray-700">1</span>
                                        </label>
                                    </div>
                                    
                                    <!-- Input manual -->
                                    <div class="w-32">
                                        <div class="relative">
                                            <input type="text" 
                                                   id="perbandingan_{{ $i }}_{{ $j }}"
                                                   name="perbandingan[{{ $i }}_{{ $j }}]"
                                                   placeholder="Contoh: 3 atau 1/3"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-center">
                                        </div>
                                        <div class="text-xs text-gray-500 mt-1 text-center">
                                            {{ $k1->kode }} vs {{ $k2->kode }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endfor
                    @endfor
                </div>
                
                <!-- Skala Referensi -->
                <div class="mt-6 bg-gray-50 border border-gray-200 rounded-lg p-4">
                    <h4 class="text-sm font-medium text-gray-800 mb-2">Skala Referensi Cepat</h4>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-2 text-sm">
                        <div class="bg-white p-2 rounded border text-center">
                            <span class="font-bold text-blue-600">9</span>
                            <div class="text-xs text-gray-600">Mutlak lebih penting</div>
                        </div>
                        <div class="bg-white p-2 rounded border text-center">
                            <span class="font-bold text-blue-600">5</span>
                            <div class="text-xs text-gray-600">Lebih penting</div>
                        </div>
                        <div class="bg-white p-2 rounded border text-center">
                            <span class="font-bold text-blue-600">1</span>
                            <div class="text-xs text-gray-600">Sama penting</div>
                        </div>
                        <div class="bg-white p-2 rounded border text-center">
                            <span class="font-bold text-blue-600">1/3</span>
                            <div class="text-xs text-gray-600">Sedikit kurang</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Tombol Aksi -->
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
            <div class="text-sm text-gray-600">
                Total perbandingan: 
                <span class="font-bold">{{ ($n * ($n - 1)) / 2 }}</span>
            </div>
            
            <div class="flex space-x-3">
                <button type="reset" 
                        class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                    <i class="fas fa-redo mr-2"></i>
                    Reset Semua
                </button>
                
                <button type="submit" 
                        class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    <i class="fas fa-save mr-2"></i>
                    Simpan & Hitung Bobot
                </button>
            </div>
        </div>
    </form>
</div>
@endif

@push('scripts')
<script>
    // Auto-fill for laptop case study
    document.addEventListener('DOMContentLoaded', function() {
        // Contoh untuk studi kasus laptop (bisa dihapus)
        const contohLaptop = {
            '0_1': '3',    // Harga vs Processor
            '0_2': '2',    // Harga vs RAM
            '0_3': '4',    // Harga vs Storage
            '0_4': '3',    // Harga vs Battery
            '1_2': '1',    // Processor vs RAM
            '1_3': '2',    // Processor vs Storage
            '1_4': '1/2',  // Processor vs Battery
            '2_3': '1',    // RAM vs Storage
            '2_4': '1/3',  // RAM vs Battery
            '3_4': '1/2'   // Storage vs Battery
        };
        
        // Uncomment untuk auto-fill contoh
        // for (const key in contohLaptop) {
        //     const input = document.getElementById(`perbandingan_${key}`);
        //     if (input) {
        //         input.value = contohLaptop[key];
        //     }
        // }
    });
    
    // Validasi input
    document.querySelector('form').addEventListener('submit', function(e) {
        let isValid = true;
        const inputs = document.querySelectorAll('input[name^="perbandingan["]');
        
        inputs.forEach(input => {
            if (!input.value) {
                input.classList.add('border-red-300');
                isValid = false;
            } else {
                // Validasi format
                const value = input.value;
                const validFormat = /^([1-9]|1\/[2-9]|[2-9]\/[1-9]?)$/.test(value);
                if (!validFormat) {
                    input.classList.add('border-red-300');
                    isValid = false;
                    alert(`Format tidak valid: ${value}\nGunakan angka 1-9 atau pecahan seperti 1/3, 1/5, dll.`);
                }
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('Silakan isi semua perbandingan dengan format yang benar.');
        }
    });
</script>
@endpush
@endsection