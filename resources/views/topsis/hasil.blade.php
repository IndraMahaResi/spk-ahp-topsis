@extends('layouts.app')

@section('title', 'Hasil Perhitungan TOPSIS')
@section('subtitle', 'Ranking alternatif berdasarkan metode TOPSIS')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Hasil Perhitungan TOPSIS</h2>
        <p class="text-gray-600">Ranking alternatif berdasarkan nilai preferensi</p>
    </div>
    
    <!-- Alert Success -->
    @if(session('success'))
    <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-check-circle text-green-400"></i>
            </div>
            <div class="ml-3">
                <p class="text-sm text-green-700">{{ session('success') }}</p>
            </div>
        </div>
    </div>
    @endif
    
    <!-- Ranking Table -->
    <div class="bg-white rounded-xl shadow mb-8 overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800">Hasil Ranking</h3>
                <span class="text-sm text-gray-600">{{ count($ranking) }} alternatif</span>
            </div>
        </div>
        
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full border border-gray-300">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium text-gray-700 border">Ranking</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-700 border">Alternatif</th>
                            <th class="px-4 py-3 text-center font-medium text-gray-700 border">D+</th>
                            <th class="px-4 py-3 text-center font-medium text-gray-700 border">D-</th>
                            <th class="px-4 py-3 text-center font-medium text-gray-700 border">Nilai Preferensi</th>
                            <th class="px-4 py-3 text-center font-medium text-gray-700 border">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ranking as $altId => $data)
                        <tr class="hover:bg-gray-50 {{ $loop->first ? 'bg-green-50' : '' }}">
                            <td class="px-4 py-3 border text-center">
                                @php
                                    // Tentukan class berdasarkan ranking
                                    if ($data['ranking'] == 1) {
                                        $rankingClass = 'bg-green-500 text-white';
                                    } elseif ($data['ranking'] <= 3) {
                                        $rankingClass = 'bg-blue-500 text-white';
                                    } else {
                                        $rankingClass = 'bg-gray-200 text-gray-700';
                                    }
                                    
                                    // Tentukan class untuk nilai preferensi
                                    if ($data['ranking'] == 1) {
                                        $prefClass = 'bg-gradient-to-r from-green-500 to-green-600 text-white';
                                    } elseif ($data['ranking'] <= 3) {
                                        $prefClass = 'bg-gradient-to-r from-blue-500 to-blue-600 text-white';
                                    } else {
                                        $prefClass = 'bg-gray-100 text-gray-800';
                                    }
                                    
                                    // Tentukan status
                                    if ($data['ranking'] == 1) {
                                        $status = 'TERBAIK';
                                        $statusClass = 'bg-gradient-to-r from-green-100 to-green-200 text-green-800';
                                        $statusIcon = 'fa-trophy';
                                    } elseif ($data['ranking'] <= 3) {
                                        $status = 'REKOMENDASI';
                                        $statusClass = 'bg-blue-100 text-blue-800';
                                        $statusIcon = 'fa-medal';
                                    } else {
                                        $status = 'ALTERNATIF';
                                        $statusClass = 'bg-gray-100 text-gray-800';
                                        $statusIcon = 'fa-list-ol';
                                    }
                                @endphp
                                
                                <div class="inline-flex items-center justify-center w-8 h-8 rounded-full {{ $rankingClass }}">
                                    <span class="font-bold">{{ $data['ranking'] }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 border">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                                            <span class="text-blue-600 font-bold">{{ $data['alternatif']->kode }}</span>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <div class="font-medium text-gray-900">{{ $data['alternatif']->nama }}</div>
                                        <div class="text-xs text-gray-500">Alternatif {{ $data['ranking'] }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 border text-center">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                    {{ number_format($data['d_plus'], 4) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 border text-center">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                    {{ number_format($data['d_min'], 4) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 border text-center">
                                <span class="inline-flex items-center px-3 py-1 rounded-lg text-sm font-bold {{ $prefClass }}">
                                    {{ number_format($data['preferensi'], 4) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 border text-center">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $statusClass }}">
                                    <i class="fas {{ $statusIcon }} mr-1"></i> {{ $status }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Rekomendasi -->
            @if(count($ranking) > 0)
            <div class="mt-6 p-4 bg-gradient-to-r from-green-50 to-blue-50 border border-green-200 rounded-lg">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center">
                            <i class="fas fa-trophy text-green-600 text-xl"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h4 class="text-lg font-semibold text-gray-800">Rekomendasi Terbaik</h4>
                        @php
                            $best = reset($ranking);
                        @endphp
                        <p class="text-gray-700 mt-1">
                            <span class="font-bold text-green-600">{{ $best['alternatif']->nama }}</span> 
                            adalah alternatif terbaik dengan nilai preferensi 
                            <span class="font-bold">{{ number_format($best['preferensi'] * 100, 2) }}%</span>
                        </p>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
    
    <!-- Detail Perhitungan (Optional - bisa di-toggle) -->
    <div x-data="{ showDetails: false }" class="mb-8">
        <button @click="showDetails = !showDetails" 
                class="w-full flex items-center justify-between px-6 py-3 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
            <span class="font-medium text-gray-800">Lihat Detail Perhitungan</span>
            <i class="fas" :class="showDetails ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
        </button>
        
        <div x-show="showDetails" x-transition class="mt-4 space-y-6">
            <!-- Matriks Awal -->
            <div class="bg-white rounded-xl shadow">
                <div class="px-6 py-4 bg-gray-50 border-b">
                    <h4 class="text-md font-semibold text-gray-800">Matriks Keputusan Awal</h4>
                </div>
                <div class="p-6 overflow-x-auto">
                    <table class="min-w-full border border-gray-300">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="px-4 py-2 text-left font-medium text-gray-700 border">Alternatif</th>
                                @foreach($kriteria as $k)
                                <th class="px-4 py-2 text-center font-medium text-gray-700 border">
                                    {{ $k->nama }}<br>
                                    <span class="text-xs text-gray-500">({{ $k->jenis }})</span>
                                </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($alternatif as $alt)
                            <tr>
                                <td class="px-4 py-2 border font-medium">{{ $alt->nama }}</td>
                                @foreach($kriteria as $krit)
                                <td class="px-4 py-2 border text-center">
                                    {{ $nilaiMatrix[$alt->id][$krit->id] ?? 0 }}
                                </td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Solusi Ideal -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white rounded-xl shadow">
                    <div class="px-6 py-4 bg-green-50 border-b">
                        <h4 class="text-md font-semibold text-gray-800">Solusi Ideal Positif (A+)</h4>
                    </div>
                    <div class="p-6">
                        <div class="space-y-2">
                            @foreach($kriteria as $krit)
                            <div class="flex justify-between items-center">
                                <span class="text-sm font-medium text-gray-700">{{ $krit->nama }}</span>
                                <span class="px-3 py-1 bg-green-100 text-green-800 rounded text-sm font-bold">
                                    {{ number_format($Aplus[$krit->id] ?? 0, 4) }}
                                </span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl shadow">
                    <div class="px-6 py-4 bg-red-50 border-b">
                        <h4 class="text-md font-semibold text-gray-800">Solusi Ideal Negatif (A-)</h4>
                    </div>
                    <div class="p-6">
                        <div class="space-y-2">
                            @foreach($kriteria as $krit)
                            <div class="flex justify-between items-center">
                                <span class="text-sm font-medium text-gray-700">{{ $krit->nama }}</span>
                                <span class="px-3 py-1 bg-red-100 text-red-800 rounded text-sm font-bold">
                                    {{ number_format($Amin[$krit->id] ?? 0, 4) }}
                                </span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Action Buttons -->
    <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
        <div class="text-sm text-gray-600">
            <i class="fas fa-info-circle mr-1"></i>
            Perhitungan selesai pada {{ now()->format('d M Y H:i') }}
        </div>
        
        <div class="flex space-x-3">
            <a href="{{ route('topsis.index') }}" 
               class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                <i class="fas fa-edit mr-2"></i>
                Edit Nilai
            </a>
            
            <a href="{{ route('topsis.hasil') }}" 
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                <i class="fas fa-file-alt mr-2"></i>
                Lihat Laporan Lengkap
            </a>
            
            <button onclick="window.print()" 
                    class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                <i class="fas fa-print mr-2"></i>
                Cetak Hasil
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Animation for ranking
    document.addEventListener('DOMContentLoaded', function() {
        const rankingRows = document.querySelectorAll('tbody tr');
        rankingRows.forEach((row, index) => {
            row.style.opacity = '0';
            row.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                row.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                row.style.opacity = '1';
                row.style.transform = 'translateY(0)';
            }, index * 100);
        });
    });
</script>
@endpush
@endsection