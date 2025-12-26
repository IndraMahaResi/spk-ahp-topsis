<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Hasil Perhitungan TOPSIS</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .header h1 {
            font-size: 20px;
            margin: 0;
            color: #1e40af;
        }
        .header h2 {
            font-size: 16px;
            margin: 5px 0 0 0;
            color: #4b5563;
        }
        .meta {
            display: flex;
            justify-content: space-between;
            margin: 20px 0;
            font-size: 11px;
            color: #6b7280;
        }
        .section {
            margin-bottom: 25px;
            page-break-inside: avoid;
        }
        .section-title {
            background-color: #1e40af;
            color: white;
            padding: 8px 12px;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 15px;
            border-radius: 4px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        th {
            background-color: #f3f4f6;
            text-align: left;
            padding: 8px;
            border: 1px solid #d1d5db;
            font-weight: bold;
        }
        td {
            padding: 8px;
            border: 1px solid #d1d5db;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .ranking-1 { background-color: #d1fae5; }
        .ranking-2 { background-color: #dbeafe; }
        .ranking-3 { background-color: #e0e7ff; }
        .bg-green-light { background-color: #d1fae5; }
        .bg-red-light { background-color: #fee2e2; }
        .bg-blue-light { background-color: #dbeafe; }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 10px;
            color: #6b7280;
            border-top: 1px solid #d1d5db;
            padding-top: 10px;
        }
        .page-break { page-break-before: always; }
        .signature {
            margin-top: 40px;
            text-align: center;
        }
        .signature-line {
            width: 200px;
            border-top: 1px solid #333;
            margin: 40px auto 0 auto;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>LAPORAN HASIL PERHITUNGAN TOPSIS</h1>
        <h2>Sistem Pendukung Keputusan</h2>
    </div>
    
    <!-- Meta Data -->
    <div class="meta">
        <div>
            <strong>Tanggal Cetak:</strong> {{ $tanggal }}<br>
            <strong>Pengguna:</strong> {{ $user->name }}
        </div>
        <div>
            <strong>Total Kriteria:</strong> {{ count($kriteria) }}<br>
            <strong>Total Alternatif:</strong> {{ count($alternatif) }}
        </div>
    </div>
    
    <!-- Section 1: Data Kriteria dan Bobot AHP -->
    <div class="section">
        <div class="section-title">1. DATA KRITERIA DAN BOBOT AHP</div>
        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">Kode</th>
                    <th width="30%">Nama Kriteria</th>
                    <th width="15%">Jenis</th>
                    <th width="20%">Bobot AHP</th>
                    <th width="15%">Persentase</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kriteria as $index => $k)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $k->kode }}</td>
                    <td>{{ $k->nama }}</td>
                    <td class="text-center">
                        @if($k->jenis == 'benefit')
                            <span style="background-color: #d1fae5; padding: 2px 8px; border-radius: 10px; font-size: 10px;">
                                Benefit
                            </span>
                        @else
                            <span style="background-color: #fee2e2; padding: 2px 8px; border-radius: 10px; font-size: 10px;">
                                Cost
                            </span>
                        @endif
                    </td>
                    <td class="text-center">{{ number_format($k->bobot, 4) }}</td>
                    <td class="text-center" style="font-weight: bold; color: #1e40af;">
                        {{ number_format($k->bobot * 100, 2) }}%
                    </td>
                </tr>
                @endforeach
                @if(count($kriteria) > 0)
                <tr style="background-color: #f3f4f6; font-weight: bold;">
                    <td colspan="4" class="text-center">TOTAL</td>
                    <td class="text-center">{{ number_format($kriteria->sum('bobot'), 4) }}</td>
                    <td class="text-center">100.00%</td>
                </tr>
                @endif
            </tbody>
        </table>
        
        @if($perbandingan->count() > 0)
        <div style="font-size: 11px; color: #6b7280; margin-top: 10px;">
            <strong>Catatan:</strong> Bobot dihitung menggunakan metode AHP
        </div>
        @endif
    </div>
    
    <!-- Section 2: Data Alternatif -->
    <div class="section">
        <div class="section-title">2. DATA ALTERNATIF</div>
        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">Kode</th>
                    <th width="50%">Nama Alternatif</th>
                    <th width="15%">Status</th>
                    <th width="15%">Tanggal Input</th>
                </tr>
            </thead>
            <tbody>
                @foreach($alternatif as $index => $alt)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $alt->kode }}</td>
                    <td>{{ $alt->nama }}</td>
                    <td class="text-center">
                        @if(($alt->status ?? 'aktif') == 'aktif')
                            <span style="background-color: #d1fae5; padding: 2px 8px; border-radius: 10px; font-size: 10px;">
                                Aktif
                            </span>
                        @else
                            <span style="background-color: #fee2e2; padding: 2px 8px; border-radius: 10px; font-size: 10px;">
                                Nonaktif
                            </span>
                        @endif
                    </td>
                    <td class="text-center">{{ $alt->created_at->format('d/m/Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <!-- Section 3: Matriks Nilai Awal -->
    <div class="section">
        <div class="section-title">3. MATRIKS NILAI AWAL</div>
        <table>
            <thead>
                <tr>
                    <th rowspan="2" width="15%">Alternatif</th>
                    <th colspan="{{ count($kriteria) }}" class="text-center">Kriteria</th>
                </tr>
                <tr>
                    @foreach($kriteria as $k)
                    <th width="{{ 70 / count($kriteria) }}%" class="text-center">
                        {{ $k->kode }}<br>
                        <small style="font-size: 9px;">({{ $k->jenis == 'benefit' ? 'B' : 'C' }})</small>
                    </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($alternatif as $alt)
                <tr>
                    <td><strong>{{ $alt->kode }}</strong><br>{{ $alt->nama }}</td>
                    @foreach($kriteria as $k)
                    <td class="text-center">
                        {{ $nilaiMatrix[$alt->id][$k->id] ?? 0 }}
                    </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <!-- Section 4: Hasil Ranking TOPSIS -->
    <div class="section page-break">
        <div class="section-title">4. HASIL RANKING TOPSIS</div>
        
        @if($hasil->count() > 0)
        <table>
            <thead>
                <tr>
                    <th width="10%">Ranking</th>
                    <th width="25%">Alternatif</th>
                    <th width="15%" class="text-center">D+</th>
                    <th width="15%" class="text-center">D-</th>
                    <th width="15%" class="text-center">Nilai Preferensi</th>
                    <th width="20%" class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($hasil as $h)
                @php
                    $rowClass = 'ranking-' . $h->ranking;
                    if ($h->ranking == 1) $rowClass = 'ranking-1';
                    elseif ($h->ranking <= 3) $rowClass = 'ranking-2';
                @endphp
                <tr class="{{ $rowClass }}">
                    <td class="text-center">
                        @php
                            $bgColor = $h->ranking == 1 ? '#10b981' : ($h->ranking <= 3 ? '#3b82f6' : '#9ca3af');
                        @endphp
                        <div style="display: inline-block; width: 24px; height: 24px; background-color: {{ $bgColor }}; color: white; border-radius: 50%; line-height: 24px; font-weight: bold;">
                            {{ $h->ranking }}
                        </div>
                    </td>
                    <td>
                        <strong>{{ $h->alternatif->kode }}</strong><br>
                        {{ $h->alternatif->nama }}
                    </td>
                    <td class="text-center">{{ number_format($h->d_plus, 4) }}</td>
                    <td class="text-center">{{ number_format($h->d_min, 4) }}</td>
                    <td class="text-center" style="font-weight: bold; color: #1e40af;">
                        {{ number_format($h->preferensi, 4) }}
                    </td>
                    <td class="text-center">
                        @if($h->ranking == 1)
                            <span style="background-color: #10b981; color: white; padding: 2px 10px; border-radius: 10px; font-size: 10px; font-weight: bold;">
                                TERBAIK
                            </span>
                        @elseif($h->ranking <= 3)
                            <span style="background-color: #3b82f6; color: white; padding: 2px 10px; border-radius: 10px; font-size: 10px;">
                                REKOMENDASI
                            </span>
                        @else
                            <span style="background-color: #9ca3af; color: white; padding: 2px 10px; border-radius: 10px; font-size: 10px;">
                                ALTERNATIF
                            </span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <!-- Rekomendasi -->
        @php
            $terbaik = $hasil->first();
        @endphp
        <div style="background-color: #d1fae5; padding: 15px; border-radius: 8px; margin-top: 20px; border: 1px solid #10b981;">
            <div style="display: flex; align-items: center;">
                <div style="background-color: #10b981; color: white; width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                    <span style="font-size: 18px;">🏆</span>
                </div>
                <div>
                    <strong style="font-size: 14px; color: #065f46;">REKOMENDASI TERBAIK</strong><br>
                    <span style="color: #065f46;">
                        <strong>{{ $terbaik->alternatif->nama }}</strong> adalah alternatif terbaik dengan nilai preferensi 
                        <strong>{{ number_format($terbaik->preferensi * 100, 2) }}%</strong>
                        (peringkat ke-{{ $terbaik->ranking }} dari {{ count($hasil) }} alternatif)
                    </span>
                </div>
            </div>
        </div>
        @else
        <div style="text-align: center; padding: 30px; color: #6b7280;">
            Belum ada data hasil perhitungan. Silakan lakukan perhitungan TOPSIS terlebih dahulu.
        </div>
        @endif
    </div>
    
    <!-- Section 5: Kesimpulan -->
    <div class="section">
        <div class="section-title">5. KESIMPULAN DAN REKOMENDASI</div>
        
        <div style="margin-bottom: 20px;">
            <strong style="color: #1e40af;">Metodologi:</strong><br>
            Perhitungan dilakukan menggunakan metode TOPSIS (Technique for Order Preference by Similarity to Ideal Solution) dengan bobot kriteria yang ditentukan melalui metode AHP (Analytical Hierarchy Process).
        </div>
        
        @if($hasil->count() > 0)
        <div style="margin-bottom: 15px;">
            <strong style="color: #1e40af;">Rekomendasi Prioritas:</strong>
            <ol style="margin-top: 8px; padding-left: 20px;">
                @foreach($hasil->take(3) as $h)
                <li style="margin-bottom: 5px;">
                    <strong>{{ $h->alternatif->nama }}</strong> ({{ $h->alternatif->kode }}) 
                    - Nilai: {{ number_format($h->preferensi, 4) }}
                    @if($h->ranking == 1) - <span style="color: #10b981; font-weight: bold;">TERBAIK</span> @endif
                </li>
                @endforeach
            </ol>
        </div>
        
        <div>
            <strong style="color: #1e40af;">Distribusi Nilai Preferensi:</strong><br>
            <ul style="margin-top: 8px; padding-left: 20px;">
                @php
                    $rataRata = $hasil->avg('preferensi');
                    $tertinggi = $hasil->max('preferensi');
                    $terendah = $hasil->min('preferensi');
                @endphp
                <li>Nilai tertinggi: {{ number_format($tertinggi, 4) }}</li>
                <li>Nilai terendah: {{ number_format($terendah, 4) }}</li>
                <li>Rata-rata: {{ number_format($rataRata, 4) }}</li>
                <li>Rentang: {{ number_format($tertinggi - $terendah, 4) }}</li>
            </ul>
        </div>
        @endif
    </div>
    
    <!-- Footer -->
    <div class="footer">
        <div>Dokumen ini digenerate secara otomatis oleh Sistem Pendukung Keputusan</div>
        <div>Halaman <span class="page-number"></span> - Dicetak pada: {{ $tanggal }}</div>
    </div>
    
    <!-- Signature (Optional) -->
    <div class="signature">
        <div class="signature-line"></div>
        <div style="margin-top: 5px; font-size: 11px;">Penanggung Jawab</div>
    </div>
</body>
</html>