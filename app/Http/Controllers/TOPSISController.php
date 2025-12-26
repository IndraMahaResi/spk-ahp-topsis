<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Alternatif;
use App\Models\Nilai;
use App\Models\Hasil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TOPSISController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $kriteria = Kriteria::where('user_id', $user->id)->orderBy('id')->get();
        $alternatif = Alternatif::where('user_id', $user->id)->orderBy('id')->get();

        // Ambil nilai yang sudah ada
        $nilaiMatrix = [];
        $nilaiData = Nilai::where('user_id', $user->id)->get();

        foreach ($nilaiData as $nilai) {
            $nilaiMatrix[$nilai->alternatif_id][$nilai->kriteria_id] = $nilai->nilai;
        }

        return view('topsis.index', compact('kriteria', 'alternatif', 'nilaiMatrix'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'nilai' => 'required|array',
            'nilai.*' => 'required|array',
            'nilai.*.*' => 'required|numeric|min:0|max:10',
        ]);

        DB::beginTransaction();
        try {
            // Hapus nilai lama
            Nilai::where('user_id', $user->id)->delete();

            // Simpan nilai baru
            foreach ($request->nilai as $alternatifId => $kriteriaValues) {
                foreach ($kriteriaValues as $kriteriaId => $value) {
                    Nilai::create([
                        'user_id' => $user->id,
                        'alternatif_id' => $alternatifId,
                        'kriteria_id' => $kriteriaId,
                        'nilai' => $value
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('topsis.hitung')
                ->with('success', 'Nilai berhasil disimpan. Menghitung ranking...');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan nilai: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function hitung()
    {
        $user = Auth::user();
        $kriteria = Kriteria::where('user_id', $user->id)->orderBy('id')->get();
        $alternatif = Alternatif::where('user_id', $user->id)->orderBy('id')->get();

        if ($kriteria->isEmpty() || $alternatif->isEmpty()) {
            return redirect()->route('topsis.index')
                ->with('error', 'Data kriteria atau alternatif belum lengkap.');
        }

        // Ambil nilai dari database
        $nilaiData = Nilai::where('user_id', $user->id)->get();

        if ($nilaiData->isEmpty()) {
            return redirect()->route('topsis.index')
                ->with('error', 'Silakan input nilai alternatif terlebih dahulu.');
        }

        // Format data untuk perhitungan
        $nilaiMatrix = [];
        $alternatifList = [];
        $kriteriaList = [];

        foreach ($alternatif as $alt) {
            $alternatifList[$alt->id] = $alt;
            foreach ($kriteria as $krit) {
                $kriteriaList[$krit->id] = $krit;

                $nilai = $nilaiData->where('alternatif_id', $alt->id)
                    ->where('kriteria_id', $krit->id)
                    ->first();
                $nilaiMatrix[$alt->id][$krit->id] = $nilai ? $nilai->nilai : 0;
            }
        }

        // Langkah 1: Normalisasi matriks keputusan
        $normalisasi = [];
        $pangkatSum = [];

        // Hitung sum of squares untuk setiap kriteria
        foreach ($kriteria as $krit) {
            $pangkatSum[$krit->id] = 0;
            foreach ($alternatif as $alt) {
                $nilai = $nilaiMatrix[$alt->id][$krit->id] ?? 0;
                $pangkatSum[$krit->id] += pow($nilai, 2);
            }
        }

        // Normalisasi
        foreach ($alternatif as $alt) {
            foreach ($kriteria as $krit) {
                $nilai = $nilaiMatrix[$alt->id][$krit->id] ?? 0;
                $normalisasi[$alt->id][$krit->id] = $pangkatSum[$krit->id] > 0
                    ? $nilai / sqrt($pangkatSum[$krit->id])
                    : 0;
            }
        }

        // Langkah 2: Matriks normalisasi terbobot
        $terbobot = [];
        foreach ($alternatif as $alt) {
            foreach ($kriteria as $krit) {
                $terbobot[$alt->id][$krit->id] = $normalisasi[$alt->id][$krit->id] * $krit->bobot;
            }
        }

        // Langkah 3: Solusi ideal positif (A+) dan negatif (A-)
        $Aplus = [];
        $Amin = [];

        foreach ($kriteria as $krit) {
            $values = array_column($terbobot, $krit->id);

            if ($krit->jenis == 'benefit') {
                $Aplus[$krit->id] = max($values);
                $Amin[$krit->id] = min($values);
            } else { // cost
                $Aplus[$krit->id] = min($values);
                $Amin[$krit->id] = max($values);
            }
        }

        // Langkah 4: Hitung jarak ke solusi ideal
        $Dplus = [];
        $Dmin = [];

        foreach ($alternatif as $alt) {
            $sumPlus = 0;
            $sumMin = 0;

            foreach ($kriteria as $krit) {
                $terbobotValue = $terbobot[$alt->id][$krit->id] ?? 0;
                $sumPlus += pow($terbobotValue - $Aplus[$krit->id], 2);
                $sumMin += pow($terbobotValue - $Amin[$krit->id], 2);
            }

            $Dplus[$alt->id] = sqrt($sumPlus);
            $Dmin[$alt->id] = sqrt($sumMin);
        }

        // Langkah 5: Hitung nilai preferensi (closeness coefficient)
        $preferensi = [];
        foreach ($alternatif as $alt) {
            $dplus = $Dplus[$alt->id] ?? 0;
            $dmin = $Dmin[$alt->id] ?? 0;

            if (($dplus + $dmin) > 0) {
                $preferensi[$alt->id] = $dmin / ($dplus + $dmin);
            } else {
                $preferensi[$alt->id] = 0;
            }
        }

        // Langkah 6: Ranking (urutkan dari nilai preferensi tertinggi ke terendah)
        arsort($preferensi);

        $ranking = [];
        $rank = 1;
        foreach ($preferensi as $altId => $nilai) {
            $ranking[$altId] = [
                'alternatif' => $alternatifList[$altId],
                'preferensi' => $nilai,
                'd_plus' => $Dplus[$altId] ?? 0,
                'd_min' => $Dmin[$altId] ?? 0,
                'ranking' => $rank++
            ];
        }

        // Simpan hasil ke database
        DB::beginTransaction();
        try {
            Hasil::where('user_id', $user->id)->delete();

            foreach ($ranking as $altId => $data) {
                Hasil::create([
                    'user_id' => $user->id,
                    'alternatif_id' => $altId,
                    'd_plus' => $data['d_plus'],
                    'd_min' => $data['d_min'],
                    'preferensi' => $data['preferensi'],
                    'ranking' => $data['ranking']
                ]);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            // Tetap lanjutkan untuk menampilkan hasil meski gagal simpan
        }

        return view('topsis.hasil', compact(
            'alternatif',
            'kriteria',
            'nilaiMatrix',
            'normalisasi',
            'terbobot',
            'Aplus',
            'Amin',
            'Dplus',
            'Dmin',
            'preferensi',
            'ranking'
        ));
    }

    public function hasil()
    {
        $user = Auth::user();
        $hasil = Hasil::where('user_id', $user->id)
            ->with('alternatif')
            ->orderBy('ranking')
            ->get();

        $kriteria = Kriteria::where('user_id', $user->id)->get();
        $alternatif = Alternatif::where('user_id', $user->id)->get();

        return view('topsis.laporan', compact('hasil', 'kriteria', 'alternatif'));
    }

    public function exportPDF()
    {
        $user = Auth::user();

        // Ambil semua data yang diperlukan
        $kriteria = Kriteria::where('user_id', $user->id)
            ->orderBy('id')
            ->get();

        $alternatif = Alternatif::where('user_id', $user->id)
            ->orderBy('id')
            ->get();

        $hasil = Hasil::where('user_id', $user->id)
            ->with('alternatif')
            ->orderBy('ranking')
            ->get();

        $nilaiData = Nilai::where('user_id', $user->id)->get();

        // Format nilai matrix untuk PDF
        $nilaiMatrix = [];
        foreach ($nilaiData as $nilai) {
            $nilaiMatrix[$nilai->alternatif_id][$nilai->kriteria_id] = $nilai->nilai;
        }

        // Ambil data perbandingan AHP untuk bobot
        $perbandingan = DB::table('perbandingan_kriteria')
            ->where('user_id', $user->id)
            ->get();

        // Generate PDF
        $pdf = \PDF::loadView('topsis.export-pdf', [
            'kriteria' => $kriteria,
            'alternatif' => $alternatif,
            'hasil' => $hasil,
            'nilaiMatrix' => $nilaiMatrix,
            'perbandingan' => $perbandingan,
            'tanggal' => now()->format('d F Y H:i:s'),
            'user' => $user
        ]);

        // Set paper size dan orientation
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('hasil-topsis-' . date('Y-m-d') . '.pdf');
    }
}
