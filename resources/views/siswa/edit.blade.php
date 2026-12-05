@extends('layouts.app')

@section('title', 'Edit Siswa')

@section('content')
    <h2>Edit Data Siswa</h2>

    <form action="{{ route('siswa.update', $siswa) }}" method="POST">
        @csrf
        @method('PUT')

        @include('siswa._form', ['siswa' => $siswa])

        <br>

        <button type="submit">Update</button>
        <a href="{{ route('siswa.index') }}">Batal</a>
    </form>
@endsection
