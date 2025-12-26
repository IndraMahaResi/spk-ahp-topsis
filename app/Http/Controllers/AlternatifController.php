<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Kriteria;

class AlternatifController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $search = $request->input('search');
        $status = $request->input('status');

        $alternatifs = Alternatif::where('user_id', $user->id)
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('kode', 'like', "%{$search}%")
                        ->orWhere('nama', 'like', "%{$search}%");
                });
            })
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString(); // Keep query string for pagination

        // Count statistics
        $totalAlternatif = Alternatif::where('user_id', $user->id)->count();
        $aktifCount = Alternatif::where('user_id', $user->id)
            ->where('status', 'aktif')
            ->count();
        $nonaktifCount = $totalAlternatif - $aktifCount;

        return view('alternatif.index', compact(
            'alternatifs',
            'totalAlternatif',
            'aktifCount',
            'nonaktifCount'
        ));
    }
    public function create()
    {
        return view('alternatif.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|string|max:10',
            'nama' => 'required|string|max:100',
        ]);

        Alternatif::create([
            'user_id' => Auth::id(),
            'kode' => $request->kode,
            'nama' => $request->nama,
        ]);

        return redirect()->route('alternatif.index')
            ->with('success', 'Alternatif berhasil ditambahkan');
    }

    public function edit(Alternatif $alternatif)
    {
        if ($alternatif->user_id !== Auth::id()) {
            abort(403);
        }

        return view('alternatif.edit', compact('alternatif'));
    }

    public function update(Request $request, Alternatif $alternatif)
    {
        if ($alternatif->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'kode' => 'required|string|max:10',
            'nama' => 'required|string|max:100',
        ]);

        $alternatif->update($request->all());

        return redirect()->route('alternatif.index')
            ->with('success', 'Alternatif berhasil diperbarui');
    }

    public function destroy(Alternatif $alternatif)
    {
        if ($alternatif->user_id !== Auth::id()) {
            abort(403);
        }

        $alternatif->delete();

        return redirect()->route('alternatif.index')
            ->with('success', 'Alternatif berhasil dihapus');
    }
}
