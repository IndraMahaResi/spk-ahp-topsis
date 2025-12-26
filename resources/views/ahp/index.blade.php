@extends('layouts.app')

@section('title', 'Perbandingan Kriteria (AHP)')
@section('subtitle', 'Tentukan bobot kriteria dengan metode AHP')

@section('content')
<div class="mb-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Perbandingan Kriteria AHP</h2>
            <p class="text-gray-600">Bandingkan kepentingan relatif antar kriteria menggunakan skala 1-9</p>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('ahp.input-sederhana') }}"
                class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                <i class="fas fa-sliders-h mr-2"></i>
                Mode Sederhana
            </a>
        </div>
    </div>
</div>

@if($kriteria->count() < 2)
    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
    <div class="flex">
        <div class="flex-shrink-0">
            <i class="fas fa-exclamation-triangle text-yellow-400"></i>
        </div>
        <div class="ml-3">
            <p class="text-sm text-yellow-700">
                <strong>Perhatian:</strong> Minimal diperlukan 2 kriteria untuk perbandingan AHP.
                <a href="{{ route('kriteria.index') }}" class="font-medium underline text-yellow-700 hover:text-yellow-600">
                    Tambah kriteria
                </a>
            </p>
        </div>
    </div>
    </div>
    @else
    <!-- Skala Perbandingan -->
    <div class="bg-white rounded-xl shadow mb-6">
        <div class="p-6 border-b">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Skala Perbandingan (1-9)</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left font-medium text-gray-700">Skala</th>
                            <th class="px-4 py-2 text-left font-medium text-gray-700">Tingkat Kepentingan</th>
                            <th class="px-4 py-2 text-left font-medium text-gray-700">Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr>
                            <td class="px-4 py-2 font-bold">1</td>
                            <td class="px-4 py-2">Sama Penting</td>
                            <td class="px-4 py-2">Kedua kriteria sama pentingnya</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2 font-bold">3</td>
                            <td class="px-4 py-2">Sedikit Lebih Penting</td>
                            <td class="px-4 py-2">Satu kriteria sedikit lebih penting</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2 font-bold">5</td>
                            <td class="px-4 py-2">Lebih Penting</td>
                            <td class="px-4 py-2">Satu kriteria lebih penting</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2 font-bold">7</td>
                            <td class="px-4 py-2">Sangat Lebih Penting</td>
                            <td class="px-4 py-2">Satu kriteria sangat lebih penting</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2 font-bold">9</td>
                            <td class="px-4 py-2">Mutlak Lebih Penting</td>
                            <td class="px-4 py-2">Satu kriteria mutlak lebih penting</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2 font-bold">2,4,6,8</td>
                            <td class="px-4 py-2">Nilai Tengah</td>
                            <td class="px-4 py-2">Nilai antara dua pertimbangan</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Form Perbandingan -->
    <div class="bg-white rounded-xl shadow">
        <div class="p-6 border-b">
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Matriks Perbandingan Berpasangan</h3>
            <p class="text-gray-600">Bandingkan kriteria di baris dengan kriteria di kolom</p>
        </div>

        <form method="POST" action="{{ route('ahp.store') }}">
            @csrf

            <div class="p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-300">
                        <thead>
                            <tr class="bg-gray-50">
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
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium text-gray-900 border bg-blue-50">
                                    {{ $k1->nama }}<br>
                                    <span class="text-xs font-normal text-gray-500">{{ $k1->kode }}</span>
                                </td>

                                @foreach($kriteria as $j => $k2)
                                <td class="px-4 py-3 border text-center">
                                    @if($i == $j)
                                    <div class="w-24 mx-auto">
                                        <input type="text"
                                            value="1"
                                            class="w-full px-3 py-2 text-center border border-gray-300 rounded-lg bg-gray-100 text-gray-500"
                                            readonly>
                                    </div>
                                    @elseif($i < $j)
                                        <div class="w-24 mx-auto">
                                        @php
                                        $existingValue = $perbandingan[$k1->id][$k2->id] ?? null;
                                        $selectedValue = old("{$k1->id}_{$k2->id}", $existingValue);
                                        @endphp
                                        <select name="{{ $k1->id }}_{{ $k2->id }}"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                            <option value="">-- Pilih --</option>
                                            <option value="9" {{ $selectedValue == 9 ? 'selected' : '' }}>9</option>
                                            <option value="8" {{ $selectedValue == 8 ? 'selected' : '' }}>8</option>
                                            <option value="7" {{ $selectedValue == 7 ? 'selected' : '' }}>7</option>
                                            <option value="6" {{ $selectedValue == 6 ? 'selected' : '' }}>6</option>
                                            <option value="5" {{ $selectedValue == 5 ? 'selected' : '' }}>5</option>
                                            <option value="4" {{ $selectedValue == 4 ? 'selected' : '' }}>4</option>
                                            <option value="3" {{ $selectedValue == 3 ? 'selected' : '' }}>3</option>
                                            <option value="2" {{ $selectedValue == 2 ? 'selected' : '' }}>2</option>
                                            <option value="1" {{ $selectedValue == 1 ? 'selected' : '' }}>1</option>
                                            <option value="1/2" {{ $selectedValue == 0.5 ? 'selected' : '' }}>1/2</option>
                                            <option value="1/3" {{ $selectedValue == 0.333 ? 'selected' : '' }}>1/3</option>
                                            <option value="1/4" {{ $selectedValue == 0.25 ? 'selected' : '' }}>1/4</option>
                                            <option value="1/5" {{ $selectedValue == 0.2 ? 'selected' : '' }}>1/5</option>
                                            <option value="1/6" {{ $selectedValue == 0.167 ? 'selected' : '' }}>1/6</option>
                                            <option value="1/7" {{ $selectedValue == 0.143 ? 'selected' : '' }}>1/7</option>
                                            <option value="1/8" {{ $selectedValue == 0.125 ? 'selected' : '' }}>1/8</option>
                                            <option value="1/9" {{ $selectedValue == 0.111 ? 'selected' : '' }}>1/9</option>
                                        </select>
                </div>
                <div class="text-xs text-gray-500 mt-1">
                    {{ $k1->kode }} vs {{ $k2->kode }}
                </div>
                @else
                <div class="w-24 mx-auto">
                    @php
                    $reverseValue = isset($perbandingan[$k2->id][$k1->id])
                    ? (1 / $perbandingan[$k2->id][$k1->id])
                    : null;
                    @endphp
                    <input type="text"
                        value="{{ $reverseValue ? number_format($reverseValue, 3) : '' }}"
                        class="w-full px-3 py-2 text-center border border-gray-300 rounded-lg bg-gray-100 text-gray-500"
                        readonly>
                </div>
                @endif
                </td>
                @endforeach
                </tr>
                @endforeach
                </tbody>
                </table>
            </div>

            <!-- Catatan -->
            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-info-circle text-blue-400"></i>
                    </div>
                    <div class="ml-3">
                        <h4 class="text-sm font-medium text-blue-800">Petunjuk Pengisian</h4>
                        <ul class="mt-2 text-sm text-blue-700 list-disc list-inside space-y-1">
                            <li>Bandingkan kriteria di <strong>BARIS</strong> dengan kriteria di <strong>KOLOM</strong></li>
                            <li>Jika kriteria A <strong>LEBIH PENTING</strong> dari B, pilih angka 3, 5, 7, atau 9</li>
                            <li>Jika kriteria A <strong>KURANG PENTING</strong> dari B, pilih pecahan 1/3, 1/5, 1/7, atau 1/9</li>
                            <li>Diagonal (kriteria vs dirinya sendiri) selalu bernilai 1</li>
                            <li>Nilai di bawah diagonal akan terisi otomatis sebagai kebalikan</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="mt-6 flex flex-col sm:flex-row justify-between items-center gap-4">
                <div class="text-sm text-gray-600">
                    Total perbandingan yang perlu diisi:
                    <span class="font-bold">{{ ($kriteria->count() * ($kriteria->count() - 1)) / 2 }}</span>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('kriteria.index') }}"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali ke Kriteria
                    </a>

                    <button type="button"
                        id="resetFormBtn"
                        class="inline-flex items-center px-4 py-2 border border-yellow-300 text-yellow-700 rounded-lg hover:bg-yellow-50">
                        <i class="fas fa-redo mr-2"></i>
                        Reset Form
                    </button>

                    <button type="button"
                        id="fillExampleBtn"
                        class="inline-flex items-center px-4 py-2 border border-blue-300 text-blue-700 rounded-lg hover:bg-blue-50">
                        <i class="fas fa-laptop mr-2"></i>
                        Isi Contoh Laptop
                    </button>

                    <form method="POST" action="{{ route('ahp.reset') }}"
                        id="resetDatabaseForm" class="inline"
                        onsubmit="return confirmResetDatabase()">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 border border-red-300 text-red-700 rounded-lg hover:bg-red-50">
                            <i class="fas fa-database mr-2"></i>
                            Reset Database
                        </button>
                    </form>

                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:ring-2 focus:ring-blue-500">
                        <i class="fas fa-calculator mr-2"></i>
                        Simpan & Hitung Bobot
                    </button>
                </div>
            </div>
    </div>
    </form>
    </div>

    <!-- Contoh Studi Kasus Laptop -->
    <div class="mt-6 bg-white rounded-xl shadow">
        <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Contoh untuk Studi Kasus Laptop</h3>
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                <p class="text-gray-700 mb-3">Untuk pemilihan laptop mahasiswa TI:</p>
                <ul class="list-disc list-inside text-gray-600 space-y-1">
                    <li><strong>Harga (C1)</strong> vs <strong>Processor (C2)</strong>: Pilih <strong>3</strong> (Harga sedikit lebih penting)</li>
                    <li><strong>Harga (C1)</strong> vs <strong>RAM (C3)</strong>: Pilih <strong>2</strong> (Harga sedikit lebih penting)</li>
                    <li><strong>Harga (C1)</strong> vs <strong>Storage (C4)</strong>: Pilih <strong>4</strong> (Harga lebih penting)</li>
                    <li><strong>Harga (C1)</strong> vs <strong>Battery (C5)</strong>: Pilih <strong>3</strong> (Harga sedikit lebih penting)</li>
                    <li><strong>Processor (C2)</strong> vs <strong>RAM (C3)</strong>: Pilih <strong>1</strong> (Sama penting)</li>
                    <li><strong>Processor (C2)</strong> vs <strong>Storage (C4)</strong>: Pilih <strong>2</strong> (Processor sedikit lebih penting)</li>
                    <li><strong>Processor (C2)</strong> vs <strong>Battery (C5)</strong>: Pilih <strong>1/2</strong> (Battery sedikit lebih penting)</li>
                    <li><strong>RAM (C3)</strong> vs <strong>Storage (C4)</strong>: Pilih <strong>1</strong> (Sama penting)</li>
                    <li><strong>RAM (C3)</strong> vs <strong>Battery (C5)</strong>: Pilih <strong>1/3</strong> (Battery sedikit lebih penting)</li>
                    <li><strong>Storage (C4)</strong> vs <strong>Battery (C5)</strong>: Pilih <strong>1/2</strong> (Battery sedikit lebih penting)</li>
                </ul>
            </div>
        </div>
    </div>
    @endif

    @push('scripts')
    <script>
        // Auto-calculate reverse values
        document.querySelectorAll('select[name*="_"]').forEach(select => {
            select.addEventListener('change', function() {
                const [id1, id2] = this.name.split('_');
                const value = this.value;

                // Find corresponding reverse cell
                const reverseCell = document.querySelector(`td input[value*="${id2}_${id1}"]`);
                if (reverseCell && value && value.includes('/')) {
                    const [num, den] = value.split('/');
                    const reciprocal = den / num;
                    reverseCell.value = reciprocal.toFixed(3);
                } else if (reverseCell && value) {
                    const reciprocal = 1 / parseFloat(value);
                    reverseCell.value = reciprocal.toFixed(3);
                }
            });
        });

        // =================== RESET FORM ===================
        document.getElementById('resetFormBtn').addEventListener('click', function() {
            if (confirm('Reset semua input di form ini?')) {
                // Reset semua select dropdown
                document.querySelectorAll('select[name*="_"]').forEach(select => {
                    select.value = '';
                });

                // Reset semua reverse cells
                document.querySelectorAll('td input[readonly]').forEach(input => {
                    input.value = '';
                });

                // Reset contoh radio (jika ada)
                document.querySelectorAll('input[type="radio"]').forEach(radio => {
                    radio.checked = false;
                });

                // Focus ke input pertama
                const firstSelect = document.querySelector('select[name*="_"]');
                if (firstSelect) firstSelect.focus();

                alert('✅ Form berhasil direset!');
            }
        });

        // =================== ISI CONTOH LAPTOP ===================
        document.getElementById('fillExampleBtn').addEventListener('click', function() {
            if (confirm('Isi contoh perbandingan untuk studi kasus laptop?')) {
                // Contoh untuk laptop mahasiswa TI (bobot seimbang)
                const contohData = {
                    // Harga sebagai pertimbangan utama
                    '1_2': '3', // Harga vs Processor: 3 (harga sedikit lebih penting)
                    '1_3': '2', // Harga vs RAM: 2
                    '1_4': '4', // Harga vs Storage: 4
                    '1_5': '3', // Harga vs Battery: 3
                    '2_3': '1', // Processor vs RAM: 1 (sama penting)
                    '2_4': '2', // Processor vs Storage: 2
                    '2_5': '1/2', // Processor vs Battery: 1/2
                    '3_4': '1', // RAM vs Storage: 1
                    '3_5': '1/3', // RAM vs Battery: 1/3
                    '4_5': '1/2' // Storage vs Battery: 1/2
                };

                // Isi semua select
                let filledCount = 0;
                for (const [key, value] of Object.entries(contohData)) {
                    const select = document.querySelector(`select[name="${key}"]`);
                    if (select) {
                        select.value = value;
                        select.dispatchEvent(new Event('change'));
                        filledCount++;
                    }
                }

                alert(`✅ ${filledCount} perbandingan contoh telah diisi!\n\nCatatan: Harga diberi bobot lebih tinggi.`);
            }
        });

        // =================== RESET DATABASE ===================
        function confirmResetDatabase() {
            return confirm('⚠️ PERHATIAN! Ini akan menghapus:\n\n' +
                '1. Semua perbandingan AHP\n' +
                '2. Bobot kriteria\n' +
                '3. Nilai TOPSIS\n' +
                '4. Hasil perhitungan\n\n' +
                'Apakah Anda yakin ingin mereset SEMUA data?');
        }

        // =================== VALIDASI FORM ===================
        document.querySelector('form').addEventListener('submit', function(e) {
            const allSelects = document.querySelectorAll('select[name*="_"]');
            let filledCount = 0;

            allSelects.forEach(select => {
                if (select.value) filledCount++;
            });

            const totalNeeded = allSelects.length;
            const percentFilled = (filledCount / totalNeeded) * 100;

            if (percentFilled < 80) {
                e.preventDefault();
                const proceed = confirm(`Anda baru mengisi ${filledCount} dari ${totalNeeded} perbandingan (${percentFilled.toFixed(0)}%).\n\nLanjutkan perhitungan?`);
                if (!proceed) return false;
            }

            // Validasi konsistensi
            const inconsistencies = [];
            allSelects.forEach(select => {
                if (select.value) {
                    const [id1, id2] = select.name.split('_');
                    const reverseSelect = document.querySelector(`select[name="${id2}_${id1}"]`);

                    if (reverseSelect && reverseSelect.value) {
                        const val1 = parseFloat(select.value.includes('/') ?
                            eval(select.value) : select.value);
                        const val2 = parseFloat(reverseSelect.value.includes('/') ?
                            eval(reverseSelect.value) : reverseSelect.value);

                        const product = val1 * val2;
                        if (Math.abs(product - 1) > 0.01) {
                            inconsistencies.push(`${id1}-${id2}`);
                        }
                    }
                }
            });

            if (inconsistencies.length > 0) {
                e.preventDefault();
                alert('⚠️ Terdapat ketidak-konsistenan dalam perbandingan.\n' +
                    'Silakan periksa kembali nilai-nilai yang diinput.');
                return false;
            }
        });

        // =================== AUTO-FOCUS ===================
        document.addEventListener('DOMContentLoaded', function() {
            // Cari select pertama yang kosong
            const firstEmptySelect = document.querySelector('select[name*="_"]:not([value])');
            if (firstEmptySelect) {
                firstEmptySelect.focus();
            }
        });
    </script>
    @endpush
    @endsection