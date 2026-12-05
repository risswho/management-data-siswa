@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')
    <h2>Data Siswa</h2>

    <p>
        <a href="{{ route('siswa.create') }}">Tambah Siswa</a>
    </p>

    <form action="{{ route('siswa.index') }}" method="GET">
        <label for="q">Cari</label>
        <input type="text" id="q" name="q" value="{{ request('q') }}"
            placeholder="Nomor induk, nama, atau email">

        <label for="jenis_kelamin">Jenis Kelamin</label>
        <select id="jenis_kelamin" name="jenis_kelamin">
            <option value="">Semua</option>
            <option value="L" @selected(request('jenis_kelamin') === 'L')>Laki-laki</option>
            <option value="P" @selected(request('jenis_kelamin') === 'P')>Perempuan</option>
        </select>

        <button type="submit">Cari</button>

        @if (request()->filled('q') || request()->filled('jenis_kelamin'))
            <a href="{{ route('siswa.index') }}">Reset</a>
        @endif
    </form>

    <p>Menampilkan {{ $siswas->count() }} data.</p>

    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Induk</th>
                <th>Nama Lengkap</th>
                <th>Jenis Kelamin</th>
                <th>Tempat Lahir</th>
                <th>Tanggal Lahir</th>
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
                    <td>{{ $siswa->tempat_lahir }}</td>
                    <td>{{ $siswa->tanggal_lahir->format('d-m-Y') }}</td>
                    <td>{{ $siswa->nomor_telepon }}</td>
                    <td>{{ $siswa->email }}</td>
                    <td>
                        <a href="{{ route('siswa.show', $siswa) }}">Detail</a> |
                        <a href="{{ route('siswa.edit', $siswa) }}">Edit</a> |

                        <form action="{{ route('siswa.destroy', $siswa) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">Belum ada data siswa.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
