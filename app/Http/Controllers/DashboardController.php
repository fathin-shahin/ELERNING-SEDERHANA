<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMahasiswa      = DB::table('mahasiswas')->count();
        $pendingMahasiswa    = DB::table('mahasiswas')->where('status', 'pending')->count();
        $disetujuiMahasiswa  = DB::table('mahasiswas')->where('status', 'disetujui')->count();
        $ditolakMahasiswa    = DB::table('mahasiswas')->where('status', 'ditolak')->count();

        $totalArtikel        = DB::table('artikels')->count();
        $artikels            = DB::table('artikels')->orderBy('created_at', 'desc')->get();

        return view('admin.dashboard', [
            'totalMahasiswa'     => $totalMahasiswa,
            'pendingMahasiswa'   => $pendingMahasiswa,
            'disetujuiMahasiswa' => $disetujuiMahasiswa,
            'ditolakMahasiswa'   => $ditolakMahasiswa,
            'totalArtikel'       => $totalArtikel,
            'artikels'           => $artikels,
        ]);
    }
}


