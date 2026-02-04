<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Artisan;

route::get('/',[HomeController::class,'index']);
Route::get('/home', [AdminController::class, 'index'])->name('home');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::middleware(['admin'])->group(function () {
    Route::get('/run-check-peminjaman', function () {
    Artisan::call('check:peminjaman');
    return "Notifikasi peminjaman berhasil dibuat.";
});
    
    Route::get('/pengguna', [AdminController::class, 'pengguna'])->name('pengguna');
    Route::get('/tambah_user', [AdminController::class, 'tambah_user']);
    Route::post('/simpan_user', [AdminController::class, 'simpan_user']);
    Route::get('/edit_user/{id}', [AdminController::class, 'edit_user']);
    Route::post('/update_user/{id}', [AdminController::class, 'update_user']);
    Route::get('/edit_password_user/{id}', [AdminController::class, 'edit_password_user']);
    Route::post('/update_password_user/{id}', [AdminController::class, 'update_password_user']);
    Route::get('/hapus_user/{id}', [AdminController::class, 'hapus_user']);
    Route::get('/pengguna/terhapus', [AdminController::class, 'pengguna_terhapus']);
    Route::get('/restore_user/{id}', [AdminController::class, 'restore_user']);
    Route::get('/force_delete_user/{id}', [AdminController::class, 'force_delete_user']);


    Route::get('/halaman_kategori', [AdminController::class, 'halaman_kategori']);
    Route::get('/kategori/tambah', [AdminController::class, 'form_tambah_kategori']);
    Route::post('/tambah_kategori', [AdminController::class, 'tambah_kategori']);
    Route::get('/hapus_kategori/{id}', [AdminController::class, 'hapus_kategori']);
    Route::get('/kategori/terhapus', [AdminController::class, 'kategori_terhapus']);
    Route::get('/kategori/restore/{id}', [AdminController::class, 'restore_kategori']);
    Route::get('/kategori/force-delete/{id}', [AdminController::class, 'force_delete_kategori']);
    Route::get('/edit_kategori/{id}', [AdminController::class, 'edit_kategori']);
    Route::post('/update_kategori/{id}', [AdminController::class, 'update_kategori']);


    Route::get('/tambah_buku', [AdminController::class, 'tambah_buku']);
    Route::post('/store_buku', [AdminController::class, 'store_buku']);
    Route::get('/lihat_buku', [AdminController::class, 'lihat_buku']);
    Route::get('/hapus_buku/{id}', [AdminController::class, 'hapus_buku']);
    Route::get('/buku/terhapus', [AdminController::class, 'buku_terhapus']);
    Route::get('/buku/restore/{id}', [AdminController::class, 'restore_buku']);
    Route::get('/buku/force-delete/{id}', [AdminController::class, 'force_delete_buku']);
    Route::get('/edit_buku/{id}', [AdminController::class, 'edit_buku']);
    Route::post('/update_buku/{id}', [AdminController::class, 'update_buku']);

    Route::get('/riwayat_pinjam', [AdminController::class, 'riwayat_pinjam']);
    Route::get('/permintaan_pinjam', [AdminController::class, 'permintaan_pinjam']);
    Route::get('/buku_disetujui/{id}', [AdminController::class, 'buku_disetujui']);
    Route::get('/buku_ditolak/{id}', [AdminController::class, 'buku_ditolak']);
    Route::get('/pengembalian_manual/{id}', [AdminController::class, 'pengembalian_manual']);
    Route::get('/hapus_pinjam/{id}', [AdminController::class, 'hapus_pinjam']);
    Route::get('/pinjam/terhapus', [AdminController::class, 'pinjam_terhapus']);
    Route::get('/restore_pinjam/{id}', [AdminController::class, 'restore_pinjam']);
    Route::get('/force_delete_pinjam/{id}', [AdminController::class, 'force_delete_pinjam']);
    Route::get('/konfirmasi_pengembalian/{id}', [AdminController::class, 'konfirmasi_pengembalian']);


});

Route::get('/detail_buku/{id}', [HomeController::class, 'detail_buku']);
Route::get('/jelajah', [HomeController::class, 'jelajah']);
Route::get('/kontak', [HomeController::class, 'kontak']);
Route::get('/tentang', [HomeController::class, 'tentang']);

Route::middleware(['auth', 'user', 'check.user.ban'])->group(function () {

    Route::get('/pinjam/{id}', [HomeController::class, 'form_pinjam_buku']);
    Route::post('/pinjam', [HomeController::class, 'pinjam_buku']);
    Route::get('/batal_pinjam/{id}', [HomeController::class, 'batal_pinjam']);
    Route::get('/riwayat_buku', [HomeController::class, 'riwayat_buku']);
    Route::post('/kembalikan_buku_user/{id}', [HomeController::class, 'kembalikan_buku_user']);

    Route::get('/run-check-peminjaman', function () {
    Artisan::call('check:peminjaman');
    return "Notifikasi peminjaman berhasil dibuat.";
});

});
