<?php

use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

Route::get('/', function(){
    return redirect('/pendaftaran');
});

// LOGIN ADMIN
Route::get('/login', function () {
    return view('auth.login');
})->name('login');
Route::post('/login', function(Request $request) {
    if(Auth::attempt($request->only('email','password'))){
        return redirect('/dashboard');
    }
    return back();
});
Route::get('/logout', function(){
    Auth::logout();
    return redirect('/login');
});

// DASHBOARD ADMIN
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth','admin']);

// FORM PENDAFTARAN MAHASISWA (PUBLIC)
Route::get('/pendaftaran',[MahasiswaController::class,'create']);
Route::post('/pendaftaran',[MahasiswaController::class,'store']);

// ADMIN VALIDASI MAHASISWA
Route::middleware(['auth','admin'])->group(function(){
    Route::get('/admin/mahasiswa',[MahasiswaController::class,'index']);
    Route::get('/admin/mahasiswa/verif/{id}/{status}',[MahasiswaController::class,'verif']);

    // CRUD data pendaftaran mahasiswa
    Route::get('/admin/mahasiswa/{id}/edit',[MahasiswaController::class,'edit']);
    Route::post('/admin/mahasiswa/{id}/update',[MahasiswaController::class,'update']);
    Route::get('/admin/mahasiswa/{id}/delete',[MahasiswaController::class,'destroy']);

    // CRUD ARTIKEL
    Route::get('/admin/artikel',[ArtikelController::class,'index']);
    Route::get('/admin/artikel/create',[ArtikelController::class,'create']);
    Route::post('/admin/artikel/store',[ArtikelController::class,'store']);
    Route::get('/admin/artikel/{id}/edit',[ArtikelController::class,'edit']);
    Route::post('/admin/artikel/{id}/update',[ArtikelController::class,'update']);
    Route::get('/admin/artikel/delete/{id}',[ArtikelController::class,'destroy']);
});


