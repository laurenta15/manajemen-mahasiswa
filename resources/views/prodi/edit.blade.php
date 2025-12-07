@extends('layout.app')

@section('content')
<div class="card">
    <div class="card-header bg-warning text-white">
        <h4 class="mb-0">Edit Program Studi</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('prodi.update', $prodi->id) }}" method="POST">
    @csrf
    @method('PUT')   {{-- penting! ini supaya POST dikonversi jadi PUT --}}
    
    <div class="form-group">
        <label for="nama_prodi">Nama Prodi</label>
        <input type="text" name="nama_prodi" id="nama_prodi" value="{{ $prodi->nama_prodi }}" class="form-control" required>
    </div>

    <div class="form-group mt-3">
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </div>
</form>
    </div>
</div>
@endsection
