<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Aplikasi Data Siswa')</title>
</head>
<body>

    <h1>Aplikasi Manajemen Data Siswa</h1>

    <nav>
        <a href="{{ route('dashboard') }}">Dashboard</a> |
        <a href="{{ route('siswa.index') }}">Data Siswa</a> |
        <a href="{{ route('siswa.create') }}">Tambah Siswa</a>

        @auth
            | Login sebagai: {{ auth()->user()->username }}

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @endauth
    </nav>

    <hr>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <p>Terdapat kesalahan pada input. Silakan periksa kembali.</p>
    @endif

    @yield('content')

</body>
</html>
