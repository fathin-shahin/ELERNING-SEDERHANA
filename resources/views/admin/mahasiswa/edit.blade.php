@extends('layouts.app')

@section('title','Edit Data Mahasiswa')

@section('content')
<div class="container">
    <div class="form-box">
        <h2 style="text-align:center;">Edit Data Mahasiswa</h2>

        @if ($errors->any())
            <div class="alert error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="/admin/mahasiswa/{{ $mhs->id }}/update">
            @csrf

            <div class="form-group">
                <label>Nama</label>
                <input name="nama" value="{{ old('nama', $mhs->nama) }}">
            </div>

            <div class="form-group">
                <label>NBI</label>
                <input name="nbi" value="{{ old('nbi', $mhs->nbi) }}">
            </div>

            <div class="form-group">
                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $mhs->tanggal_lahir) }}">
            </div>

            <div class="form-group">
                <label>Prodi</label>
                <input name="prodi" value="{{ old('prodi', $mhs->prodi) }}">
            </div>

            <div class="form-group">
                <label>Jurusan</label>
                <input name="jurusan" value="{{ old('jurusan', $mhs->jurusan) }}">
            </div>

            <div class="form-group">
                <label>Asal Sekolah</label>
                <input name="asal_sekolah" value="{{ old('asal_sekolah', $mhs->asal_sekolah) }}">
            </div>

            <div class="form-group">
                <label>Nilai Akhir</label>
                <input type="number" step="0.01" name="nilai_akhir" value="{{ old('nilai_akhir', $mhs->nilai_akhir) }}">
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit">Simpan Perubahan</button>
                <a href="/admin/mahasiswa" class="btn-back">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection


