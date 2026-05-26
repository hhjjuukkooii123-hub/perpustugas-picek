<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Models\Peminjaman;
use App\Models\User;
use App\Http\Controllers\admin\KategoriController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\BeritaController;
use App\Models\Notifikasi;
use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;
use App\Helpers\NotifHelper;

/*
|--------------------------------------------------------------------------
| TEST SEMENTARA - HAPUS SETELAH TESTING SELESAI
|--------------------------------------------------------------------------
*/
Route::get('/test-notif', function () {
    NotifHelper::kirim(1, 'info', 'Test', 'Helper berhasil dipanggil');
    return 'Notifikasi dikirim ke user ID 1';
});

/*
|--------------------------------------------------------------------------
| LANDING & AUTH (PUBLIK)
|--------------------------------------------------------------------------
*/
Route::get('/', fn() => redirect()->route('landing'));
Route::get('/landing', fn() => view('uinoakun.landing'))->name('landing');
Route::get('/login', fn() => view('uinoakun.login'))->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::get('/daftar', fn() => view('uinoakun.daftar'))->name('daftar');
Route::post('/daftar', [AuthController::class, 'register'])->name('daftar.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman login admin (TIDAK PERLU LOGIN)
Route::get('/logincuy', fn() => view('admin.logincuy'))->name('logincuy');

/*
|--------------------------------------------------------------------------
| API & OTHER
|--------------------------------------------------------------------------
*/
Route::get('/buku/api/kategori/{kategori}', [BukuController::class, 'apiByKategori'])
    ->name('buku.api.kategori');

/*
|--------------------------------------------------------------------------
| USER (role:user)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:user'])->group(function () {

    // Beranda
    Route::get('/beranda', [BeritaController::class, 'index'])->name('beranda');
    Route::get('/berita/{id}', [BeritaController::class, 'show'])->name('berita.detail');

    // Buku
    Route::get('/buku', [BukuController::class, 'index'])->name('buku');
    Route::get('/buku/kategori/{kategori}', [BukuController::class, 'byKategori'])->name('buku.kategori');
    Route::get('/bukubaru', [BukuController::class, 'bukubaru'])->name('buku.baru');
    Route::get('/buku/{id}', [BukuController::class, 'show'])->name('buku.detail');
    Route::get('/buku/detail/{id}', [BukuController::class, 'detail'])->name('buku.detail');
    
    // Peminjaman
    Route::get('/peminjaman/create/{buku_id}', [PeminjamanController::class, 'create'])->name('peminjaman.create');
    Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::get('/peminjaman/{id}/bukti', [PeminjamanController::class, 'bukti'])->name('peminjaman.bukti');
    Route::get('/bukutelahdipinjam', [PeminjamanController::class, 'bukuDipinjam'])->name('peminjaman.riwayat');
    Route::post('/peminjaman/{id}/kembalikan', [PeminjamanController::class, 'kembalikan'])->name('peminjaman.kembalikan');

    // Notifikasi
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::post('/notifikasi/{id}/read', [NotifikasiController::class, 'markAsRead'])->name('notifikasi.read');
    Route::post('/notifikasi/mark-all-read', [NotifikasiController::class, 'markAllRead'])->name('notifikasi.markAllRead');
    Route::delete('/notifikasi/{id}', [NotifikasiController::class, 'destroy'])->middleware('auth');
    
    // Ulasan
    Route::get('/ulasan', [UlasanController::class, 'index'])->name('ulasan');
    Route::get('/ulasanketik/{id}', [UlasanController::class, 'ketik'])->name('ulasanketik');
    Route::get('/ulasansemua', [UlasanController::class, 'semua'])->name('ulasansemua');
    Route::get('/ulasan/{id}', [UlasanController::class, 'show'])->name('ulasan.detail');
    Route::post('/ulasan', [UlasanController::class, 'store'])->name('ulasan.store');

    // Profile
    Route::get('/profile', fn() => view('uinoakun.profile'))->name('profile');

    // Notifikasi di profil
    Route::get('/profilenotif', [NotifikasiController::class, 'index'])->name('profilenotif');
});

/*
|--------------------------------------------------------------------------
| PETUGAS (role:petugas)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:petugas'])->group(function () {

    Route::get('/dashboord', [DashboardController::class, 'petugas'])->name('dashboard.petugas');
    Route::get('/katalogbuku', [BukuController::class, 'katalog'])->name('katalogbuku');
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman');
    Route::get('/pengembalian', [PengembalianController::class, 'index'])->name('pengembalian');
    Route::post('/pengembalian/{id}', [PengembalianController::class, 'proses'])->name('pengembalian.proses');
    Route::get('/ulasanjay', [UlasanController::class, 'ulasanjay'])->name('ulasanjay');
    Route::get('/profilegas', fn() => view('petugas.profilegas'))->name('profilegas');
});

/*
|--------------------------------------------------------------------------
| ADMIN (role:admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
    Route::get('/managebuku', [BukuController::class, 'manage'])->name('managebuku');
    Route::post('/managebuku', [BukuController::class, 'store'])->name('managebuku.store');
    Route::put('/managebuku/{id}', [BukuController::class, 'update'])->name('managebuku.update');
    Route::delete('/managebuku/{id}', [BukuController::class, 'destroy'])->name('managebuku.destroy');

    Route::get('/pepegesatu', [DashboardController::class, 'pepegesatu'])->name('pepegesatu');
    Route::post('/pepegesatu/tambah', [DashboardController::class, 'tambahPeminjaman'])->name('pepegesatu.tambah');
    
    // PERBAIKAN: route pepegedua sekarang mengirim semua data peminjaman + dropdown user & buku
    Route::get('/pepegedua', function () {
        // Kirim SEMUA peminjaman (termasuk yang sudah dikembalikan)
        $peminjaman = Peminjaman::with(['user', 'buku'])
            ->orderBy('tgl_pinjam', 'desc')
            ->get();

        $totalDipinjam = Peminjaman::whereIn('status', ['dipinjam', 'terlambat'])->count();
        $totalTelat    = Peminjaman::where('status', 'terlambat')->count();
        $totalBlokir   = User::where('status', 'diblokir')->count();

        // Untuk dropdown di modal tambah peminjaman
        $userList = User::where('role', 'user')->orderBy('name')->get(['id', 'name']);
        $bukuList = \App\Models\Buku::where('stok', '>', 0)->orderBy('judul')->get(['id', 'judul', 'stok']);

        return view('admin.pepegedua', compact('peminjaman', 'totalDipinjam', 'totalTelat', 'totalBlokir', 'userList', 'bukuList'));
    })->name('pepegedua');

    Route::get('/pepegetiga', fn() => view('admin.pepegetiga'))->name('pepegetiga');
    Route::get('/user', fn() => view('admin.user'))->name('user');
    Route::get('/petugas', fn() => view('admin.petugas'))->name('petugas');

    Route::get('/ulasanih', [UlasanController::class, 'manage'])->name('ulasanih');
    Route::put('/ulasanih/{id}', [UlasanController::class, 'updateStatus'])->name('ulasanih.update');
    Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
    Route::put('/kategori/{id}', [KategoriController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');
    Route::get('/profilemin', fn() => view('admin.profilemin'))->name('profilemin');

    Route::resource('berita', AdminBeritaController::class)->names([
        'index'   => 'berita.index',
        'create'  => 'berita.create',
        'store'   => 'berita.store',
        'show'    => 'berita.show',
        'edit'    => 'berita.edit',
        'update'  => 'berita.update',
        'destroy' => 'berita.destroy',
    ]);
});

/*
|--------------------------------------------------------------------------
| AUTH UMUM (semua yang sudah login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/upload-photo', [ProfileController::class, 'uploadPhoto'])->name('profile.upload-photo');
});