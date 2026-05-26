@extends('layouts.app') {{-- sesuaikan dengan layout utama Anda --}}

@section('content')
<div class="container">
    <h1>Kelola Berita</h1>
    <a href="{{ route('admin.berita.create') }}" class="btn btn-primary mb-3">Tambah Berita</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Judul</th>
                <th>Deskripsi Singkat</th>
                <th>Gambar</th>
                <th>Tanggal Publikasi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($beritas as $berita)
            <tr>
                <td>{{ $berita->id }}</td>
                <td>{{ $berita->judul }}</td>
                <td>{{ Str::limit($berita->deskripsi_singkat, 50) }}</td>
                <td>
                    @if($berita->gambar)
                        <img src="{{ asset('storage/' . $berita->gambar) }}" width="80">
                    @else
                        <span class="text-muted">Tidak ada</span>
                    @endif
                </td>
                <td>{{ $berita->tanggal_publikasi->format('d-m-Y') }}</td>
                <td>
                    <a href="{{ route('admin.berita.edit', $berita->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('admin.berita.destroy', $berita->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection