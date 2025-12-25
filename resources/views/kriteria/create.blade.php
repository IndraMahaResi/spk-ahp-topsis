@extends('layouts.app')

@section('title', isset($kriteria) ? 'Edit Kriteria' : 'Tambah Kriteria')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">{{ isset($kriteria) ? 'Edit' : 'Tambah' }} Kriteria</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ isset($kriteria) ? route('kriteria.update', $kriteria->id) : route('kriteria.store') }}">
            @csrf
            @if(isset($kriteria))
                @method('PUT')
            @endif
            
            <div class="mb-3">
                <label for="kode" class="form-label">Kode Kriteria</label>
                <input type="text" class="form-control" id="kode" name="kode" 
                       value="{{ old('kode', $kriteria->kode ?? '') }}" required>
            </div>
            
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Kriteria</label>
                <input type="text" class="form-control" id="nama" name="nama" 
                       value="{{ old('nama', $kriteria->nama ?? '') }}" required>
            </div>
            
            <div class="mb-3">
                <label for="jenis" class="form-label">Jenis Kriteria</label>
                <select class="form-select" id="jenis" name="jenis" required>
                    <option value="benefit" {{ (old('jenis', $kriteria->jenis ?? '') == 'benefit') ? 'selected' : '' }}>Benefit</option>
                    <option value="cost" {{ (old('jenis', $kriteria->jenis ?? '') == 'cost') ? 'selected' : '' }}>Cost</option>
                </select>
            </div>
            
            <div class="d-flex justify-content-end">
                <a href="{{ route('kriteria.index') }}" class="btn btn-secondary me-2">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection