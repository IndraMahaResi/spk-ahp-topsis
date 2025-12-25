@extends('layouts.app')

@section('title', 'Data Kriteria')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Data Kriteria</h3>
    <a href="{{ route('kriteria.create') }}" class="btn btn-primary">
        + Tambah Kriteria
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Jenis</th>
                        <th>Bobot</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kriteria as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->kode }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>
                            <span class="badge bg-{{ $item->jenis == 'benefit' ? 'success' : 'danger' }}">
                                {{ $item->jenis }}
                            </span>
                        </td>
                        <td>{{ $item->bobot ? number_format($item->bobot, 4) : '-' }}</td>
                        <td>
                            <a href="{{ route('kriteria.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('kriteria.destroy', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus kriteria?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            {{ $kriteria->links() }}
        </div>
    </div>
</div>
@endsection