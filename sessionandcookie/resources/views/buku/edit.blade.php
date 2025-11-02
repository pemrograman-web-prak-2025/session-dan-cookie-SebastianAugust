@extends('layouts.app')

@section('content')
<h2>Edit Buku</h2>

<form method="POST" action="{{ route('buku.update', $buku->id) }}">
    @csrf
    @method('PUT')

    <label>Judul</label>
    <input type="text" name="judul" value="{{ $buku->judul }}" required>

    <label>Penulis</label>
    <input type="text" name="penulis" value="{{ $buku->penulis }}" required>

    <label>Tahun</label>
    <input type="number" name="tahun" value="{{ $buku->tahun }}" required>

    <button type="submit">Perbarui</button>
</form>
@endsection
