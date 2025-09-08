@extends('layouts.app')

@section('content')
<h1>Daftar Peminjam</h1>
<a href="{{ route('peminjam.create') }}" class="btn btn-success mb-3">+ Tambah Peminjam</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Jurusan</th>
            <th>No HP</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($peminjam as $p)
        <tr>
            <td>{{ $p->nama }}</td>
            <td>{{ $p->kelas }}</td>
            <td>{{ $p->jurusan }}</td>
            <td>{{ $p->no_hp }}</td>
            <td>
                <a href="{{ route('peminjam.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('peminjam.destroy', $p->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center">Belum ada data peminjam</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection