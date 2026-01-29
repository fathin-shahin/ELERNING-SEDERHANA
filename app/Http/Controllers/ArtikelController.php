<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ArtikelController extends Controller
{
    public function index(){
        $data = DB::table('artikels')->get();
        return view('admin.artikel.index',compact('data'));
    }

    public function create(){
        return view('admin.artikel.create');
    }

    public function store(Request $request){
        $request->validate([
            'judul'=>'required',
            'konten'=>'required',
            'keterangan'=>'nullable',
            'gambar'=>'nullable|image|mimes:png,jpg,jpeg|max:2048'
        ]);

        $nama = null;
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $nama = time().'_'.$file->getClientOriginalName();
            $file->move('uploads/artikel',$nama);
        }

        DB::table('artikels')->insert([
            'judul'=>$request->judul,
            'konten'=>$request->konten,
            'keterangan'=>$request->keterangan,
            'gambar'=>$nama
        ]);

        return redirect('/admin/artikel')->with('success','Artikel berhasil ditambahkan');
    }

    public function edit($id){
        $artikel = DB::table('artikels')->where('id', $id)->first();
        if(!$artikel){
            return redirect('/admin/artikel')->with('error', 'Artikel tidak ditemukan');
        }
        return view('admin.artikel.edit', compact('artikel'));
    }

    public function update(Request $request, $id){
        $request->validate([
            'judul'=>'required',
            'konten'=>'required',
            'keterangan'=>'nullable',
            'gambar'=>'nullable|image|mimes:png,jpg,jpeg|max:2048'
        ]);

        $artikel = DB::table('artikels')->where('id', $id)->first();
        if(!$artikel){
            return redirect('/admin/artikel')->with('error', 'Artikel tidak ditemukan');
        }

        $data = [
            'judul' => $request->judul,
            'konten' => $request->konten,
            'keterangan' => $request->keterangan,
        ];

        // Jika ada gambar baru, upload dan hapus gambar lama
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $nama = time().'_'.$file->getClientOriginalName();
            $file->move('uploads/artikel', $nama);
            
            // Hapus gambar lama jika ada
            if($artikel->gambar && file_exists(public_path('uploads/artikel/'.$artikel->gambar))){
                unlink(public_path('uploads/artikel/'.$artikel->gambar));
            }
            
            $data['gambar'] = $nama;
        }

        DB::table('artikels')->where('id', $id)->update($data);

        return redirect('/admin/artikel')->with('success','Artikel berhasil diperbarui');
    }

    public function destroy($id){
        $artikel = DB::table('artikels')->where('id', $id)->first();
        if($artikel && $artikel->gambar && file_exists(public_path('uploads/artikel/'.$artikel->gambar))){
            unlink(public_path('uploads/artikel/'.$artikel->gambar));
        }
        DB::table('artikels')->where('id',$id)->delete();
        return back()->with('success', 'Artikel berhasil dihapus');
    }
}
