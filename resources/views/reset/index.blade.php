@extends('layouts.app')

@section('title', 'Reset Data Sistem')
@section('subtitle', 'Reset data untuk memulai dari awal')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-800">Reset Data Sistem</h2>
        <p class="text-gray-600">Reset data untuk memulai analisis dari awal</p>
    </div>
    
    <!-- Warning -->
    <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-8">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-exclamation-triangle text-red-400"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-red-800">PERHATIAN!</h3>
                <p class="text-sm text-red-700 mt-2">
                    Reset data akan menghapus data secara permanen. Pastikan Anda telah:
                </p>
                <ul class="list-disc list-inside text-sm text-red-700 mt-1 space-y-1">
                    <li>Mencatat hasil yang penting</li>
                    <li>Menyimpan laporan jika diperlukan</li>
                    <li>Memahami konsekuensi reset data</li>
                </ul>
            </div>
        </div>
    </div>
    
    <!-- Reset Options -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <!-- Reset AHP -->
        <div class="bg-white rounded-xl shadow border border-yellow-200">
            <div class="px-6 py-4 bg-yellow-50 border-b">
                <h3 class="text-lg font-semibold text-gray-800">Reset AHP</h3>
            </div>
            <div class="p-6">
                <p class="text-gray-600 text-sm mb-4">
                    Hapus semua perbandingan berpasangan dan bobot kriteria
                </p>
                <ul class="text-sm text-gray-700 mb-4 space-y-1">
                    <li>• Perbandingan kriteria</li>
                    <li>• Bobot AHP</li>
                    <li>• Konsistensi ratio</li>
                </ul>
                <form method="POST" action="{{ route('reset.partial') }}" onsubmit="return confirm('Reset data AHP?')">
                    @csrf
                    <input type="hidden" name="type" value="ahp">
                    <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 border border-yellow-300 text-yellow-700 rounded-lg hover:bg-yellow-50">
                        <i class="fas fa-balance-scale mr-2"></i>
                        Reset AHP
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Reset TOPSIS -->
        <div class="bg-white rounded-xl shadow border border-blue-200">
            <div class="px-6 py-4 bg-blue-50 border-b">
                <h3 class="text-lg font-semibold text-gray-800">Reset TOPSIS</h3>
            </div>
            <div class="p-6">
                <p class="text-gray-600 text-sm mb-4">
                    Hapus semua nilai alternatif dan hasil ranking
                </p>
                <ul class="text-sm text-gray-700 mb-4 space-y-1">
                    <li>• Nilai alternatif</li>
                    <li>• Hasil perhitungan</li>
                    <li>• Ranking akhir</li>
                </ul>
                <form method="POST" action="{{ route('reset.partial') }}" onsubmit="return confirm('Reset data TOPSIS?')">
                    @csrf
                    <input type="hidden" name="type" value="topsis">
                    <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 border border-blue-300 text-blue-700 rounded-lg hover:bg-blue-50">
                        <i class="fas fa-calculator mr-2"></i>
                        Reset TOPSIS
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Reset Alternatif -->
        <div class="bg-white rounded-xl shadow border border-green-200">
            <div class="px-6 py-4 bg-green-50 border-b">
                <h3 class="text-lg font-semibold text-gray-800">Reset Alternatif</h3>
            </div>
            <div class="p-6">
                <p class="text-gray-600 text-sm mb-4">
                    Hapus semua alternatif dan data terkait
                </p>
                <ul class="text-sm text-gray-700 mb-4 space-y-1">
                    <li>• Data alternatif</li>
                    <li>• Nilai alternatif</li>
                    <li>• Hasil perhitungan</li>
                </ul>
                <form method="POST" action="{{ route('reset.partial') }}" onsubmit="return confirm('Reset semua alternatif?')">
                    @csrf
                    <input type="hidden" name="type" value="alternatif">
                    <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 border border-green-300 text-green-700 rounded-lg hover:bg-green-50">
                        <i class="fas fa-users mr-2"></i>
                        Reset Alternatif
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Reset Kriteria -->
        <div class="bg-white rounded-xl shadow border border-purple-200">
            <div class="px-6 py-4 bg-purple-50 border-b">
                <h3 class="text-lg font-semibold text-gray-800">Reset Kriteria</h3>
            </div>
            <div class="p-6">
                <p class="text-gray-600 text-sm mb-4">
                    Hapus semua kriteria dan data terkait
                </p>
                <ul class="text-sm text-gray-700 mb-4 space-y-1">
                    <li>• Data kriteria</li>
                    <li>• Perbandingan AHP</li>
                    <li>• Nilai TOPSIS</li>
                </ul>
                <form method="POST" action="{{ route('reset.partial') }}" onsubmit="return confirm('Reset semua kriteria?')">
                    @csrf
                    <input type="hidden" name="type" value="kriteria">
                    <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 border border-purple-300 text-purple-700 rounded-lg hover:bg-purple-50">
                        <i class="fas fa-list-check mr-2"></i>
                        Reset Kriteria
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Reset All -->
    <div class="bg-white rounded-xl shadow border border-red-300">
        <div class="px-6 py-4 bg-red-50 border-b">
            <h3 class="text-lg font-semibold text-red-800">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                RESET SEMUA DATA
            </h3>
        </div>
        <div class="p-6">
            <p class="text-gray-700 mb-4">
                Hapus <strong>SEMUA DATA</strong> dan mulai dari awal. Tindakan ini tidak dapat dibatalkan!
            </p>
            
            <form method="POST" action="{{ route('reset.all') }}" id="resetAllForm">
                @csrf
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Ketik <code class="bg-gray-100 px-2 py-1 rounded">RESET-ALL-DATA</code> untuk konfirmasi:
                    </label>
                    <input type="text" 
                           name="confirmation"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                           placeholder="RESET-ALL-DATA"
                           required>
                </div>
                
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-500">
                        <i class="fas fa-database mr-1"></i>
                        Total data yang akan dihapus: 4 tabel
                    </div>
                    
                    <button type="submit" 
                            class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 focus:ring-2 focus:ring-red-500">
                        <i class="fas fa-bomb mr-2"></i>
                        RESET SEMUA
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Action Buttons -->
    <div class="mt-8 flex justify-between items-center">
        <a href="{{ route('dashboard') }}" 
           class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke Dashboard
        </a>
        
        <div class="text-sm text-gray-500">
            User: {{ Auth::user()->name }} | ID: {{ Auth::id() }}
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Validasi reset all
    document.getElementById('resetAllForm').addEventListener('submit', function(e) {
        const input = this.querySelector('input[name="confirmation"]');
        if (input.value !== 'RESET-ALL-DATA') {
            e.preventDefault();
            alert('Konfirmasi tidak sesuai! Ketik RESET-ALL-DATA dengan benar.');
            input.focus();
            return false;
        }
        
        const confirmReset = confirm('⚠️ HAPUS SEMUA DATA?\n\n' +
            'Ini akan menghapus:\n' +
            '• Semua kriteria\n' +
            '• Semua alternatif\n' +
            '• Semua perbandingan AHP\n' +
            '• Semua nilai TOPSIS\n' +
            '• Semua hasil perhitungan\n\n' +
            'Tindakan ini TIDAK DAPAT DIBATALKAN!');
        
        if (!confirmReset) {
            e.preventDefault();
            return false;
        }
        
        // Show loading
        const button = this.querySelector('button[type="submit"]');
        const originalText = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Menghapus...';
        button.disabled = true;
        
        return true;
    });
</script>
@endpush
@endsection