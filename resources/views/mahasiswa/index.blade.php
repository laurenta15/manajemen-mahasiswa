@extends('layout.app')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Daftar Mahasiswa</h4>
    </div>
    <div class="card-body">
        <a href="{{ route('mahasiswa.create') }}" class="btn btn-success mb-3">+ Tambah Mahasiswa</a>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-striped">
            <tr>
                <th>Nama</th>
                <th>NPM</th>
                <th>Prodi</th>
                <th>Alamat</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>

            @foreach ($mahasiswas as $m)
            <tr>
                <td>{{ $m->nama }}</td>
                <td>{{ $m->npm }}</td>
                <td>{{ $m->prodi->nama_prodi }}</td>
                <td>{{ $m->alamat }}</td>
                <td>{{ $m->email }}</td>
                <td>
                    <a href="{{ route('mahasiswa.edit', $m->id) }}" class="btn btn-sm btn-warning">Edit</a>

                    // Tombol hapus pakai method DELETE
                    <form action="{{ route('mahasiswa.destroy', $m->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger"
                            onclick="return confirm('Yakin ingin menghapus?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach

        </table>
    </div>
</div>
@endsection
