@extends('layouts.app')

@section('title','Dashboard Admin')

@section('content')
<div class="container">
    <h1 style="text-align:center; font-size:40px; font-weight:800; color:#002b6a; margin-bottom:10px; text-shadow:1px 2px 20px #fff, 0 2px 5px rgba(0,0,80,0.13); letter-spacing:1px;">Dashboard Admin</h1>
    <p style="text-align:center;margin-bottom:36px;">
        <span style="background:rgba(255,255,255,0.75); color:#1a237e; font-size:22px; font-weight:700; padding:8px 18px; border-radius:14px; box-shadow:0 2px 10px rgba(0,0,0,.04); text-shadow:0 2px 10px #fff; letter-spacing:.2px;">Ringkasan sistem pendaftaran dan artikel.</span>
    </p>

    <div class="dashboard-cards">
        <div class="card">
            <h3>Total Pendaftar</h3>
            <p class="card-number">{{ $totalMahasiswa }}</p>
            <a href="/admin/mahasiswa" class="card-link">Lihat semua pendaftar</a>
        </div>

        <div class="card">
            <h3>Menunggu Konfirmasi</h3>
            <p class="card-number">{{ $pendingMahasiswa }}</p>
            <a href="/admin/mahasiswa" class="card-link">Proses verifikasi</a>
        </div>

        <div class="card">
            <h3>Disetujui</h3>
            <p class="card-number">{{ $disetujuiMahasiswa }}</p>
        </div>

        <div class="card">
            <h3>Ditolak</h3>
            <p class="card-number">{{ $ditolakMahasiswa }}</p>
        </div>

        <div class="card">
            <h3>Total Artikel</h3>
            <p class="card-number">{{ $totalArtikel }}</p>
            <a href="/admin/artikel" class="card-link">Kelola artikel</a>
        </div>
    </div>

    <div class="dashboard-articles">
        <h2 style="margin-top: 32px; margin-bottom: 16px; color: #002b6a;">Artikel Terbaru</h2>
        
        @if($artikels->count() > 0)
            <div class="articles-grid">
                @foreach($artikels as $artikel)
                <div class="article-card">
                    @if($artikel->gambar)
                        <div class="article-image">
                            <img src="/uploads/artikel/{{ $artikel->gambar }}" alt="{{ $artikel->judul }}">
                        </div>
                    @endif
                    <div class="article-content">
                        <h3>{{ $artikel->judul }}</h3>
                        @if($artikel->keterangan)
                            <p class="article-keterangan">{{ $artikel->keterangan }}</p>
                        @endif
                        <p class="article-konten">{{ Str::limit($artikel->konten, 150) }}</p>
                        <div class="article-meta">
                            <span class="article-date">{{ \Carbon\Carbon::parse($artikel->created_at)->format('d M Y') }}</span>
                            <a href="/admin/artikel" class="article-link">Kelola →</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="alert" style="background: rgba(255,255,255,0.4); padding: 20px; border-radius: 12px; text-align: center;">
                <p>Belum ada artikel. <a href="/admin/artikel/create" style="color: #006bff; font-weight: 600;">Upload artikel pertama</a></p>
            </div>
        @endif
    </div>
</div>
@endsection


