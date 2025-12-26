@extends('layouts.app')

@section('title', 'Data Alternatif')
@section('subtitle', 'Kelola alternatif sistem pendukung keputusan')

@section('content')
<div class="mb-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Data Alternatif</h2>
            <p class="text-gray-600">Kelola alternatif yang akan dinilai dalam sistem</p>
        </div>
        <a href="{{ route('alternatif.create') }}"
            class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
            <i class="fas fa-plus mr-2"></i>
            Tambah Alternatif
        </a>
    </div>
</div>

<!-- Search -->
<div class="bg-white rounded-lg shadow mb-6">
    <div class="p-4 border-b">
        <div class="flex flex-col md:flex-row gap-4">
            <!-- Search Input -->
            <div class="flex-1">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                    <input type="text"
                        id="searchInput"
                        placeholder="Cari alternatif (kode atau nama)..."
                        class="pl-10 pr-4 py-2 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
            </div>

            <button onclick="resetSearch()"
                class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                <i class="fas fa-redo mr-2"></i> Reset
            </button>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-600">Total Alternatif</p>
                <p class="text-2xl font-bold text-gray-900">{{ $alternatifs->total() }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-600">Alternatif Aktif</p>
                <p class="text-2xl font-bold text-gray-900">{{ $aktifCount }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Table -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    @if($alternatifs->isEmpty())
    <!-- Empty State -->
    <div class="text-center py-12">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-blue-100 mb-4">
            <i class="fas fa-user-plus text-blue-600 text-2xl"></i>
        </div>
        <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada alternatif</h3>
        <p class="text-gray-500 max-w-md mx-auto mb-6">
            Tambahkan alternatif terlebih dahulu untuk memulai sistem pendukung keputusan.
            Alternatif adalah opsi-opsi yang akan dinilai berdasarkan kriteria.
        </p>
        <a href="{{ route('alternatif.create') }}"
            class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            <i class="fas fa-plus mr-2"></i>
            Tambah Alternatif Pertama
        </a>
    </div>
    @else
    <!-- Table Content -->
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        No
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Kode
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Nama Alternatif
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Status
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Tanggal Dibuat
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Aksi
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($alternatifs as $item)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ ($alternatifs->currentPage() - 1) * $alternatifs->perPage() + $loop->iteration }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            <i class="fas fa-hashtag mr-1"></i>
                            {{ $item->kode }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10">
                                <div class="h-10 w-10 rounded-lg bg-blue-100 flex items-center justify-center">
                                    <i class="fas fa-user text-blue-600"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">{{ $item->nama }}</div>
                                @if($item->deskripsi)
                                <div class="text-sm text-gray-500">{{ Str::limit($item->deskripsi, 40) }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <!-- Semua alternatif selalu aktif -->
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <i class="fas fa-check-circle mr-1"></i>
                            Aktif
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $item->created_at->format('d/m/Y H:i') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('alternatif.edit', $item->id) }}"
                                class="inline-flex items-center px-3 py-1.5 border border-blue-300 text-blue-700 rounded-lg hover:bg-blue-50 transition-colors"
                                title="Edit alternatif">
                                <i class="fas fa-edit mr-1 text-xs"></i>
                                Edit
                            </a>

                            @if(isset($totalKriteria) && $totalKriteria > 0)
                            <a href="{{ route('nilai.create', ['alternatif_id' => $item->id]) }}"
                                class="inline-flex items-center px-3 py-1.5 border border-green-300 text-green-700 rounded-lg hover:bg-green-50 transition-colors"
                                title="Beri nilai">
                                <i class="fas fa-star mr-1 text-xs"></i>
                                Nilai
                            </a>
                            @endif

                            <button type="button"
                                onclick="confirmDelete('{{ $item->id }}', '{{ $item->nama }}')"
                                class="inline-flex items-center px-3 py-1.5 border border-red-300 text-red-700 rounded-lg hover:bg-red-50 transition-colors"
                                title="Hapus alternatif">
                                <i class="fas fa-trash mr-1 text-xs"></i>
                                Hapus
                            </button>

                            <!-- Hidden Delete Form -->
                            <form id="delete-form-{{ $item->id }}"
                                action="{{ route('alternatif.destroy', $item->id) }}"
                                method="POST" class="hidden">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
        <div class="flex flex-col sm:flex-row justify-between items-center">
            <div class="text-sm text-gray-700 mb-4 sm:mb-0">
                Menampilkan
                <span class="font-medium">{{ $alternatifs->firstItem() }}</span>
                sampai
                <span class="font-medium">{{ $alternatifs->lastItem() }}</span>
                dari
                <span class="font-medium">{{ $alternatifs->total() }}</span>
                alternatif
            </div>

            <div class="flex items-center space-x-2">
                <!-- Previous Page Link -->
                @if($alternatifs->onFirstPage())
                <span class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-lg text-gray-400 bg-gray-50 cursor-not-allowed">
                    <i class="fas fa-chevron-left mr-1"></i> Sebelumnya
                </span>
                @else
                <a href="{{ $alternatifs->previousPageUrl() }}"
                    class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                    <i class="fas fa-chevron-left mr-1"></i> Sebelumnya
                </a>
                @endif

                <!-- Page Numbers -->
                <div class="hidden sm:flex space-x-1">
                    @php
                    $current = $alternatifs->currentPage();
                    $last = $alternatifs->lastPage();
                    $start = max($current - 2, 1);
                    $end = min($current + 2, $last);
                    @endphp

                    @if($start > 1)
                    <a href="{{ $alternatifs->url(1) }}"
                        class="px-3 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">1</a>
                    @if($start > 2)
                    <span class="px-3 py-2 text-gray-400">...</span>
                    @endif
                    @endif

                    @for($i = $start; $i <= $end; $i++)
                        @if($i==$current)
                        <span class="px-3 py-2 border border-blue-500 bg-blue-50 text-blue-600 rounded-lg font-medium">{{ $i }}</span>
                        @else
                        <a href="{{ $alternatifs->url($i) }}"
                            class="px-3 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">{{ $i }}</a>
                        @endif
                        @endfor

                        @if($end < $last)
                            @if($end < $last - 1)
                            <span class="px-3 py-2 text-gray-400">...</span>
                            @endif
                            <a href="{{ $alternatifs->url($last) }}"
                                class="px-3 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">{{ $last }}</a>
                            @endif
                </div>

                <!-- Next Page Link -->
                @if($alternatifs->hasMorePages())
                <a href="{{ $alternatifs->nextPageUrl() }}"
                    class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                    Selanjutnya <i class="fas fa-chevron-right ml-1"></i>
                </a>
                @else
                <span class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-lg text-gray-400 bg-gray-50 cursor-not-allowed">
                    Selanjutnya <i class="fas fa-chevron-right ml-1"></i>
                </span>
                @endif
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Info Card -->
<div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
    <div class="flex">
        <div class="flex-shrink-0">
            <i class="fas fa-lightbulb text-blue-400 text-xl"></i>
        </div>
        <div class="ml-3">
            <h3 class="text-sm font-medium text-blue-800">Tips Penggunaan</h3>
            <div class="mt-2 text-sm text-blue-700">
                <ul class="list-disc list-inside space-y-1">
                    <li>Minimal 2 alternatif untuk perbandingan</li>
                    <li>Pastikan semua alternatif telah diberi nilai untuk setiap kriteria</li>
                    <li>Gunakan kode yang konsisten untuk kemudahan identifikasi</li>
                    <li>Pastikan alternatif memiliki nama yang jelas dan deskriptif</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Search functionality
    document.getElementById('searchInput').addEventListener('keyup', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('tbody tr');
        let visibleCount = 0;

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            
            if (text.includes(searchTerm)) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        // Update row numbers
        updateRowNumbers(visibleCount);
    });

    // Reset search
    function resetSearch() {
        document.getElementById('searchInput').value = '';
        const rows = document.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            row.style.display = '';
        });
        
        updateRowNumbers(rows.length);
    }

    // Delete confirmation
    function confirmDelete(id, name) {
        if (confirm(`Apakah Anda yakin ingin menghapus alternatif "${name}"?\n\nTindakan ini akan menghapus semua data nilai yang terkait dengan alternatif ini.`)) {
            document.getElementById(`delete-form-${id}`).submit();
        }
    }

    // Update row numbers after filtering
    function updateRowNumbers(visibleCount = null) {
        const visibleRows = Array.from(document.querySelectorAll('tbody tr'))
            .filter(row => row.style.display !== 'none');
        
        const actualVisibleCount = visibleCount !== null ? visibleCount : visibleRows.length;

        visibleRows.forEach((row, index) => {
            const numberCell = row.querySelector('td:first-child');
            if (numberCell) {
                numberCell.textContent = index + 1;
            }
        });

        // Update counter if needed
        const counterElement = document.querySelector('.text-sm.text-gray-700');
        if (counterElement && actualVisibleCount > 0) {
            const total = document.querySelector('.font-medium:last-child')?.textContent || actualVisibleCount;
            counterElement.innerHTML = `Menampilkan <span class="font-medium">1</span> sampai <span class="font-medium">${actualVisibleCount}</span> dari <span class="font-medium">${total}</span> alternatif`;
        }
    }

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        // Set initial search from URL if exists
        const urlParams = new URLSearchParams(window.location.search);
        const searchParam = urlParams.get('search');
        
        if (searchParam) {
            document.getElementById('searchInput').value = searchParam;
            
            // Trigger search
            const event = new Event('keyup');
            document.getElementById('searchInput').dispatchEvent(event);
        }
    });
</script>
@endpush
@endsection