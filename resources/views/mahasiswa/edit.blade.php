@extends('layout.app')

@section('content')
<div class="card">
    <div class="card-header bg-warning text-white">
        <h4 class="mb-0">Edit Mahasiswa</h4>
    </div>
    <div class="card-body">
        <form action="/mahasiswa/update/{{ $mahasiswa->id }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" value="{{ $mahasiswa->nama }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">NPM</label>
                <input type="text" name="npm" class="form-control" value="{{ $mahasiswa->npm }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Program Studi</label>
                <select name="prodi_id" class="form-select" required>
                    @foreach ($prodis as $p)
                        <option value="{{ $p->id }}" {{ $mahasiswa->prodi_id == $p->id ? 'selected' : '' }}>
                            {{ $p->nama_prodi }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <input type="text" name="alamat" class="form-control" value="{{ $mahasiswa->alamat }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ $mahasiswa->email }}" required>
            </div>

            <button type="submit" class="btn btn-warning text-white">Perbarui</button>
            <a href="/mahasiswa" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
