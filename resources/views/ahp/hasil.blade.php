@extends('layouts.app')

@section('title', 'Hasil Perhitungan AHP')
@section('subtitle', 'Bobot kriteria berdasarkan perbandingan berpasangan')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Hasil Perhitungan AHP</h2>
        <p class="text-gray-600">Bobot kriteria yang dihasilkan dari perbandingan berpasangan</p>
    </div>
    
    <!-- Konsistensi Check -->
    @if(isset($CR) && $CR <= 0.1)
    <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-check-circle text-green-400"></i>
            </div>
            <div class="ml-3">
                <p class="text-sm text-green-700">
                    <strong>Konsistensi DITERIMA!</strong> 
                    CR = {{ number_format($CR, 4) }} ≤ 0.10
                </p>
            </div>
        </div>
    </div>
    @elseif(isset($CR))
    <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-exclamation-triangle text-red-400"></i>
            </div>
            <div class="ml-3">
                <p class="text-sm text-red-700">
                    <strong>Konsistensi DITOLAK!</strong> 
                    CR = {{ number_format($CR, 4) }} > 0.10
                </p>
                <p class="text-sm text-red-600 mt-1">
                    Silakan perbaiki perbandingan berpasangan untuk mendapatkan konsistensi yang lebih baik.
                </p>
            </div>
        </div>
    </div>
    @endif
    
    <!-- Statistik -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center">
                        <i class="fas fa-calculator text-blue-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">λ max</p>
                    <p class="text-2xl font-bold text-gray-900">
                        {{ isset($lambdaMax) ? number_format($lambdaMax, 4) : 'N/A' }}
                    </p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 rounded-full bg-yellow-100 flex items-center justify-center">
                        <i class="fas fa-balance-scale text-yellow-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">CI</p>
                    <p class="text-2xl font-bold text-gray-900">
                        {{ isset($CI) ? number_format($CI, 4) : 'N/A' }}
                    </p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 rounded-full {{ isset($CR) && $CR <= 0.1 ? 'bg-green-100' : 'bg-red-100' }} flex items-center justify-center">
                        <i class="fas fa-chart-line {{ isset($CR) && $CR <= 0.1 ? 'text-green-600' : 'text-red-600' }}"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">CR</p>
                    <p class="text-2xl font-bold {{ isset($CR) && $CR <= 0.1 ? 'text-green-600' : 'text-red-600' }}">
                        {{ isset($CR) ? number_format($CR, 4) : 'N/A' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Matriks Perbandingan -->
    <div class="bg-white rounded-xl shadow mb-8 overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b">
            <h3 class="text-lg font-semibold text-gray-800">Matriks Perbandingan Berpasangan</h3>
        </div>
        <div class="p-6">
            @if(isset($matriks) && count($matriks) > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full border border-gray-300">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium text-gray-700 border">Kriteria</th>
                            @foreach($kriteria as $k)
                            <th class="px-4 py-3 text-center font-medium text-gray-700 border bg-blue-50">
                                {{ $k->nama }}<br>
                                <span class="text-xs font-normal text-gray-500">{{ $k->kode }}</span>
                            </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kriteria as $i => $k1)
                        <tr>
                            <td class="px-4 py-3 font-medium text-gray-900 border bg-blue-50">
                                {{ $k1->nama }}<br>
                                <span class="text-xs font-normal text-gray-500">{{ $k1->kode }}</span>
                            </td>
                            @foreach($kriteria as $j => $k2)
                            <td class="px-4 py-3 border text-center">
                                @if(isset($matriks[$i][$j]))
                                    {{ number_format($matriks[$i][$j], 3) }}
                                @else
                                    1.000
                                @endif
                            </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-exclamation-circle text-3xl mb-3"></i>
                <p>Data matriks tidak tersedia</p>
            </div>
            @endif
        </div>
    </div>
    
    <!-- Hasil Bobot -->
    <div class="bg-white rounded-xl shadow mb-8 overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b">
            <h3 class="text-lg font-semibold text-gray-800">Hasil Bobot Kriteria</h3>
        </div>
        <div class="p-6">
            @if(isset($eigenvector) && count($eigenvector) > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full border border-gray-300">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium text-gray-700 border">No</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-700 border">Kode</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-700 border">Kriteria</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-700 border">Jenis</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-700 border">Bobot (Eigenvector)</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-700 border">Persentase</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kriteria as $i => $k)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 border">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3 border">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ $k->kode }}
                                </span>
                            </td>
                            <td class="px-4 py-3 border font-medium">{{ $k->nama }}</td>
                            <td class="px-4 py-3 border">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $k->jenis == 'benefit' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $k->jenis }}
                                </span>
                            </td>
                            <td class="px-4 py-3 border">
                                @if(isset($eigenvector[$i]))
                                    {{ number_format($eigenvector[$i], 4) }}
                                @else
                                    {{ number_format($k->bobot, 4) }}
                                @endif
                            </td>
                            <td class="px-4 py-3 border font-bold text-blue-600">
                                @php
                                    $bobot = isset($eigenvector[$i]) ? $eigenvector[$i] : ($k->bobot ?? 0);
                                    $persentase = $bobot * 100;
                                @endphp
                                {{ number_format($persentase, 2) }}%
                            </td>
                        </tr>
                        @endforeach
                        <tr class="bg-gray-50">
                            <td colspan="4" class="px-4 py-3 border font-bold text-right">Total:</td>
                            <td class="px-4 py-3 border font-bold">
                                @php
                                    $totalBobot = 0;
                                    foreach($kriteria as $i => $k) {
                                        $bobot = isset($eigenvector[$i]) ? $eigenvector[$i] : ($k->bobot ?? 0);
                                        $totalBobot += $bobot;
                                    }
                                @endphp
                                {{ number_format($totalBobot, 4) }}
                            </td>
                            <td class="px-4 py-3 border font-bold">100.00%</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <!-- Chart -->
            <div class="mt-6">
                <h4 class="text-lg font-medium text-gray-800 mb-4">Visualisasi Bobot Kriteria</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Bar Chart -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="space-y-3">
                            @foreach($kriteria as $i => $k)
                            @php
                                $bobot = isset($eigenvector[$i]) ? $eigenvector[$i] : ($k->bobot ?? 0);
                                $width = $bobot * 100;
                                $colors = ['bg-blue-500', 'bg-green-500', 'bg-yellow-500', 'bg-purple-500', 'bg-pink-500'];
                                $color = $colors[$i % count($colors)] ?? 'bg-gray-500';
                            @endphp
                            <div>
                                <div class="flex justify-between text-sm mb-1">
                                    <span class="font-medium">{{ $k->nama }}</span>
                                    <span>{{ number_format($width, 1) }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="{{ $color }} h-2 rounded-full" style="width: {{ $width }}%"></div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- Pie Chart Info -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h5 class="font-medium text-gray-800 mb-3">Distribusi Bobot</h5>
                        <div class="space-y-2">
                            @foreach($kriteria as $i => $k)
                            @php
                                $bobot = isset($eigenvector[$i]) ? $eigenvector[$i] : ($k->bobot ?? 0);
                                $persentase = $bobot * 100;
                                $colors = ['bg-blue-100', 'bg-green-100', 'bg-yellow-100', 'bg-purple-100', 'bg-pink-100'];
                                $textColors = ['text-blue-800', 'text-green-800', 'text-yellow-800', 'text-purple-800', 'text-pink-800'];
                                $color = $colors[$i % count($colors)] ?? 'bg-gray-100';
                                $textColor = $textColors[$i % count($textColors)] ?? 'text-gray-800';
                            @endphp
                            <div class="flex items-center justify-between p-2 {{ $color }} rounded">
                                <div class="flex items-center">
                                    <div class="w-3 h-3 rounded-full {{ str_replace('100', '500', $color) }} mr-2"></div>
                                    <span class="text-sm font-medium {{ $textColor }}">{{ $k->nama }}</span>
                                </div>
                                <span class="text-sm font-bold">{{ number_format($persentase, 1) }}%</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @else
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-calculator text-3xl mb-3"></i>
                <p>Data bobot tidak tersedia</p>
                <p class="text-sm mt-2">Silakan lakukan perhitungan AHP terlebih dahulu</p>
            </div>
            @endif
        </div>
    </div>
    
    <!-- Normalisasi Matriks -->
    @if(isset($normalisasi) && count($normalisasi) > 0)
    <div class="bg-white rounded-xl shadow mb-8 overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b">
            <h3 class="text-lg font-semibold text-gray-800">Matriks Normalisasi</h3>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full border border-gray-300">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium text-gray-700 border">Kriteria</th>
                            @foreach($kriteria as $k)
                            <th class="px-4 py-3 text-center font-medium text-gray-700 border bg-green-50">
                                {{ $k->nama }}<br>
                                <span class="text-xs font-normal text-gray-500">{{ $k->kode }}</span>
                            </th>
                            @endforeach
                            <th class="px-4 py-3 text-center font-medium text-gray-700 border bg-blue-50">
                                Rata-rata<br>
                                (Eigenvector)
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kriteria as $i => $k1)
                        <tr>
                            <td class="px-4 py-3 font-medium text-gray-900 border bg-green-50">
                                {{ $k1->nama }}<br>
                                <span class="text-xs font-normal text-gray-500">{{ $k1->kode }}</span>
                            </td>
                            @foreach($kriteria as $j => $k2)
                            <td class="px-4 py-3 border text-center">
                                @if(isset($normalisasi[$i][$j]))
                                    {{ number_format($normalisasi[$i][$j], 4) }}
                                @else
                                    0.0000
                                @endif
                            </td>
                            @endforeach
                            <td class="px-4 py-3 border text-center font-bold bg-blue-50 text-blue-600">
                                @if(isset($eigenvector[$i]))
                                    {{ number_format($eigenvector[$i], 4) }}
                                @else
                                    0.0000
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
    
    <!-- Action Buttons -->
    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mt-8">
        <div class="text-sm text-gray-600">
            @if(isset($CR) && $CR <= 0.1)
            <span class="inline-flex items-center text-green-600">
                <i class="fas fa-check-circle mr-1"></i>
                Konsistensi diterima (CR ≤ 0.1)
            </span>
            @elseif(isset($CR))
            <span class="inline-flex items-center text-red-600">
                <i class="fas fa-exclamation-triangle mr-1"></i>
                Perbaiki konsistensi (CR > 0.1)
            </span>
            @endif
        </div>
        
        <div class="flex space-x-3">
            <a href="{{ route('ahp.index') }}" 
               class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali ke Perbandingan
            </a>
            
            @if(isset($CR) && $CR <= 0.1)
            <a href="{{ route('topsis.index') }}" 
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                <i class="fas fa-arrow-right mr-2"></i>
                Lanjut ke TOPSIS
            </a>
            @else
            <a href="{{ route('ahp.index') }}" 
               class="inline-flex items-center px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700">
                <i class="fas fa-redo mr-2"></i>
                Perbaiki Perbandingan
            </a>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Animate progress bars
    document.addEventListener('DOMContentLoaded', function() {
        const progressBars = document.querySelectorAll('.h-2.rounded-full div');
        progressBars.forEach(bar => {
            const originalWidth = bar.style.width;
            bar.style.width = '0%';
            setTimeout(() => {
                bar.style.transition = 'width 1s ease-in-out';
                bar.style.width = originalWidth;
            }, 300);
        });
    });
</script>
@endpush
@endsection