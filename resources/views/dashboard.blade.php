@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h2>Dashboard</h2>

    <p>Selamat datang, {{ auth()->user()->username }}!</p>

    <p>Total Siswa: {{ $totalSiswa ?? 0 }}</p>
    <p>Siswa Laki-laki: {{ $siswaLaki ?? 0 }}</p>
    <p>Siswa Perempuan: {{ $siswaPerempuan ?? 0 }}</p>

    <p>
        <a href="{{ route('siswa.index') }}">Lihat Semua Data Siswa</a> |
        <a href="{{ route('siswa.create') }}">Tambah Siswa</a>
    </p>

    <h3>5 Siswa Terbaru</h3>

    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Induk</th>
                <th>Nama Lengkap</th>
                <th>Jenis Kelamin</th>
                <th>Nomor Telepon</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($siswas as $siswa)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $siswa->nomor_induk }}</td>
                    <td>{{ $siswa->nama_lengkap }}</td>
                    <td>{{ $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                    <td>{{ $siswa->nomor_telepon }}</td>
                    <td>{{ $siswa->email }}</td>
                    <td><a href="{{ route('siswa.show', $siswa) }}">Detail</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada data siswa.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
