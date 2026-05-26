@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $berita ? 'Edit Berita' : 'Tambah Berita' }}</h1>

    <form action="{{ $berita ? route('admin.berita.update', $berita->id) : route('admin.berita.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($berita)
            @method('PUT')
        @endif

        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="judul" class="form-control" value="{{ old('judul', $berita->judul ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label>Deskripsi Singkat</label>
            <textarea name="deskripsi_singkat" class="form-control" rows="3" required>{{ old('deskripsi_singkat', $berita->deskripsi_singkat ?? '') }}</textarea>
        </div>

        <div class="mb-3">
            <label>Gambar (opsional)</label>
            @if($berita && $berita->gambar)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $berita->gambar) }}" width="150">
                    <p class="text-muted">Kosongkan jika tidak ingin mengganti</p>
                </div>
            @endif
            <input type="file" name="gambar" class="form-control" accept="image/*">
        </div>

        <div class="mb-3">
            <label>Tanggal Publikasi</label>
            <input type="date" name="tanggal_publikasi" class="form-control" value="{{ old('tanggal_publikasi', $berita->tanggal_publikasi ?? date('Y-m-d')) }}" required>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('admin.berita.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection