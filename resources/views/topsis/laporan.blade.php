@extends('layouts.app')

@section('title', 'Laporan Hasil SPK')
@section('subtitle', 'Laporan lengkap sistem pendukung keputusan')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="mb-6 print:hidden">
        <h2 class="text-2xl font-bold text-gray-800">Laporan Hasil SPK</h2>
        <p class="text-gray-600">Lengkap dengan analisis dan rekomendasi</p>
    </div>

    <!-- Print Header -->
    <div class="hidden print:block mb-8 text-center">
        <h1 class="text-2xl font-bold text-gray-900">LAPORAN SISTEM PENDUKUNG KEPUTUSAN</h1>
        <h2 class="text-xl text-gray-700 mt-2">Metode Hybrid AHP-TOPSIS</h2>
        <p class="text-gray-600 mt-2">Dicetak pada: {{ now()->format('d M Y H:i') }}</p>
    </div>

    <!-- Summary Card -->
    <div class="bg-white rounded-xl shadow p-6 mb-8 print:shadow-none print:border">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-800">Ringkasan Analisis</h3>
            <span class="text-sm text-gray-500">User: {{ Auth::user()->name }}</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-blue-50 p-4 rounded-lg">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-list-check text-blue-600 text-xl"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600">Kriteria</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $kriteria->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-green-50 p-4 rounded-lg">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-users text-green-600 text-xl"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600">Alternatif</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $alternatif->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-purple-50 p-4 rounded-lg">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-chart-line text-purple-600 text-xl"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600">Hasil</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $hasil->count() }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Hasil Ranking -->
    <div class="bg-white rounded-xl shadow p-6 mb-8 print:shadow-none print:border print:break-inside-avoid">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Hasil Ranking Alternatif</h3>

        @if($hasil->isEmpty())
        <div class="text-center py-8 text-gray-500">
            <i class="fas fa-exclamation-circle text-3xl mb-3"></i>
            <p>Belum ada hasil perhitungan</p>
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-300">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left font-medium text-gray-700 border">Ranking</th>
                        <th class="px-4 py-2 text-left font-medium text-gray-700 border">Kode</th>
                        <th class="px-4 py-2 text-left font-medium text-gray-700 border">Nama Alternatif</th>
                        <th class="px-4 py-2 text-center font-medium text-gray-700 border">D+</th>
                        <th class="px-4 py-2 text-center font-medium text-gray-700 border">D-</th>
                        <th class="px-4 py-2 text-center font-medium text-gray-700 border">Nilai Preferensi</th>
                        <th class="px-4 py-2 text-center font-medium text-gray-700 border">Persentase</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($hasil as $item)
                    @php
                    // Tentukan class berdasarkan ranking
                    if ($item->ranking == 1) {
                    $rowClass = 'bg-green-50';
                    $rankingClass = 'bg-green-500 text-white';
                    } else {
                    $rowClass = 'hover:bg-gray-50';
                    if ($item->ranking <= 3) {
                        $rankingClass='bg-blue-500 text-white' ;
                        } else {
                        $rankingClass='bg-gray-200 text-gray-700' ;
                        }
                        }
                        @endphp

                        <tr class="{{ $rowClass }}">
                        <td class="px-4 py-2 border text-center">
                            <div class="inline-flex items-center justify-center w-8 h-8 rounded-full {{ $rankingClass }}">
                                <span class="font-bold">{{ $item->ranking }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-2 border">
                            <span class="font-medium">{{ $item->alternatif->kode }}</span>
                        </td>
                        <td class="px-4 py-2 border font-medium">{{ $item->alternatif->nama }}</td>
                        <td class="px-4 py-2 border text-center">{{ number_format($item->d_plus, 4) }}</td>
                        <td class="px-4 py-2 border text-center">{{ number_format($item->d_min, 4) }}</td>
                        <td class="px-4 py-2 border text-center font-bold">{{ number_format($item->preferensi, 4) }}</td>
                        <td class="px-4 py-2 border text-center font-bold text-blue-600">
                            {{ number_format($item->preferensi * 100, 2) }}%
                        </td>
                        </tr>
                        @endforeach
                </tbody>
            </table>
        </div>

        <!-- Best Recommendation -->
        @php
        $best = $hasil->first();
        @endphp
        <div class="mt-6 p-4 bg-gradient-to-r from-green-50 to-blue-50 border border-green-200 rounded-lg print:border print:bg-white">
            <h4 class="text-md font-semibold text-gray-800 mb-2">Kesimpulan & Rekomendasi</h4>
            <p class="text-gray-700">
                Berdasarkan perhitungan menggunakan metode hybrid AHP-TOPSIS, alternatif terbaik adalah
                <strong class="text-green-600">{{ $best->alternatif->nama }}</strong> dengan nilai preferensi
                <strong>{{ number_format($best->preferensi * 100, 2) }}%</strong>. Alternatif ini direkomendasikan
                sebagai pilihan utama dalam pengambilan keputusan.
            </p>
        </div>
        @endif
    </div>

    <!-- Kriteria yang Digunakan -->
    <div class="bg-white rounded-xl shadow p-6 mb-8 print:shadow-none print:border print:break-inside-avoid">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Kriteria Penilaian</h3>

        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-300">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left font-medium text-gray-700 border">Kode</th>
                        <th class="px-4 py-2 text-left font-medium text-gray-700 border">Nama Kriteria</th>
                        <th class="px-4 py-2 text-center font-medium text-gray-700 border">Jenis</th>
                        <th class="px-4 py-2 text-center font-medium text-gray-700 border">Bobot AHP</th>
                        <th class="px-4 py-2 text-center font-medium text-gray-700 border">Persentase</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kriteria as $item)
                    <tr>
                        <td class="px-4 py-2 border font-medium">{{ $item->kode }}</td>
                        <td class="px-4 py-2 border">{{ $item->nama }}</td>
                        <td class="px-4 py-2 border text-center">
                            @php
                            if ($item->jenis == 'benefit') {
                            $jenisClass = 'bg-green-100 text-green-800';
                            } else {
                            $jenisClass = 'bg-red-100 text-red-800';
                            }
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $jenisClass }}">
                                {{ $item->jenis }}
                            </span>
                        </td>
                        <td class="px-4 py-2 border text-center">{{ number_format($item->bobot, 4) }}</td>
                        <td class="px-4 py-2 border text-center font-bold text-blue-600">
                            {{ number_format($item->bobot * 100, 2) }}%
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Analisis Metode -->
    <div class="bg-white rounded-xl shadow p-6 mb-8 print:shadow-none print:border print:break-inside-avoid">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Analisis Metode</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h4 class="font-medium text-gray-800 mb-2">AHP (Analytical Hierarchy Process)</h4>
                <p class="text-gray-600 text-sm">
                    Metode AHP digunakan untuk menentukan bobot kriteria melalui perbandingan berpasangan.
                    Bobot mencerminkan tingkat kepentingan relatif setiap kriteria dalam pengambilan keputusan.
                </p>
                <div class="mt-3 text-sm">
                    <div class="flex justify-between mb-1">
                        <span class="text-gray-600">Total Kriteria:</span>
                        <span class="font-medium">{{ $kriteria->count() }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Total Bobot:</span>
                        <span class="font-medium">1.0000</span>
                    </div>
                </div>
            </div>

            <div>
                <h4 class="font-medium text-gray-800 mb-2">TOPSIS (Technique for Order Preference by Similarity to Ideal Solution)</h4>
                <p class="text-gray-600 text-sm">
                    Metode TOPSIS digunakan untuk meranking alternatif berdasarkan kedekatan dengan solusi ideal positif
                    dan jarak dengan solusi ideal negatif. Nilai preferensi yang lebih tinggi menunjukkan alternatif yang lebih baik.
                </p>
                <div class="mt-3 text-sm">
                    <div class="flex justify-between mb-1">
                        <span class="text-gray-600">Total Alternatif:</span>
                        <span class="font-medium">{{ $alternatif->count() }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Waktu Analisis:</span>
                        <span class="font-medium">{{ now()->format('d M Y H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons (Non-print) -->
    <div class="print:hidden flex flex-col sm:flex-row justify-between items-center gap-4">
        <div class="text-sm text-gray-600">
            <i class="fas fa-file-alt mr-1"></i>
            Laporan SPK Hybrid AHP-TOPSIS
        </div>

        <div class="flex space-x-3">
            <a href="{{ route('dashboard') }}"
                class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                <i class="fas fa-home mr-2"></i>
                Dashboard
            </a>

            <!-- <button onclick="window.print()"
                class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                <i class="fas fa-print mr-2"></i>
                Cetak Laporan
            </button> -->

            <!-- TOMBOL BARU UNTUK CETAK PDF -->
            <a href="{{ route('topsis.export.pdf') }}"
                class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                <i class="fas fa-file-pdf mr-2"></i>
                Cetak Laporan PDF
            </a>

            <a href="{{ route('topsis.hitung') }}"
                class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                <i class="fas fa-redo mr-2"></i>
                Hitung Ulang
            </a>
        </div>
    </div>

    <!-- Print Footer -->
    <div class="hidden print:block mt-12 pt-8 border-t border-gray-300 text-center text-sm text-gray-500">
        <p>Sistem Pendukung Keputusan Hybrid AHP-TOPSIS</p>
        <p>Dibuat menggunakan Laravel Framework | © {{ date('Y') }}</p>
    </div>
</div>

@push('styles')
<style>
    @media print {
        .print\:break-inside-avoid {
            break-inside: avoid;
        }

        .print\:border {
            border: 1px solid #e5e7eb !important;
        }

        .print\:bg-white {
            background-color: white !important;
        }

        .print\:shadow-none {
            box-shadow: none !important;
        }
    }
</style>
@endpush
@endsection