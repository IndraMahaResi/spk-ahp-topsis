@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Sistem Pendukung Keputusan Hybrid AHP-TOPSIS')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-xl shadow-lg overflow-hidden">
        <div class="p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-blue-100">Total Kriteria</p>
                    <p class="text-3xl font-bold mt-2">{{ $totalKriteria }}</p>
                    <p class="text-sm text-blue-100 mt-1">Data kriteria penilaian</p>
                </div>
                <div class="w-12 h-12 rounded-full bg-blue-500 bg-opacity-20 flex items-center justify-center">
                    <i class="fas fa-list-check text-xl"></i>
                </div>
            </div>
            <a href="{{ route('kriteria.index') }}" class="inline-flex items-center text-blue-100 hover:text-white text-sm font-medium mt-4">
                Lihat detail <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
    
    <div class="bg-gradient-to-r from-blue-700 to-blue-800 text-white rounded-xl shadow-lg overflow-hidden">
        <div class="p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-blue-100">Total Alternatif</p>
                    <p class="text-3xl font-bold mt-2">{{ $totalAlternatif }}</p>
                    <p class="text-sm text-blue-100 mt-1">Opsi yang dinilai</p>
                </div>
                <div class="w-12 h-12 rounded-full bg-blue-500 bg-opacity-20 flex items-center justify-center">
                    <i class="fas fa-users text-xl"></i>
                </div>
            </div>
            <a href="{{ route('alternatif.index') }}" class="inline-flex items-center text-blue-100 hover:text-white text-sm font-medium mt-4">
                Lihat detail <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
    
    <div class="bg-gradient-to-r from-green-600 to-green-700 text-white rounded-xl shadow-lg overflow-hidden">
        <div class="p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-green-100">Total Hasil</p>
                    <p class="text-3xl font-bold mt-2">{{ $totalHasil }}</p>
                    <p class="text-sm text-green-100 mt-1">Perhitungan ranking</p>
                </div>
                <div class="w-12 h-12 rounded-full bg-green-500 bg-opacity-20 flex items-center justify-center">
                    <i class="fas fa-chart-bar text-xl"></i>
                </div>
            </div>
            <a href="{{ route('topsis.hasil') }}" class="inline-flex items-center text-green-100 hover:text-white text-sm font-medium mt-4">
                Lihat detail <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="mb-8">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4">
        <div>
            <h3 class="text-lg font-semibold text-gray-800">Aksi Cepat</h3>
            <p class="text-gray-600">Akses menu penting dengan satu klik</p>
        </div>
    </div>
    
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <a href="{{ route('kriteria.create') }}" 
           class="bg-white border border-gray-200 rounded-xl p-4 hover:shadow-md hover:border-blue-300 transition-all duration-200 group">
            <div class="flex flex-col items-center text-center">
                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mb-3 group-hover:bg-blue-200 transition-colors">
                    <i class="fas fa-plus-circle text-blue-600"></i>
                </div>
                <span class="text-sm font-medium text-gray-700">Tambah Kriteria</span>
            </div>
        </a>
        
        <a href="{{ route('alternatif.create') }}" 
           class="bg-white border border-gray-200 rounded-xl p-4 hover:shadow-md hover:border-green-300 transition-all duration-200 group">
            <div class="flex flex-col items-center text-center">
                <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center mb-3 group-hover:bg-green-200 transition-colors">
                    <i class="fas fa-user-plus text-green-600"></i>
                </div>
                <span class="text-sm font-medium text-gray-700">Tambah Alternatif</span>
            </div>
        </a>
        
        <a href="{{ route('ahp.index') }}" 
           class="bg-white border border-gray-200 rounded-xl p-4 hover:shadow-md hover:border-yellow-300 transition-all duration-200 group">
            <div class="flex flex-col items-center text-center">
                <div class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center mb-3 group-hover:bg-yellow-200 transition-colors">
                    <i class="fas fa-balance-scale text-yellow-600"></i>
                </div>
                <span class="text-sm font-medium text-gray-700">Hitung Bobot AHP</span>
            </div>
        </a>
        
        <a href="{{ route('topsis.index') }}" 
           class="bg-white border border-gray-200 rounded-xl p-4 hover:shadow-md hover:border-purple-300 transition-all duration-200 group">
            <div class="flex flex-col items-center text-center">
                <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center mb-3 group-hover:bg-purple-200 transition-colors">
                    <i class="fas fa-calculator text-purple-600"></i>
                </div>
                <span class="text-sm font-medium text-gray-700">Hitung TOPSIS</span>
            </div>
        </a>
    </div>
</div>

