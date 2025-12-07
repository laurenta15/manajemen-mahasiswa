@extends('layout.app')

@section('content')
<div class="card">
    <div class="card-header bg-success text-white">
        <h4 class="mb-0">Tambah Program Studi</h4>
    </div>
    <div class="card-body">
        {{-- Arahkan ke route bernama prodi.store --}}
        <form action="{{ route('prodi.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama Prodi</label>
                <input type="text" name="nama_prodi" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('prodi.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
