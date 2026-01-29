@extends('layouts.app')

@section('title','Pendaftaran Mahasiswa')

@section('content')

<div class="container">
    <div class="form-box">

        <h2 style="text-align:center;">Pendaftaran Mahasiswa Baru</h2>

        @if(session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="/pendaftaran">
            @csrf

            <div class="form-group">
                <label>Nama</label>
                <input name="nama">
            </div>

            <div class="form-group">
                <label>NBI</label>
                <input name="nbi">
            </div>

            <div class="form-group">
                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" id="tanggal_lahir">
            </div>

            <div class="form-group">
                <label>Prodi</label>
                <input name="prodi">
            </div>

            <div class="form-group">
                <label>Jurusan</label>
                <input name="jurusan">
            </div>

            <div class="form-group">
                <label>Asal Sekolah</label>
                <input name="asal_sekolah">
            </div>

            <div class="form-group">
                <label>Nilai Akhir</label>
                <input type="number" step="0.01" name="nilai_akhir" id="nilai_akhir">
            </div>

            <button type="submit" id="btn-daftar">Daftar</button>
        </form>
        <script>
        const tgl = document.getElementById('tanggal_lahir');
        const nilai = document.getElementById('nilai_akhir');
        const btn = document.getElementById('btn-daftar');

        function validateForm() {
            let err = false;
            // Tgl lahir cek tahun
            if (tgl.value) {
                let year = parseInt(tgl.value.split('-')[0]);
                if (year > 2008) {
                    tgl.classList.add('is-invalid');
                    err = true;
                } else {
                    tgl.classList.remove('is-invalid');
                }
            }
            // Nilai akhir
            if (nilai.value) {
                if (parseFloat(nilai.value) < 65) {
                    nilai.classList.add('is-invalid');
                    err = true;
                } else {
                    nilai.classList.remove('is-invalid');
                }
            }
            btn.disabled = err;
        }
        tgl.addEventListener('input', validateForm);
        nilai.addEventListener('input', validateForm);
        </script>
        <style>
        .is-invalid {
            border: 2px solid #e63946 !important;
            background: #fff2f2 !important;
        }
        </style>

    </div>
</div>

@endsection
