@extends('layout.app')

@section('content')
<div class="card">
    <div class="card-header bg-info text-white">
        <h4 class="mb-0">Detail Mahasiswa</h4>
    </div>
    <div class="card-body">
        <table class="table table-striped">
            <tr>
                <th>Nama</th>
                <td>{{ $mahasiswa->nama }}</td>
            </tr>
            <tr>
                <th>NPM</th>
                <td>{{ $mahasiswa->npm }}</td>
            </tr>
            <tr>
                <th>Program Studi</th>
                <td>{{ $mahasiswa->prodi->nama_prodi }}</td>
            </tr>
            <tr>
                <th>Alamat</th>
                <td>{{ $mahasiswa->alamat }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $mahasiswa->email }}</td>
            </tr>
            <tr>
                <th>Tanggal Ditambahkan</th>
                <td>{{ $mahasiswa->created_at->format('d M Y') }}</td>
            </tr>
        </table>

        <a href="/mahasiswa" class
