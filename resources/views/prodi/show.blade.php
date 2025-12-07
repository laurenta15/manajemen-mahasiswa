@extends('layout.app')

@section('content')
<div class="card">
    <div class="card-header bg-info text-white">
        <h4 class="mb-0">Detail Program Studi</h4>
    </div>
    <div class="card-body">
        <h5><strong>Nama Prodi:</strong> {{ $prodi->nama_prodi }}</h5>
        <p><strong>Dibuat pada:</strong> {{ $prodi->created_at->format('d M Y') }}</p>

        <hr>
        <h5>Daftar Mahasiswa:</h5>
        @if ($prodi->mahasiswas->isEmpty())
            <p class="text-muted">Belum ada mahasiswa di prodi ini.</p>
        @else
            <table class="table table-bordered">
                <tr>
                    <th>Nama</th>
                    <th>NPM</th>
                    <th>Email</th>
                    <th>Alamat</th>
                </tr>
                @foreach ($prodi->mahasiswas as $mhs)
                <tr>
                    <td>{{ $mhs->nama }}</td>
                    <td>{{ $mhs->npm }}</td>
                    <td>{{ $mhs->email }}</td>
                    <td>{{ $mhs->alamat }}</td>
                </tr>
                @endforeach
            </table>
        @endif

        <a href="/prodi" class="btn btn-secondary mt-3">Kembali</a>
    </div>
</div>
@endsection
