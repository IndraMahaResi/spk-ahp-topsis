@extends('layouts.app')

@section('title', 'Data Kriteria')
@section('subtitle', 'Kelola kriteria penilaian sistem')

@section('content')
<div class="mb-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Data Kriteria</h2>
            <p class="text-gray-600">Kelola kriteria yang akan digunakan dalam penilaian</p>
        </div>
        <a href="{{ route('kriteria.create') }}"
            class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
            <i class="fas fa-plus mr-2"></i>
            Tambah Kriteria
        </a>
    </div>
</div>

<!-- Search and Filter -->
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
                        placeholder="Cari kriteria..."
                        class="pl-10 pr-4 py-2 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
            </div>

            <!-- Filter Options -->
            <div class="flex items-center space-x-4">
                <select id="filterJenis"
                    class="border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Semua Jenis</option>
                    <option value="benefit">Benefit</option>
                    <option value="cost">Cost</option>
                </select>

                <button onclick="applyFilters()"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    <i class="fas fa-filter"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Table -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    @if($kriteria->isEmpty())
    <!-- Empty State -->
    <div class="text-center py-12">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-blue-100 mb-4">
            <i class="fas fa-list-check text-blue-600 text-2xl"></i>
        </div>
        <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada kriteria</h3>
        <p class="text-gray-500 max-w-md mx-auto mb-6">
            Tambahkan kriteria terlebih dahulu untuk memulai sistem pendukung keputusan.
        </p>
        <a href="{{ route('kriteria.create') }}"
            class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            <i class="fas fa-plus mr-2"></i>
            Tambah Kriteria Pertama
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
                        Nama Kriteria
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Jenis
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Bobot AHP
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Persentase
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Aksi
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($kriteria as $item)
                <tr class="hover:bg-gray-50 transition-colors" data-jenis="{{ $item->jenis }}">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ ($kriteria->currentPage() - 1) * $kriteria->perPage() + $loop->iteration }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            {{ $item->kode }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10">
                                <div class="h-10 w-10 rounded-lg bg-blue-100 flex items-center justify-center">
                                    <i class="fas fa-list-check text-blue-600"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">{{ $item->nama }}</div>
                                <div class="text-sm text-gray-500">Kriteria {{ $loop->iteration }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $item->jenis == 'benefit' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            <i class="fas {{ $item->jenis == 'benefit' ? 'fa-arrow-up mr-1' : 'fa-arrow-down mr-1' }}"></i>
                            {{ ucfirst($item->jenis) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        @if($item->bobot)
                        {{ number_format($item->bobot, 4) }}
                        @else
                        <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-blue-600">
                        @if($item->bobot)
                        {{ number_format($item->bobot * 100, 2) }}%
                        @else
                        <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('kriteria.edit', $item->id) }}"
                                class="inline-flex items-center px-3 py-1.5 border border-blue-300 text-blue-700 rounded-lg hover:bg-blue-50 transition-colors">
                                <i class="fas fa-edit mr-1 text-xs"></i>
                                Edit
                            </a>

                            <button type="button"
                                onclick="confirmDelete('{{ $item->id }}', '{{ $item->nama }}')"
                                class="inline-flex items-center px-3 py-1.5 border border-red-300 text-red-700 rounded-lg hover:bg-red-50 transition-colors">
                                <i class="fas fa-trash mr-1 text-xs"></i>
                                Hapus
                            </button>

                            <!-- Hidden Delete Form -->
                            <form id="delete-form-{{ $item->id }}"
                                action="{{ route('kriteria.destroy', $item->id) }}"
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
                <span class="font-medium">{{ $kriteria->firstItem() }}</span>
                sampai
                <span class="font-medium">{{ $kriteria->lastItem() }}</span>
                dari
                <span class="font-medium">{{ $kriteria->total() }}</span>
                kriteria
            </div>

            <div class="flex items-center space-x-2">
                <!-- Previous Page Link -->
                @if($kriteria->onFirstPage())
                <span class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-lg text-gray-400 bg-gray-50 cursor-not-allowed">
                    <i class="fas fa-chevron-left mr-1"></i> Previous
                </span>
                @else
                <a href="{{ $kriteria->previousPageUrl() }}"
                    class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                    <i class="fas fa-chevron-left mr-1"></i> Previous
                </a>
                @endif

                <!-- Page Numbers -->
                <div class="hidden sm:flex space-x-1">
                    @php
                    $current = $kriteria->currentPage();
                    $last = $kriteria->lastPage();
                    $start = max($current - 2, 1);
                    $end = min($current + 2, $last);
                    @endphp

                    @if($start > 1)
                    <a href="{{ $kriteria->url(1) }}"
                        class="px-3 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">1</a>
                    @if($start > 2)
                    <span class="px-3 py-2 text-gray-400">...</span>
                    @endif
                    @endif

                    @for($i = $start; $i <= $end; $i++)
                        @if($i==$current)
                        <span class="px-3 py-2 border border-blue-500 bg-blue-50 text-blue-600 rounded-lg font-medium">{{ $i }}</span>
                        @else
                        <a href="{{ $kriteria->url($i) }}"
                            class="px-3 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">{{ $i }}</a>
                        @endif
                        @endfor

                        @if($end < $last)
                            @if($end < $last - 1)
                            <span class="px-3 py-2 text-gray-400">...</span>
                            @endif
                            <a href="{{ $kriteria->url($last) }}"
                                class="px-3 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">{{ $last }}</a>
                            @endif
                </div>

                <!-- Next Page Link -->
                @if($kriteria->hasMorePages())
                <a href="{{ $kriteria->nextPageUrl() }}"
                    class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                    Next <i class="fas fa-chevron-right ml-1"></i>
                </a>
                @else
                <span class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-lg text-gray-400 bg-gray-50 cursor-not-allowed">
                    Next <i class="fas fa-chevron-right ml-1"></i>
                </span>
                @endif
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Info Card -->
<div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-info-circle text-blue-400 text-xl"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-blue-800">Jenis Kriteria</h3>
                <div class="mt-2 text-sm text-blue-700 space-y-1">
                    <p><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800 mr-2">Benefit</span> Semakin besar nilai semakin baik</p>
                    <p><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800 mr-2">Cost</span> Semakin kecil nilai semakin baik</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-lightbulb text-gray-400 text-xl"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-gray-800">Tips Penggunaan</h3>
                <div class="mt-2 text-sm text-gray-600">
                    <p>• Minimal 2 kriteria untuk perhitungan AHP</p>
                    <p>• Bobot akan dihitung otomatis setelah input perbandingan AHP</p>
                    <p>• Pastikan semua kriteria telah ditentukan jenisnya</p>
                </div>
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

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            if (text.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });

    // Filter by jenis
    function applyFilters() {
        const jenisFilter = document.getElementById('filterJenis').value;
        const rows = document.querySelectorAll('tbody tr');

        rows.forEach(row => {
            const jenis = row.getAttribute('data-jenis');
            const shouldShow = !jenisFilter || jenis === jenisFilter;

            if (shouldShow && row.style.display !== 'none') {
                row.style.display = '';
            } else if (!shouldShow) {
                row.style.display = 'none';
            }
        });
    }

    // Delete confirmation
    function confirmDelete(id, name) {
        if (confirm(`Apakah Anda yakin ingin menghapus kriteria "${name}"?\n\nTindakan ini akan menghapus semua data terkait termasuk perbandingan AHP dan nilai TOPSIS.`)) {
            document.getElementById(`delete-form-${id}`).submit();
        }
    }

    // Sort by bobot (optional)
    function sortByBobot() {
        const rows = Array.from(document.querySelectorAll('tbody tr'));
        const tbody = document.querySelector('tbody');

        rows.sort((a, b) => {
            const bobotA = parseFloat(a.querySelector('td:nth-child(5)').textContent) || 0;
            const bobotB = parseFloat(b.querySelector('td:nth-child(5)').textContent) || 0;
            return bobotB - bobotA; // Descending
        });

        // Clear tbody
        while (tbody.firstChild) {
            tbody.removeChild(tbody.firstChild);
        }

        // Append sorted rows
        rows.forEach(row => tbody.appendChild(row));
    }

    // Initialize tooltips
    document.addEventListener('DOMContentLoaded', function() {
        // Update numbers after filtering
        document.getElementById('searchInput').addEventListener('input', updateRowNumbers);
        document.getElementById('filterJenis').addEventListener('change', updateRowNumbers);

        function updateRowNumbers() {
            const visibleRows = Array.from(document.querySelectorAll('tbody tr'))
                .filter(row => row.style.display !== 'none');

            visibleRows.forEach((row, index) => {
                const numberCell = row.querySelector('td:first-child');
                if (numberCell) {
                    numberCell.textContent = index + 1;
                }
            });
        }
    });
</script>
@endpush
@endsection