@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $buku ? 'Edit Buku' : 'Tambah Buku' }}</h1>
    <form action="{{ $buku ? route('admin.buku.update', $buku->id) : route('admin.buku.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($buku) @method('PUT') @endif

        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="judul" class="form-control" value="{{ old('judul', $buku->judul ?? '') }}" required>
        </div>
        <div class="mb-3">
            <label>Genre</label>
            <input type="text" name="genre" class="form-control" value="{{ old('genre', $buku->genre ?? '') }}" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi Singkat</label>
            <textarea name="deskripsi_singkat" class="form-control" rows="3" required>{{ old('deskripsi_singkat', $buku->deskripsi_singkat ?? '') }}</textarea>
        </div>
        <div class="mb-3">
            <label>Tagline</label>
            <textarea name="tagline" class="form-control" rows="3">{{ old('tagline', $buku->tagline ?? '') }}</textarea>
        </div>
        <div class="mb-3">
            <label>Gambar Cover</label>
            @if($buku && $buku->gambar)
                <div class="mb-2"><img src="{{ asset('storage/'.$buku->gambar) }}" width="100"></div>
            @endif
            <input type="file" name="gambar" class="form-control" accept="image/*">
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('admin.buku.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection