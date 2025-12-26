<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Alternatif;
use App\Models\Nilai;
use App\Models\Hasil;
use App\Models\PerbandinganKriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ResetAllController extends Controller
{
    public function index()
    {
        return view('reset.index');
    }
    
    public function resetAll(Request $request)
    {
        $request->validate([
            'confirmation' => 'required|in:RESET-ALL-DATA'
        ]);
        
        $user = Auth::user();
        
        DB::beginTransaction();
        try {
            // 1. Hapus hasil
            Hasil::where('user_id', $user->id)->delete();
            
            // 2. Hapus nilai
            Nilai::where('user_id', $user->id)->delete();
            
            // 3. Hapus perbandingan AHP
            PerbandinganKriteria::where('user_id', $user->id)->delete();
            
            // 4. Reset bobot kriteria
            Kriteria::where('user_id', $user->id)->update(['bobot' => null]);
            
            // 5. Hapus alternatif
            Alternatif::where('user_id', $user->id)->delete();
            
            // 6. Hapus kriteria
            Kriteria::where('user_id', $user->id)->delete();
            
            DB::commit();
            
            return redirect()->route('dashboard')
                ->with('success', '✅ SEMUA DATA telah direset! Sistem siap digunakan dari awal.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', '❌ Gagal mereset: ' . $e->getMessage());
        }
    }
    
    public function resetPartial(Request $request)
    {
        $user = Auth::user();
        
        DB::beginTransaction();
        try {
            switch ($request->type) {
                case 'ahp':
                    PerbandinganKriteria::where('user_id', $user->id)->delete();
                    Kriteria::where('user_id', $user->id)->update(['bobot' => null]);
                    $message = 'Data AHP (perbandingan dan bobot)';
                    break;
                    
                case 'topsis':
                    Nilai::where('user_id', $user->id)->delete();
                    Hasil::where('user_id', $user->id)->delete();
                    $message = 'Data TOPSIS (nilai dan hasil)';
                    break;
                    
                case 'alternatif':
                    Alternatif::where('user_id', $user->id)->delete();
                    // Juga hapus data terkait
                    Nilai::where('user_id', $user->id)->delete();
                    Hasil::where('user_id', $user->id)->delete();
                    $message = 'Data alternatif dan data terkait';
                    break;
                    
                case 'kriteria':
                    Kriteria::where('user_id', $user->id)->delete();
                    // Juga hapus data terkait
                    PerbandinganKriteria::where('user_id', $user->id)->delete();
                    Nilai::where('user_id', $user->id)->delete();
                    $message = 'Data kriteria dan data terkait';
                    break;
                    
                default:
                    return back()->with('error', 'Jenis reset tidak valid');
            }
            
            DB::commit();
            
            return redirect()->route('dashboard')
                ->with('success', "✅ {$message} telah direset!");
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', '❌ Gagal mereset: ' . $e->getMessage());
        }
    }
}