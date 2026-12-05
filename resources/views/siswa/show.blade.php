@extends('layouts.app')

@section('title', 'Detail Siswa')

@section('content')
    <h2>Detail Siswa</h2>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Nomor Induk</th>
            <td>{{ $siswa->nomor_induk }}</td>
        </tr>
        <tr>
            <th>Nama Lengkap</th>
            <td>{{ $siswa->nama_lengkap }}</td>
        </tr>
        <tr>
            <th>Jenis Kelamin</th>
            <td>{{ $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
        </tr>
        <tr>
            <th>Tempat Lahir</th>
            <td>{{ $siswa->tempat_lahir }}</td>
        </tr>
        <tr>
            <th>Tanggal Lahir</th>
            <td>{{ $siswa->tanggal_lahir->format('d-m-Y') }}</td>
        </tr>
        <tr>
            <th>Alamat</th>
            <td>{!! nl2br(e($siswa->alamat)) !!}</td>
        </tr>
        <tr>
            <th>Nomor Telepon</th>
            <td>{{ $siswa->nomor_telepon }}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>{{ $siswa->email }}</td>
        </tr>
    </table>

    <p>
        <a href="{{ route('siswa.edit', $siswa) }}">Edit</a> |
        <a href="{{ route('siswa.index') }}">Kembali ke Daftar</a>
    </p>

    <form action="{{ route('siswa.destroy', $siswa) }}" method="POST"
        onsubmit="return confirm('Yakin ingin menghapus data ini?')">
        @csrf
        @method('DELETE')
        <button type="submit">Hapus Data</button>
    </form>
@endsection
