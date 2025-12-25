<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KriteriaController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $kriteria = Kriteria::where('user_id', $user->id)
            ->orderBy('id', 'desc')
            ->paginate(10);
        
        return view('kriteria.index', compact('kriteria'));
    }

    public function create()
    {
        return view('kriteria.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|string|max:10',
            'nama' => 'required|string|max:100',
            'jenis' => 'required|in:benefit,cost',
        ]);

        Kriteria::create([
            'user_id' => Auth::id(),
            'kode' => $request->kode,
            'nama' => $request->nama,
            'jenis' => $request->jenis,
        ]);

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria berhasil ditambahkan');
    }

    public function edit(Kriteria $kriteria)
    {
        // Authorization check
        if ($kriteria->user_id !== Auth::id()) {
            abort(403);
        }
        
        return view('kriteria.edit', compact('kriteria'));
    }

    public function update(Request $request, Kriteria $kriteria)
    {
        // Authorization check
        if ($kriteria->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'kode' => 'required|string|max:10',
            'nama' => 'required|string|max:100',
            'jenis' => 'required|in:benefit,cost',
        ]);

        $kriteria->update($request->all());

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria berhasil diperbarui');
    }

    public function destroy(Kriteria $kriteria)
    {
        // Authorization check
        if ($kriteria->user_id !== Auth::id()) {
            abort(403);
        }

        $kriteria->delete();

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria berhasil dihapus');
    }
}