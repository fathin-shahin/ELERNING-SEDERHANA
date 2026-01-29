<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    public function create()
    {
        return view('mahasiswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'=>'required|min:3',
            'nbi'=>'required|unique:mahasiswas',
            'tanggal_lahir'=>'required|date|before_or_equal:2008-12-31',
            'prodi'=>'required',
            'jurusan'=>'required',
            'asal_sekolah'=>'required',
            'nilai_akhir'=>'required|numeric|min:65|max:100',
        ], [
            'tanggal_lahir.before_or_equal' => 'Tahun lahir minimal 2008!',
            'nilai_akhir.min' => 'Nilai tidak valid, minimal 65!'
        ]);

        DB::table('mahasiswas')->insert([
            'nama'=>$request->nama,
            'nbi'=>$request->nbi,
            'tanggal_lahir'=>$request->tanggal_lahir,
            'prodi'=>$request->prodi,
            'jurusan'=>$request->jurusan,
            'asal_sekolah'=>$request->asal_sekolah,
            'nilai_akhir'=>$request->nilai_akhir,
            'status'=>'pending'
        ]);

        return back()->with('success','Pendaftaran berhasil, tunggu verifikasi admin.');
    }

    public function index()
    {
        $data = DB::table('mahasiswas')->get();
        return view('admin.mahasiswa.index',compact('data'));
    }

    public function verif($id,$status)
    {
        DB::table('mahasiswas')
        ->where('id',$id)
        ->update(['status'=>$status]);

        return back()->with('success','Status mahasiswa berhasil diperbarui');
    }

    public function edit($id)
    {
        $mhs = DB::table('mahasiswas')->where('id', $id)->first();

        if (!$mhs) {
            return back()->with('error', 'Data mahasiswa tidak ditemukan');
        }

        return view('admin.mahasiswa.edit', compact('mhs'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'=>'required|min:3',
            'nbi'=>'required|unique:mahasiswas,nbi,'.$id,
            'tanggal_lahir'=>'required',
            'prodi'=>'required',
            'jurusan'=>'required',
            'asal_sekolah'=>'required',
            'nilai_akhir'=>'required|numeric|min:0|max:100'
        ]);

        DB::table('mahasiswas')
            ->where('id', $id)
            ->update([
                'nama'=>$request->nama,
                'nbi'=>$request->nbi,
                'tanggal_lahir'=>$request->tanggal_lahir,
                'prodi'=>$request->prodi,
                'jurusan'=>$request->jurusan,
                'asal_sekolah'=>$request->asal_sekolah,
                'nilai_akhir'=>$request->nilai_akhir,
            ]);

        return redirect('/admin/mahasiswa')->with('success', 'Data mahasiswa berhasil diperbarui');
    }

    public function destroy($id)
    {
        DB::table('mahasiswas')->where('id', $id)->delete();

        return back()->with('success', 'Data mahasiswa berhasil dihapus');
    }
}
