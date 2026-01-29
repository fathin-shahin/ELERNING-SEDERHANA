@extends('layouts.app')

@section('title','Edit Artikel')

@section('content')
<div class="container">
    <h2>Edit Artikel</h2>

    @if(session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/admin/artikel/{{ $artikel->id }}/update" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label>Judul</label>
            <input name="judul" value="{{ old('judul', $artikel->judul) }}" required>
        </div>

        <div class="form-group">
            <label>Keterangan Singkat</label>
            <input name="keterangan" value="{{ old('keterangan', $artikel->keterangan) }}" placeholder="Deskripsi singkat artikel">
        </div>

        <div class="form-group">
            <label>Konten Artikel</label>
            <textarea name="konten" rows="5" placeholder="Isi artikel..." required>{{ old('konten', $artikel->konten) }}</textarea>
        </div>

        <div class="form-group">
            <label>Gambar Saat Ini</label>
            @if($artikel->gambar)
                <div style="margin-bottom: 10px;">
                    <img src="/uploads/artikel/{{ $artikel->gambar }}" alt="{{ $artikel->judul }}" style="max-width: 200px; border-radius: 8px;">
                </div>
            @else
                <p style="color: #888; font-size: 14px;">Tidak ada gambar</p>
            @endif
        </div>

        <div class="form-group">
            <label>Ganti Gambar (opsional)</label>
            <input type="file" name="gambar">
            <small style="color: #888; font-size: 12px;">Kosongkan jika tidak ingin mengganti gambar</small>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit">Update Artikel</button>
            <a href="/admin/artikel" class="btn-back">Kembali</a>
        </div>
    </form>
</div>
@endsection

