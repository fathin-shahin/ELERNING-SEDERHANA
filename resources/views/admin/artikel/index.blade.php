@extends('layouts.app')

@section('title','Data Artikel')

@section('content')
<div class="container">
    <div class="artikel-header" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;flex-wrap:wrap;gap:8px;">
        <h2 style="flex:1;text-align:center;margin:0;font-size:34px;font-weight:800;color:#002b6a;text-shadow:1px 2px 18px #fff, 0 2px 5px rgba(0,0,80,0.11);letter-spacing:1px;">Data Artikel</h2>
        <a href="/dashboard" class="btn-back" style="font-size:17px;display:flex;align-items:center;gap:6px;padding:13px 25px;">
            <span style="font-size:24px;line-height:0;">&#8592;</span> Kembali ke Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    <a href="/admin/artikel/create" class="btn-primary">Upload Baru</a>

    <div class="table-wrapper" style="margin-top:16px;">
        <table class="table-admin">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Keterangan</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $a)
                <tr>
                    <td>{{ $a->judul }}</td>
                    <td>{{ $a->keterangan }}</td>
                    <td>
                        @if($a->gambar)
                            <img src="/uploads/artikel/{{ $a->gambar }}" width="80">
                        @else
                            -
                        @endif
                    </td>
                    <td class="table-actions">
                        <a href="/admin/artikel/{{ $a->id }}/edit" class="btn-link primary">Edit</a>
                        <a href="/admin/artikel/delete/{{ $a->id }}" class="btn-link danger btn-delete-artikel" data-judul="{{ $a->judul }}">Hapus</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
