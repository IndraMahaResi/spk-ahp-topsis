@extends('layouts.app')

@section('title', 'Input Nilai Alternatif')
@section('subtitle', 'Berikan nilai alternatif untuk setiap kriteria')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Input Nilai TOPSIS</h2>
                <p class="text-gray-600">Berikan nilai untuk setiap alternatif berdasarkan kriteria yang telah ditentukan</p>
            </div>
            
            <div class="flex items-center space-x-2">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                    <i class="fas fa-info-circle mr-1"></i>
                    Skala: 1-10
                </span>
            </div>
        </div>
    </div>

    @if($kriteria->isEmpty() || $alternatif->isEmpty())
    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-exclamation-triangle text-yellow-400"></i>
            </div>
            <div class="ml-3">
                <p class="text-sm text-yellow-700">
                    <strong>Data belum lengkap!</strong> Pastikan kriteria dan alternatif sudah ditambahkan.
                    <a href="{{ route('kriteria.index') }}" class="font-medium underline text-yellow-700 hover:text-yellow-600">
                        Tambah kriteria
                    </a> atau 
                    <a href="{{ route('alternatif.index') }}" class="font-medium underline text-yellow-700 hover:text-yellow-600">
                        tambah alternatif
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
                <h4 class="text-sm font-medium text-blue-800">Petunjuk Pengisian</h4>
                <ul class="mt-2 text-sm text-blue-700 list-disc list-inside space-y-1">
                    <li>Isi nilai untuk setiap alternatif pada semua kriteria</li>
                    <li>Gunakan skala <strong>1-10</strong> (1 = terendah, 10 = tertinggi)</li>
                    <li><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">Benefit</span>: Semakin besar nilai semakin baik</li>
                    <li><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">Cost</span>: Semakin kecil nilai semakin baik</li>
                    <li>Pastikan semua field terisi sebelum menghitung TOPSIS</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Info Kriteria -->
    <div class="bg-white rounded-xl shadow mb-6">
        <div class="px-6 py-4 border-b">
            <h3 class="text-lg font-semibold text-gray-800">Informasi Kriteria</h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-{{ min($kriteria->count(), 5) }} gap-4">
                @foreach($kriteria as $k)
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 text-blue-800 font-bold mr-2">
                                {{ $k->kode }}
                            </span>
                            <span class="font-medium text-gray-800">{{ $k->nama }}</span>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $k->jenis == 'benefit' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $k->jenis }}
                        </span>
                    </div>
                    <div class="text-sm text-gray-600 mt-2">
                        <div class="flex justify-between mb-1">
                            <span>Bobot:</span>
                            <span class="font-semibold text-blue-600">{{ number_format($k->bobot, 3) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Persentase:</span>
                            <span class="font-semibold">{{ number_format($k->bobot * 100, 1) }}%</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Form Input Nilai -->
    <form method="POST" action="{{ route('topsis.store') }}">
        @csrf
        
        <div class="bg-white rounded-xl shadow mb-6 overflow-hidden">
            <div class="px-6 py-4 bg-gray-50 border-b">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-800">Matriks Nilai Alternatif</h3>
                    <span class="text-sm text-gray-600">
                        {{ $alternatif->count() }} alternatif × {{ $kriteria->count() }} kriteria
                    </span>
                </div>
            </div>
            
            <div class="p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-300">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="px-4 py-3 text-left font-medium text-gray-700 border w-48">
                                    Alternatif
                                </th>
                                @foreach($kriteria as $k)
                                <th class="px-4 py-3 text-center font-medium text-gray-700 border">
                                    <div class="flex flex-col items-center">
                                        <span class="font-medium">{{ $k->nama }}</span>
                                        <div class="flex items-center space-x-1 mt-1">
                                            <span class="text-xs px-2 py-0.5 rounded {{ $k->jenis == 'benefit' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ $k->jenis }}
                                            </span>
                                            <span class="text-xs text-gray-500">({{ $k->kode }})</span>
                                        </div>
                                        <div class="text-xs text-blue-600 mt-1 font-medium">
                                            {{ number_format($k->bobot, 3) }}
                                        </div>
                                    </div>
                                </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($alternatif as $alt)
                            <tr class="hover:bg-gray-50 {{ $loop->even ? 'bg-gray-50' : '' }}">
                                <td class="px-4 py-3 border">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0">
                                            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                                                <span class="text-blue-600 font-bold">{{ $alt->kode }}</span>
                                            </div>
                                        </div>
                                        <div class="ml-3">
                                            <div class="font-medium text-gray-900">{{ $alt->nama }}</div>
                                            <div class="text-xs text-gray-500">Alternatif {{ $loop->iteration }}</div>
                                        </div>
                                    </div>
                                </td>
                                
                                @foreach($kriteria as $krit)
                                <td class="px-4 py-3 border">
                                    <div class="flex flex-col items-center">
                                        <div class="relative w-24">
                                            <input type="number" 
                                                   step="0.1"
                                                   min="0"
                                                   max="10"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-center focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                                   name="nilai[{{ $alt->id }}][{{ $krit->id }}]"
                                                   value="{{ $nilaiMatrix[$alt->id][$krit->id] ?? '' }}"
                                                   placeholder="0-10"
                                                   required>
                                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                                <span class="text-gray-400 text-sm">/10</span>
                                            </div>
                                        </div>
                                        @if($krit->jenis == 'benefit')
                                        <div class="text-xs text-green-600 mt-1 flex items-center">
                                            <i class="fas fa-arrow-up mr-1 text-xs"></i> Benefit
                                        </div>
                                        @else
                                        <div class="text-xs text-red-600 mt-1 flex items-center">
                                            <i class="fas fa-arrow-down mr-1 text-xs"></i> Cost
                                        </div>
                                        @endif
                                    </div>
                                </td>
                                @endforeach
                            </tr>
                            @endforeach
                            
                            <!-- Rata-rata atau Contoh -->
                            <tr class="bg-blue-50">
                                <td class="px-4 py-3 border font-medium text-gray-700">
                                    <div class="flex items-center">
                                        <i class="fas fa-lightbulb text-blue-500 mr-2"></i>
                                        <span>Contoh Skala</span>
                                    </div>
                                </td>
                                @foreach($kriteria as $krit)
                                <td class="px-4 py-3 border text-center">
                                    @if($krit->kode == 'C1')
                                        <div class="text-xs text-gray-600">1=mahal, 10=murah</div>
                                    @elseif($krit->kode == 'C2')
                                        <div class="text-xs text-gray-600">1=rendah, 10=tinggi</div>
                                    @elseif($krit->kode == 'C3')
                                        <div class="text-xs text-gray-600">1=4GB, 10=32GB</div>
                                    @elseif($krit->kode == 'C4')
                                        <div class="text-xs text-gray-600">1=256GB, 10=2TB</div>
                                    @elseif($krit->kode == 'C5')
                                        <div class="text-xs text-gray-600">1=4 jam, 10=15 jam</div>
                                    @else
                                        <div class="text-xs text-gray-600">1-10</div>
                                    @endif
                                </td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <!-- Tips untuk Studi Kasus Laptop -->
                <div class="mt-6 bg-gray-50 border border-gray-200 rounded-lg p-4">
                    <h4 class="text-sm font-medium text-gray-800 mb-3">Contoh Nilai untuk Studi Kasus Laptop:</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 text-sm">
                        <div class="bg-white p-3 rounded border">
                            <div class="font-medium text-gray-700 mb-1">ASUS Vivobook 15</div>
                            <div class="text-gray-600 text-xs">Harga:7, Proc:6, RAM:7, Storage:7, Battery:8</div>
                        </div>
                        <div class="bg-white p-3 rounded border">
                            <div class="font-medium text-gray-700 mb-1">Lenovo IdeaPad 3</div>
                            <div class="text-gray-600 text-xs">Harga:9, Proc:4, RAM:4, Storage:5, Battery:6</div>
                        </div>
                        <div class="bg-white p-3 rounded border">
                            <div class="font-medium text-gray-700 mb-1">Acer Swift 3</div>
                            <div class="text-gray-600 text-xs">Harga:4, Proc:8, RAM:9, Storage:9, Battery:10</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Tombol Aksi -->
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
            <div class="text-sm text-gray-600">
                Total nilai yang perlu diisi: 
                <span class="font-bold">{{ $alternatif->count() * $kriteria->count() }}</span>
            </div>
            
            <div class="flex space-x-3">
                <a href="{{ route('ahp.hitung') }}" 
                   class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali ke AHP
                </a>
                
                <button type="reset" 
                        class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                    <i class="fas fa-redo mr-2"></i>
                    Reset Form
                </button>
                
                <button type="submit" 
                        class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    <i class="fas fa-calculator mr-2"></i>
                    Simpan & Hitung TOPSIS
                </button>
            </div>
        </div>
    </form>

    <!-- Quick Fill Options -->
    <div class="mt-6 bg-white rounded-xl shadow">
        <div class="px-6 py-4 border-b">
            <h3 class="text-lg font-semibold text-gray-800">Isi Cepat (Opsional)</h3>
        </div>
        <div class="p-6">
            <p class="text-sm text-gray-600 mb-4">Klik untuk mengisi nilai contoh studi kasus laptop:</p>
            <div class="flex flex-wrap gap-2">
                <button type="button" 
                        onclick="fillLaptopExample('basic')"
                        class="inline-flex items-center px-3 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm">
                    <i class="fas fa-laptop mr-2"></i>
                    Laptop Entry Level
                </button>
                <button type="button" 
                        onclick="fillLaptopExample('mid')"
                        class="inline-flex items-center px-3 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm">
                    <i class="fas fa-laptop-code mr-2"></i>
                    Laptop Mid Range
                </button>
                <button type="button" 
                        onclick="fillLaptopExample('high')"
                        class="inline-flex items-center px-3 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm">
                    <i class="fas fa-laptop-medical mr-2"></i>
                    Laptop High End
                </button>
                <button type="button" 
                        onclick="fillLaptopExample('full')"
                        class="inline-flex items-center px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm">
                    <i class="fas fa-rocket mr-2"></i>
                    Studi Kasus Lengkap
                </button>
            </div>
            <div class="mt-4 text-xs text-gray-500">
                <i class="fas fa-info-circle mr-1"></i>
                Fitur ini hanya untuk contoh. Pastikan data sesuai kebutuhan.
            </div>
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
    // Validasi input
    document.querySelectorAll('input[type="number"]').forEach(input => {
        input.addEventListener('input', function() {
            const value = parseFloat(this.value);
            if (value < 0) this.value = 0;
            if (value > 10) this.value = 10;
        });
        
        input.addEventListener('blur', function() {
            if (this.value === '') {
                this.classList.add('border-red-300');
            } else {
                this.classList.remove('border-red-300');
            }
        });
    });
    
    // Form validation
    document.querySelector('form').addEventListener('submit', function(e) {
        let allFilled = true;
        const inputs = document.querySelectorAll('input[type="number"]');
        
        inputs.forEach(input => {
            if (!input.value) {
                input.classList.add('border-red-300', 'ring-2', 'ring-red-200');
                allFilled = false;
            }
        });
        
        if (!allFilled) {
            e.preventDefault();
            alert('Harap isi semua nilai sebelum melanjutkan!');
            return false;
        }
        
        return true;
    });
    
    // Fungsi untuk mengisi contoh
    function fillLaptopExample(type) {
        const contohData = {
            'basic': {
                // Laptop entry level
                'Harga': 9,
                'Processor': 4,
                'RAM': 4,
                'Storage': 5,
                'Battery Life': 6
            },
            'mid': {
                // Laptop mid range
                'Harga': 7,
                'Processor': 6,
                'RAM': 7,
                'Storage': 7,
                'Battery Life': 8
            },
            'high': {
                // Laptop high end
                'Harga': 4,
                'Processor': 8,
                'RAM': 9,
                'Storage': 9,
                'Battery Life': 10
            },
            'full': {
                // Studi kasus lengkap (semua 7 laptop)
                'A1': { // ASUS Vivobook 15
                    'Harga': 7,
                    'Processor': 6,
                    'RAM': 7,
                    'Storage': 7,
                    'Battery Life': 8
                },
                'A2': { // Lenovo IdeaPad 3
                    'Harga': 9,
                    'Processor': 4,
                    'RAM': 4,
                    'Storage': 5,
                    'Battery Life': 6
                },
                'A3': { // Acer Swift 3
                    'Harga': 4,
                    'Processor': 8,
                    'RAM': 9,
                    'Storage': 9,
                    'Battery Life': 10
                },
                'A4': { // Dell Inspiron 14
                    'Harga': 6,
                    'Processor': 6,
                    'RAM': 7,
                    'Storage': 7,
                    'Battery Life': 7
                },
                'A5': { // HP Pavilion 15
                    'Harga': 8,
                    'Processor': 6,
                    'RAM': 7,
                    'Storage': 5,
                    'Battery Life': 5
                },
                'A6': { // Apple MacBook Air M1
                    'Harga': 3,
                    'Processor': 9,
                    'RAM': 7,
                    'Storage': 5,
                    'Battery Life': 10
                },
                'A7': { // MSI Modern 14
                    'Harga': 5,
                    'Processor': 6,
                    'RAM': 7,
                    'Storage': 7,
                    'Battery Life': 9
                }
            }
        };
        
        if (type === 'full') {
            // Isi semua laptop (studi kasus lengkap)
            const kodeLaptop = {
                'A1': 'ASUS Vivobook 15',
                'A2': 'Lenovo IdeaPad 3',
                'A3': 'Acer Swift 3',
                'A4': 'Dell Inspiron 14',
                'A5': 'HP Pavilion 15',
                'A6': 'Apple MacBook Air M1',
                'A7': 'MSI Modern 14'
            };
            
            // Cari input berdasarkan nama laptop
            document.querySelectorAll('td:first-child').forEach(td => {
                const laptopName = td.querySelector('.font-medium')?.textContent;
                if (laptopName) {
                    const kode = Object.keys(kodeLaptop).find(key => kodeLaptop[key] === laptopName);
                    if (kode && contohData.full[kode]) {
                        const row = td.parentElement;
                        const inputs = row.querySelectorAll('input[type="number"]');
                        
                        // Dapatkan urutan kriteria
                        const kriteriaHeaders = [];
                        document.querySelectorAll('thead th:not(:first-child) .font-medium').forEach(th => {
                            kriteriaHeaders.push(th.textContent.trim());
                        });
                        
                        inputs.forEach((input, index) => {
                            const kriteriaName = kriteriaHeaders[index];
                            if (contohData.full[kode][kriteriaName] !== undefined) {
                                input.value = contohData.full[kode][kriteriaName];
                                input.classList.remove('border-red-300', 'ring-2', 'ring-red-200');
                            }
                        });
                    }
                }
            });
            
            alert('Data studi kasus laptop lengkap telah diisi!');
        } else {
            // Isi satu baris untuk contoh
            const inputs = document.querySelectorAll('tbody tr:first-child input[type="number"]');
            const kriteriaHeaders = [];
            
            document.querySelectorAll('thead th:not(:first-child) .font-medium').forEach(th => {
                kriteriaHeaders.push(th.textContent.trim());
            });
            
            inputs.forEach((input, index) => {
                const kriteriaName = kriteriaHeaders[index];
                if (contohData[type][kriteriaName] !== undefined) {
                    input.value = contohData[type][kriteriaName];
                    input.classList.remove('border-red-300', 'ring-2', 'ring-red-200');
                }
            });
            
            alert(`Contoh laptop ${type} range telah diisi pada baris pertama!`);
        }
    }
    
    // Auto-focus pada input pertama
    document.addEventListener('DOMContentLoaded', function() {
        const firstInput = document.querySelector('input[type="number"]');
        if (firstInput) {
            firstInput.focus();
        }
    });
</script>
@endpush
@endsection