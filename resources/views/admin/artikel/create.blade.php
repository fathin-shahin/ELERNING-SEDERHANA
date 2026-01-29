@extends('layouts.app')

@section('title','Upload Artikel')

@section('content')
<div class="container">
    <h2>Upload Artikel</h2>

    @if ($errors->any())
        <div class="alert error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/admin/artikel/store" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label>Judul</label>
            <input name="judul" value="{{ old('judul') }}">
        </div>

        <div class="form-group">
            <label>Keterangan Singkat</label>
            <input name="keterangan" value="{{ old('keterangan') }}" placeholder="Deskripsi singkat artikel">
        </div>

        <div class="form-group">
            <label>Konten Artikel</label>
            <textarea name="konten" rows="5" placeholder="Isi artikel...">{{ old('konten') }}</textarea>
        </div>

        <div class="form-group">
            <label>Gambar (opsional)</label>
            <input type="file" name="gambar">
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit">Upload</button>
            <a href="/admin/artikel" class="btn-back">Kembali</a>
        </div>
    </form>
</div>
@endsection
