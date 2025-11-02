@extends('layouts.app')

@section('content')
<h2>Tambah Buku</h2>

<form method="POST" action="{{ route('buku.store') }}">
    @csrf
    <label>Judul</label>
    <input type="text" name="judul" required>

    <label>Penulis</label>
    <input type="text" name="penulis" required>

    <label>Tahun</label>
    <input type="number" name="tahun" required>

    <button type="submit">Simpan</button>
</form>
@endsection
