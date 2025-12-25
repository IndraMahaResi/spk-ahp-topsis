<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AlternatifController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $alternatif = Alternatif::where('user_id', $user->id)
            ->orderBy('id', 'desc')
            ->paginate(10);

        $totalAlternatif = $alternatif->total();

        return view('alternatif.index', compact(
            'alternatif',
            'totalAlternatif'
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
