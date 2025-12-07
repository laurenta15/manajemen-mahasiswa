@extends('layout.app')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Daftar Program Studi</h4>
    </div>
    <div class="card-body">
        <a href="{{ route('prodi.create') }}" class="btn btn-success mb-3">+ Tambah Prodi</a>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Prodi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($prodis as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->nama_prodi }}</td>
                    <td>
                        <a href="{{ route('prodi.edit', $p->id) }}" class="btn btn-sm btn-warning">Edit</a>

                        {{-- Tombol hapus pakai form method DELETE --}}
                        <form action="{{ route('prodi.destroy', $p->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
