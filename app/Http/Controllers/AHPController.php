<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\PerbandinganKriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Nilai;
use App\Models\Hasil;
 
class AHPController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $kriteria = Kriteria::where('user_id', $user->id)->orderBy('id')->get();

        if ($kriteria->count() < 2) {
            return redirect()->route('kriteria.index')
                ->with('error', 'Minimal diperlukan 2 kriteria untuk perbandingan AHP.');
        }

        // Ambil perbandingan yang sudah ada
        $perbandingan = [];
        $existing = PerbandinganKriteria::where('user_id', $user->id)->get();
        foreach ($existing as $p) {
            $perbandingan[$p->kriteria1_id][$p->kriteria2_id] = $p->nilai;
        }

        return view('ahp.index', compact('kriteria', 'perbandingan'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $kriteria = Kriteria::where('user_id', $user->id)->get();

        if ($kriteria->count() < 2) {
            return back()->with('error', 'Minimal 2 kriteria diperlukan.');
        }

        // Hapus perbandingan lama
        PerbandinganKriteria::where('user_id', $user->id)->delete();

        // Simpan perbandingan baru
        foreach ($kriteria as $i => $k1) {
            foreach ($kriteria as $j => $k2) {
                if ($i < $j) { // Hanya simpan segitiga atas
                    $key = "{$k1->id}_{$k2->id}";
                    if ($request->has($key) && $request->input($key) != '') {
                        $nilai = $this->parseNilai($request->input($key));

                        PerbandinganKriteria::create([
                            'user_id' => $user->id,
                            'kriteria1_id' => $k1->id,
                            'kriteria2_id' => $k2->id,
                            'nilai' => $nilai
                        ]);
                    }
                }
            }
        }

        return redirect()->route('ahp.hitung')
            ->with('success', 'Perbandingan kriteria berhasil disimpan. Menghitung bobot...');
    }

    private function parseNilai($value)
    {
        // Konversi string pecahan ke float
        if (strpos($value, '/') !== false) {
            list($numerator, $denominator) = explode('/', $value);
            return $numerator / $denominator;
        }

        return floatval($value);
    }

    public function hitung()
    {
        $user = Auth::user();
        $kriteria = Kriteria::where('user_id', $user->id)->orderBy('id')->get();

        if ($kriteria->count() < 2) {
            return redirect()->route('kriteria.index')
                ->with('error', 'Minimal diperlukan 2 kriteria untuk perhitungan AHP.');
        }

        // Ambil perbandingan
        $perbandinganRaw = PerbandinganKriteria::where('user_id', $user->id)->get();

        if ($perbandinganRaw->isEmpty()) {
            return redirect()->route('ahp.index')
                ->with('error', 'Silakan isi perbandingan kriteria terlebih dahulu.');
        }

        // Buat matriks perbandingan
        $n = $kriteria->count();
        $matriks = array_fill(0, $n, array_fill(0, $n, 1));

        // Isi matriks dengan nilai perbandingan
        foreach ($perbandinganRaw as $p) {
            $i = $kriteria->search(function ($item) use ($p) {
                return $item->id == $p->kriteria1_id;
            });

            $j = $kriteria->search(function ($item) use ($p) {
                return $item->id == $p->kriteria2_id;
            });

            if ($i !== false && $j !== false) {
                $matriks[$i][$j] = $p->nilai;
                $matriks[$j][$i] = 1 / $p->nilai;
            }
        }

        // Hitung jumlah kolom
        $jumlahKolom = array_fill(0, $n, 0);
        for ($j = 0; $j < $n; $j++) {
            for ($i = 0; $i < $n; $i++) {
                $jumlahKolom[$j] += $matriks[$i][$j];
            }
        }

        // Normalisasi matriks
        $normalisasi = array_fill(0, $n, array_fill(0, $n, 0));
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $normalisasi[$i][$j] = $matriks[$i][$j] / $jumlahKolom[$j];
            }
        }

        // Hitung eigenvector (rata-rata baris)
        $eigenvector = array_fill(0, $n, 0);
        for ($i = 0; $i < $n; $i++) {
            $eigenvector[$i] = array_sum($normalisasi[$i]) / $n;
        }

        // Update bobot di database
        foreach ($kriteria as $index => $k) {
            $k->update(['bobot' => $eigenvector[$index]]);
        }

        // Hitung konsistensi
        // 1. Hitung λ max
        $lambdaMax = 0;
        for ($i = 0; $i < $n; $i++) {
            $rowSum = 0;
            for ($j = 0; $j < $n; $j++) {
                $rowSum += $matriks[$i][$j] * $eigenvector[$j];
            }
            $lambdaMax += $rowSum / $eigenvector[$i];
        }
        $lambdaMax /= $n;

        // 2. Hitung Consistency Index (CI)
        $CI = ($lambdaMax - $n) / ($n - 1);

        // 3. Hitung Consistency Ratio (CR)
        $RI = [
            1 => 0,
            2 => 0,
            3 => 0.58,
            4 => 0.90,
            5 => 1.12,
            6 => 1.24,
            7 => 1.32,
            8 => 1.41,
            9 => 1.45,
            10 => 1.49
        ];

        $CR = ($n > 2) ? $CI / $RI[$n] : 0;

        // Format data untuk view
        $matriksFormatted = [];
        $normalisasiFormatted = [];
        foreach ($matriks as $i => $row) {
            foreach ($row as $j => $val) {
                $matriksFormatted[$i][$j] = number_format($val, 3);
                $normalisasiFormatted[$i][$j] = number_format($normalisasi[$i][$j], 4);
            }
        }

        $eigenvectorFormatted = array_map(function ($val) {
            return number_format($val, 4);
        }, $eigenvector);

        return view('ahp.hasil', compact(
            'kriteria',
            'matriks',
            'normalisasi',
            'eigenvector',
            'lambdaMax',
            'CI',
            'CR'
        ));
    }

    // Method untuk input perbandingan sederhana
    public function inputSederhana()
    {
        $user = Auth::user();
        $kriteria = Kriteria::where('user_id', $user->id)->orderBy('id')->get();

        if ($kriteria->count() < 2) {
            return redirect()->route('kriteria.index')
                ->with('error', 'Minimal diperlukan 2 kriteria.');
        }

        return view('ahp.input-sederhana', compact('kriteria'));
    }

    public function storeSederhana(Request $request)
    {
        $user = Auth::user();
        $kriteria = Kriteria::where('user_id', $user->id)->orderBy('id')->get();

        // Hapus perbandingan lama
        PerbandinganKriteria::where('user_id', $user->id)->delete();

        // Simpan perbandingan dari form sederhana
        $n = $kriteria->count();
        $perbandingan = $request->input('perbandingan', []);

        foreach ($perbandingan as $key => $nilai) {
            list($i, $j) = explode('_', $key);

            if ($nilai && $i < $j) {
                PerbandinganKriteria::create([
                    'user_id' => $user->id,
                    'kriteria1_id' => $kriteria[$i]->id,
                    'kriteria2_id' => $kriteria[$j]->id,
                    'nilai' => floatval($nilai)
                ]);
            }
        }

        return redirect()->route('ahp.hitung')
            ->with('success', 'Perbandingan berhasil disimpan. Menghitung bobot...');
    }

    public function reset(Request $request)
    {
        $user = Auth::user();

        DB::beginTransaction();
        try {
            // 1. Hapus semua perbandingan kriteria
            PerbandinganKriteria::where('user_id', $user->id)->delete();

            // 2. Reset bobot kriteria ke null
            Kriteria::where('user_id', $user->id)->update(['bobot' => null]);

            // 3. Hapus nilai TOPSIS yang terkait
            Nilai::where('user_id', $user->id)->delete();

            // 4. Hapus hasil perhitungan
            Hasil::where('user_id', $user->id)->delete();

            DB::commit();

            return redirect()->route('ahp.index')
                ->with('success', '✅ Semua data perbandingan, bobot, nilai, dan hasil telah direset!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', '❌ Gagal mereset data: ' . $e->getMessage());
        }
    }
}
