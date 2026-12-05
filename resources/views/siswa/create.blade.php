@extends('layouts.app')

@section('title', 'Tambah Siswa')

@section('content')
    <h2>Tambah Data Siswa</h2>

    <form action="{{ route('siswa.store') }}" method="POST">
        @csrf

        @include('siswa._form')

        <br>

        <button type="submit">Simpan</button>
        <a href="{{ route('siswa.index') }}">Batal</a>
    </form>
@endsection
