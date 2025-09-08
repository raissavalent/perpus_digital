@extends('layouts.app')

@section('content')
<h1>Edit Peminjam</h1>
<form action="{{ route('peminjam.update', $peminjam->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" value="{{ $peminjam->nama }}" required>
    </div>
    <div class="mb-3">
        <label>Kelas</label>
        <input type="text" name="kelas" class="form-control" value="{{ $peminjam->kelas }}">
    </div>
    <div class="mb-3">
        <label>Jurusan</label>
        <input type="text" name="jurusan" class="form-control" value="{{ $peminjam->jurusan }}">
    </div>
    <div class="mb-3">
        <label>No HP</label>
        <input type="text" name="no_hp" class="form-control" value="{{ $peminjam->no_hp }}">
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('peminjam.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection