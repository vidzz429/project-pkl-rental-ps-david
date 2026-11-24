<?php

use App\Http\Controllers\Admin\PengelolaanKasirController;
use App\Http\Controllers\Admin\PengelolaanUnitPsController;
use App\Http\Controllers\Admin\PengelolaanUnitTvController;
use App\Http\Controllers\Kasir\PengelolaanPenyewaanController;
use App\Http\Controllers\Owner\PengaturanHargaSewaController;
use App\Http\Controllers\Owner\RiwayatPenyewaanController;
use App\Http\Controllers\PengaturanDendaController;
use App\Http\Controllers\PengelolaanTempatController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


// ==================================================
// HALAMAN LOGIN
// ==================================================

Route::get('/', function () {
    return view('auth.login');
});


// ==================================================
// MENGARAHKAN PENGGUNA KE DASHBOARD SESUAI PERAN
// ==================================================

Route::get('/dashboard', function () {
    $pengguna = auth()->user();

    return match ($pengguna->peran) {
        'owner' => redirect()->route('owner.dashboard'),
        'admin' => redirect()->route('admin.dashboard'),
        'cashier' => redirect()->route('kasir.dashboard'),
        default => abort(403, 'Peran akun tidak dikenali.'),
    };
})->middleware('auth')->name('dashboard');


// ==================================================
// ROUTE OWNER
// ==================================================

Route::middleware(['auth', 'peran:owner'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {

        // Dashboard Owner
        Route::get('/dashboard', function () {
            return view('owner.dashboard');
        })->name('dashboard');


        // Riwayat penyewaan
        Route::get('/penyewaan', [RiwayatPenyewaanController::class, 'daftar'])
            ->name('penyewaan.index');


        // ==========================================
        // PENGATURAN HARGA PS
        // ==========================================

        Route::get('/harga-sewa', [PengaturanHargaSewaController::class, 'daftar'])
            ->name('harga-sewa.index');

        Route::get('/harga-sewa/tambah', [PengaturanHargaSewaController::class, 'formulirTambah'])
            ->name('harga-sewa.tambah');

        Route::post('/harga-sewa', [PengaturanHargaSewaController::class, 'simpan'])
            ->name('harga-sewa.simpan');

        Route::get('/harga-sewa/{hargaSewa}/ubah', [PengaturanHargaSewaController::class, 'formulirUbah'])
            ->name('harga-sewa.ubah');

        Route::put('/harga-sewa/{hargaSewa}', [PengaturanHargaSewaController::class, 'perbarui'])
            ->name('harga-sewa.perbarui');


        // ==========================================
        // PENGATURAN HARGA TV
        // ==========================================

        // Halaman Tambah Harga TV
        Route::get('/harga-sewa/tv/tambah', [PengaturanHargaSewaController::class, 'formulirTambahTv'])
            ->name('harga-sewa.tv.tambah');

        // Simpan Harga TV
        Route::post('/harga-sewa/tv', [PengaturanHargaSewaController::class, 'simpanTv'])
            ->name('harga-sewa.tv.simpan');

        // Halaman Ubah Harga TV
        Route::get('/harga-sewa/tv/{hargaTv}/ubah', [PengaturanHargaSewaController::class, 'formulirUbahTv'])
            ->name('harga-sewa.tv.ubah');

        // Perbarui Harga TV
        Route::put('/harga-sewa/tv/{hargaTv}', [PengaturanHargaSewaController::class, 'perbaruiTv'])
            ->name('harga-sewa.tv.perbarui');


        // ==========================================
        // PENGELOLAAN TEMPAT
        // ==========================================

        Route::get('/tempat', [PengelolaanTempatController::class, 'daftar'])
            ->name('tempat.index');

        Route::get('/tempat/tambah', [PengelolaanTempatController::class, 'formulirTambah'])
            ->name('tempat.tambah');

        Route::post('/tempat', [PengelolaanTempatController::class, 'simpan'])
            ->name('tempat.simpan');

        Route::get('/tempat/{tempat}/ubah', [PengelolaanTempatController::class, 'formulirUbah'])
            ->name('tempat.ubah');

        Route::put('/tempat/{tempat}', [PengelolaanTempatController::class, 'perbarui'])
            ->name('tempat.perbarui');

        // PENGATURAN DENDA
        Route::get('/pengaturan-denda', [PengaturanDendaController::class, 'daftar'])
            ->name('pengaturan-denda.index');

        Route::put('/pengaturan-denda', [PengaturanDendaController::class, 'perbarui'])
            ->name('pengaturan-denda.perbarui');
    });


// ==================================================
// ROUTE ADMIN
// ==================================================

Route::middleware(['auth', 'peran:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard Admin
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');


        // ==========================================
        // PENGATURAN HARGA PS
        // ==========================================

        Route::get('/harga-sewa', [PengaturanHargaSewaController::class, 'daftar'])
            ->name('harga-sewa.index');

        Route::get('/harga-sewa/tambah', [PengaturanHargaSewaController::class, 'formulirTambah'])
            ->name('harga-sewa.tambah');

        Route::post('/harga-sewa', [PengaturanHargaSewaController::class, 'simpan'])
            ->name('harga-sewa.simpan');

        Route::get('/harga-sewa/{hargaSewa}/ubah', [PengaturanHargaSewaController::class, 'formulirUbah'])
            ->name('harga-sewa.ubah');

        Route::put('/harga-sewa/{hargaSewa}', [PengaturanHargaSewaController::class, 'perbarui'])
            ->name('harga-sewa.perbarui');


        // ==========================================
        // PENGATURAN HARGA TV
        // ==========================================

        // Halaman Tambah Harga TV
        Route::get('/harga-sewa/tv/tambah', [PengaturanHargaSewaController::class, 'formulirTambahTv'])
            ->name('harga-sewa.tv.tambah');

        // Simpan Harga TV
        Route::post('/harga-sewa/tv', [PengaturanHargaSewaController::class, 'simpanTv'])
            ->name('harga-sewa.tv.simpan');

        // Halaman Ubah Harga TV
        Route::get('/harga-sewa/tv/{hargaTv}/ubah', [PengaturanHargaSewaController::class, 'formulirUbahTv'])
            ->name('harga-sewa.tv.ubah');

        // Perbarui Harga TV
        Route::put('/harga-sewa/tv/{hargaTv}', [PengaturanHargaSewaController::class, 'perbaruiTv'])
            ->name('harga-sewa.tv.perbarui');


        // ==========================================
        // PENGELOLAAN UNIT PS
        // ==========================================

        Route::get('/unit-ps', [PengelolaanUnitPsController::class, 'daftar'])
            ->name('unit-ps.index');

        Route::get('/unit-ps/tambah', [PengelolaanUnitPsController::class, 'formulirTambah'])
            ->name('unit-ps.tambah');

        Route::post('/unit-ps', [PengelolaanUnitPsController::class, 'simpan'])
            ->name('unit-ps.simpan');

        Route::get('/unit-ps/{unitPs}/ubah', [PengelolaanUnitPsController::class, 'formulirUbah'])
            ->name('unit-ps.ubah');

        Route::put('/unit-ps/{unitPs}', [PengelolaanUnitPsController::class, 'perbarui'])
            ->name('unit-ps.perbarui');


        // ==========================================
        // MANAJEMEN KASIR
        // ==========================================

        Route::get('/kasir', [PengelolaanKasirController::class, 'daftar'])
            ->name('kasir.index');

        Route::get('/kasir/tambah', [PengelolaanKasirController::class, 'formulirTambah'])
            ->name('kasir.tambah');

        Route::post('/kasir', [PengelolaanKasirController::class, 'simpan'])
            ->name('kasir.simpan');

        Route::get('/kasir/{kasir}/ubah', [PengelolaanKasirController::class, 'formulirUbah'])
            ->name('kasir.ubah');

        Route::put('/kasir/{kasir}', [PengelolaanKasirController::class, 'perbarui'])
            ->name('kasir.perbarui');

        Route::patch('/kasir/{kasir}/status', [PengelolaanKasirController::class, 'ubahStatus'])
            ->name('kasir.status');


        // ==========================================
        // PENGELOLAAN UNIT TV
        // ==========================================

        Route::get('/unit-tv', [PengelolaanUnitTvController::class, 'daftar'])
            ->name('unit-tv.index');

        Route::get('/unit-tv/tambah', [PengelolaanUnitTvController::class, 'formulirTambah'])
            ->name('unit-tv.tambah');

        Route::post('/unit-tv', [PengelolaanUnitTvController::class, 'simpan'])
            ->name('unit-tv.simpan');

        Route::get('/unit-tv/{unitTv}/ubah', [PengelolaanUnitTvController::class, 'formulirUbah'])
            ->name('unit-tv.ubah');

        Route::put('/unit-tv/{unitTv}', [PengelolaanUnitTvController::class, 'perbarui'])
            ->name('unit-tv.perbarui');


        // ==========================================
        // PENGELOLAAN TEMPAT
        // ==========================================

        Route::get('/tempat', [PengelolaanTempatController::class, 'daftar'])
            ->name('tempat.index');

        Route::get('/tempat/tambah', [PengelolaanTempatController::class, 'formulirTambah'])
            ->name('tempat.tambah');

        Route::post('/tempat', [PengelolaanTempatController::class, 'simpan'])
            ->name('tempat.simpan');

        Route::get('/tempat/{tempat}/ubah', [PengelolaanTempatController::class, 'formulirUbah'])
            ->name('tempat.ubah');

        Route::put('/tempat/{tempat}', [PengelolaanTempatController::class, 'perbarui'])
            ->name('tempat.perbarui');

        // PENGATURAN DENDA
        Route::get('/pengaturan-denda', [PengaturanDendaController::class, 'daftar'])
            ->name('pengaturan-denda.index');

        Route::put('/pengaturan-denda', [PengaturanDendaController::class, 'perbarui'])
            ->name('pengaturan-denda.perbarui');
    });


// ==================================================
// ROUTE KASIR
// ==================================================

Route::middleware(['auth', 'peran:cashier'])
    ->prefix('kasir')
    ->name('kasir.')
    ->group(function () {

        // Dashboard Kasir
        Route::get('/dashboard', function () {
            return view('kasir.dashboard');
        })->name('dashboard');


        // ==========================================
        // DAFTAR PENYEWAAN
        // ==========================================

        Route::get('/penyewaan', [PengelolaanPenyewaanController::class, 'daftar'])
            ->name('penyewaan.index');

        Route::get('/penyewaan/tambah', [PengelolaanPenyewaanController::class, 'formulirTambah'])
            ->name('penyewaan.tambah');

        Route::post('/penyewaan', [PengelolaanPenyewaanController::class, 'simpan'])
            ->name('penyewaan.simpan');


        // Mengakhiri penyewaan otomatis
        Route::post('/penyewaan/{penyewaan}/akhiri-otomatis', [PengelolaanPenyewaanController::class, 'akhiriOtomatis'])
            ->name('penyewaan.akhiri-otomatis');


        // ==========================================
        // PENGEMBALIAN PS
        // ==========================================

        Route::get('/penyewaan/{penyewaan}/pengembalian', [PengelolaanPenyewaanController::class, 'formulirPengembalian'])
            ->name('penyewaan.pengembalian');

        Route::post('/penyewaan/{penyewaan}/pengembalian', [PengelolaanPenyewaanController::class, 'prosesPengembalian'])
            ->name('penyewaan.proses-pengembalian');


        // ==========================================
        // PEMBAYARAN DENDA
        // ==========================================

        Route::get('/penyewaan/{penyewaan}/denda', [PengelolaanPenyewaanController::class, 'formulirBayarDenda'])
            ->name('penyewaan.denda');

        Route::post('/penyewaan/{penyewaan}/denda/lunas', [PengelolaanPenyewaanController::class, 'lunasiDenda'])
            ->name('penyewaan.denda.lunas');

        // KASIR HANYA DAPAT MELIHAT PENGATURAN DENDA
        Route::get('/pengaturan-denda', [PengaturanDendaController::class, 'daftar'])
            ->name('pengaturan-denda.index');
    });


// ==================================================
// ROUTE PROFIL
// ==================================================

Route::middleware('auth')->group(function () {

    // Menampilkan profil
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    // Memperbarui profil
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
});


// ==================================================
// ROUTE AUTENTIKASI BAWAAN BREEZE
// ==================================================

require __DIR__ . '/auth.php';