<!-- User Guide -->
<div class="bg-white rounded-xl shadow mb-8 overflow-hidden">
    <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
        <h5 class="text-lg font-semibold text-white">Petunjuk Penggunaan Sistem</h5>
    </div>
    <div class="p-6">
        <div class="space-y-4">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <span class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-sm">1</span>
                </div>
                <div class="ml-4">
                    <h6 class="font-semibold text-gray-800">Kriteria</h6>
                    <p class="text-gray-600 text-sm mt-1">Tambahkan kriteria yang akan digunakan dalam penilaian. Tentukan jenis (benefit/cost) untuk perhitungan TOPSIS.</p>
                </div>
            </div>
            
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <span class="w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center font-bold text-sm">2</span>
                </div>
                <div class="ml-4">
                    <h6 class="font-semibold text-gray-800">Alternatif</h6>
                    <p class="text-gray-600 text-sm mt-1">Tambahkan alternatif yang akan dinilai. Alternatif adalah opsi-opsi yang akan dibandingkan berdasarkan kriteria.</p>
                </div>
            </div>
            
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <span class="w-8 h-8 rounded-full bg-yellow-100 text-yellow-600 flex items-center justify-center font-bold text-sm">3</span>
                </div>
                <div class="ml-4">
                    <h6 class="font-semibold text-gray-800">AHP (Analytical Hierarchy Process)</h6>
                    <p class="text-gray-600 text-sm mt-1">Tentukan bobot kriteria dengan metode AHP melalui perbandingan berpasangan. Pastikan CR ≤ 0.1 untuk konsistensi.</p>
                </div>
            </div>
            
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <span class="w-8 h-8 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center font-bold text-sm">4</span>
                </div>
                <div class="ml-4">
                    <h6 class="font-semibold text-gray-800">TOPSIS (Technique for Order Preference by Similarity to Ideal Solution)</h6>
                    <p class="text-gray-600 text-sm mt-1">Input nilai alternatif untuk setiap kriteria. Sistem akan menghitung ranking menggunakan metode TOPSIS.</p>
                </div>
            </div>
            
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <span class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-sm">5</span>
                </div>
                <div class="ml-4">
                    <h6 class="font-semibold text-gray-800">Hasil & Analisis</h6>
                    <p class="text-gray-600 text-sm mt-1">Lihat hasil perhitungan dan ranking alternatif. Download laporan untuk dokumentasi keputusan.</p>
                </div>
            </div>
        </div>
        
        <!-- Progress Bar -->
        <div class="mt-6 pt-6 border-t border-gray-200">
            <div class="mb-2 flex justify-between items-center">
                <span class="text-sm font-medium text-gray-700">Progress Sistem</span>
                <span class="text-sm font-medium text-blue-600">{{ round(($totalKriteria + $totalAlternatif) / 20 * 100) }}%</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-2 rounded-full" 
                     style="width: {{ round(($totalKriteria + $totalAlternatif) / 20 * 100) }}%"></div>
            </div>
            <div class="mt-2 text-xs text-gray-500">
                Lengkapi data kriteria dan alternatif untuk memulai perhitungan
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity (Optional) -->
<div class="bg-white rounded-xl shadow p-6">
    <h5 class="text-lg font-semibold text-gray-800 mb-4">Status Sistem</h5>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="flex items-center p-4 bg-gray-50 rounded-lg">
            <div class="flex-shrink-0">
                <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                    <i class="fas fa-database text-green-600"></i>
                </div>
            </div>
            <div class="ml-4">
                <h6 class="font-medium text-gray-800">Database Connection</h6>
                <p class="text-sm text-gray-600">Laravel MySQL</p>
            </div>
            <div class="ml-auto">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                    Connected
                </span>
            </div>
        </div>
        
        <div class="flex items-center p-4 bg-gray-50 rounded-lg">
            <div class="flex-shrink-0">
                <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                    <i class="fas fa-user-shield text-green-600"></i>
                </div>
            </div>
            <div class="ml-4">
                <h6 class="font-medium text-gray-800">Authentication</h6>
                <p class="text-sm text-gray-600">User session active</p>
            </div>
            <div class="ml-auto">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                    Active
                </span>
            </div>
        </div>
        
        <div class="flex items-center p-4 bg-gray-50 rounded-lg">
            <div class="flex-shrink-0">
                <div class="w-10 h-10 rounded-full {{ $totalKriteria >= 2 ? 'bg-green-100' : 'bg-yellow-100' }} flex items-center justify-center">
                    <i class="fas fa-list-check {{ $totalKriteria >= 2 ? 'text-green-600' : 'text-yellow-600' }}"></i>
                </div>
            </div>
            <div class="ml-4">
                <h6 class="font-medium text-gray-800">Kriteria Minimum</h6>
                <p class="text-sm text-gray-600">Min. 2 kriteria untuk AHP</p>
            </div>
            <div class="ml-auto">
                @if($totalKriteria >= 2)
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                    Ready
                </span>
                @else
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                    Need {{ 2 - $totalKriteria }} more
                </span>
                @endif
            </div>
        </div>
        
        <div class="flex items-center p-4 bg-gray-50 rounded-lg">
            <div class="flex-shrink-0">
                <div class="w-10 h-10 rounded-full {{ $totalAlternatif >= 2 ? 'bg-green-100' : 'bg-yellow-100' }} flex items-center justify-center">
                    <i class="fas fa-users {{ $totalAlternatif >= 2 ? 'text-green-600' : 'text-yellow-600' }}"></i>
                </div>
            </div>
            <div class="ml-4">
                <h6 class="font-medium text-gray-800">Alternatif Minimum</h6>
                <p class="text-sm text-gray-600">Min. 2 alternatif untuk TOPSIS</p>
            </div>
            <div class="ml-auto">
                @if($totalAlternatif >= 2)
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                    Ready
                </span>
                @else
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                    Need {{ 2 - $totalAlternatif }} more
                </span>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Animate progress bar on load
    document.addEventListener('DOMContentLoaded', function() {
        const progressBar = document.querySelector('.bg-gradient-to-r.from-blue-500');
        if (progressBar) {
            const currentWidth = progressBar.style.width;
            progressBar.style.width = '0%';
            setTimeout(() => {
                progressBar.style.transition = 'width 1s ease-in-out';
                progressBar.style.width = currentWidth;
            }, 300);
        }
        
        // Add hover effects to cards
        const statCards = document.querySelectorAll('.bg-gradient-to-r');
        statCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-4px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    });
</script>
@endpush