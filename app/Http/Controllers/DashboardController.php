<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Alternatif;
use App\Models\Hasil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $totalKriteria = Kriteria::where('user_id', $user->id)->count();
        $totalAlternatif = Alternatif::where('user_id', $user->id)->count();
        $totalHasil = Hasil::where('user_id', $user->id)->count();
        
        // Data untuk progress bar dan status
        $progress = [
            'kriteria' => $totalKriteria,
            'alternatif' => $totalAlternatif,
            'total' => $totalKriteria + $totalAlternatif,
            'max_needed' => 20, // Angka maksimal untuk progress 100%
        ];
        
        return view('dashboard.index', compact(
            'totalKriteria', 
            'totalAlternatif', 
            'totalHasil',
            'progress'
        ));
    }
}