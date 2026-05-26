@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Kelola Buku</h1>
    <a href="{{ route('admin.buku.create') }}" class="btn btn-primary mb-3">Tambah Buku</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr><th>ID</th><th>Judul</th><th>Genre</th><th>Cover</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @foreach($bukus as $buku)
            <tr>
                <td>{{ $buku->id }}</td>
                <td>{{ $buku->judul }}</td>
                <td>{{ $buku->genre }}</td>
                <td>
                    @if($buku->gambar)
                        <img src="{{ asset('storage/'.$buku->gambar) }}" width="60">
                    @else
                        <span class="text-muted">No image</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.buku.edit', $buku->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('admin.buku.destroy', $buku->id) }}" method="POST" style="display:inline-block;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                    </form>
                 </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection