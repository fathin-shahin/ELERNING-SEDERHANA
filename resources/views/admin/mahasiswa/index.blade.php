@extends('layouts.app')

@section('title','Data Pendaftaran Mahasiswa')

@section('content')
<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
        <h2 style="margin: 0;">Data Pendaftaran Mahasiswa</h2>
        <a href="/dashboard" class="btn-back">← Kembali ke Dashboard</a>
    </div>

    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif

    <div class="table-wrapper">
        <table class="table-admin">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>NBI</th>
                    <th>Tanggal Lahir</th>
                    <th>Prodi</th>
                    <th>Jurusan</th>
                    <th>Asal Sekolah</th>
                    <th>Nilai Akhir</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $mhs)
                <tr>
                    <td>{{ $mhs->nama }}</td>
                    <td>{{ $mhs->nbi }}</td>
                    <td>{{ $mhs->tanggal_lahir }}</td>
                    <td>{{ $mhs->prodi }}</td>
                    <td>{{ $mhs->jurusan }}</td>
                    <td>{{ $mhs->asal_sekolah }}</td>
                    <td>{{ $mhs->nilai_akhir }}</td>
                    <td>
                        <span class="badge status-{{ $mhs->status }}">
                            {{ ucfirst($mhs->status) }}
                        </span>
                    </td>
                    <td class="table-actions">
                        <a href="/admin/mahasiswa/verif/{{ $mhs->id }}/disetujui" class="btn-link success">Setujui</a>
                        <a href="/admin/mahasiswa/verif/{{ $mhs->id }}/ditolak" class="btn-link warning">Tolak</a>
                        <a href="/admin/mahasiswa/{{ $mhs->id }}/edit" class="btn-link primary">Edit</a>
                        <a href="/admin/mahasiswa/{{ $mhs->id }}/delete" class="btn-link danger btn-delete-mhs" data-nama="{{ $mhs->nama }}">Hapus</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
