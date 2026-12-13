<?php

use App\Http\Controllers\Admin\PengelolaanKasirController;
use App\Http\Controllers\Admin\PengelolaanUnitPsController;
use App\Http\Controllers\Admin\PengelolaanUnitTvController;
use App\Http\Controllers\Kasir\PengelolaanPenyewaanController;
use App\Http\Controllers\Owner\PengaturanHargaSewaController;
use App\Http\Controllers\Owner\RiwayatPenyewaanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengaturanDendaController;
use App\Http\Controllers\PengelolaanTempatController;
use App\Http\Controllers\PengelolaanKeuanganController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// HALAMAN UTAMA
Route::get('/', function () {
    return view('welcome');
})->name('beranda');

// DASHBOARD
Route::get('/dashboard', function () {
    $pengguna = auth()->user();

    return match ($pengguna->peran) {
        'owner' => redirect()->route('owner.dashboard'),
        'admin' => redirect()->route('admin.dashboard'),
        'cashier' => redirect()->route('kasir.dashboard'),
        default => abort(403, 'Peran akun tidak dikenali.'),
    };
})->middleware('auth')->name('dashboard');

// ROUTE OWNER
Route::middleware(['auth', 'peran:owner'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'owner'])
            ->name('dashboard');

        // Riwayat penyewaan
        Route::get('/penyewaan', [RiwayatPenyewaanController::class, 'daftar'])
            ->name('penyewaan.index');

        // DETAIL RIWAYAT PENYEWAAN
        Route::get('/penyewaan/{penyewaan}', [RiwayatPenyewaanController::class, 'detail'])
            ->whereNumber('penyewaan')
            ->name('penyewaan.detail');

        // Harga PS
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

        Route::delete('/harga-sewa/{hargaSewa}', [PengaturanHargaSewaController::class, 'hapus'])
            ->name('harga-sewa.hapus');

        // Harga TV
        Route::get('/harga-sewa/tv/tambah', [PengaturanHargaSewaController::class, 'formulirTambahTv'])
            ->name('harga-sewa.tv.tambah');

        Route::post('/harga-sewa/tv', [PengaturanHargaSewaController::class, 'simpanTv'])
            ->name('harga-sewa.tv.simpan');

        Route::get('/harga-sewa/tv/{hargaTv}/ubah', [PengaturanHargaSewaController::class, 'formulirUbahTv'])
            ->name('harga-sewa.tv.ubah');

        Route::put('/harga-sewa/tv/{hargaTv}', [PengaturanHargaSewaController::class, 'perbaruiTv'])
            ->name('harga-sewa.tv.perbarui');

        // Tempat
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

        Route::patch('/tempat/{tempat}/status', [PengelolaanTempatController::class, 'ubahStatus'])
            ->name('tempat.status');

        // Pengaturan denda
        Route::get('/pengaturan-denda', [PengaturanDendaController::class, 'daftar'])
            ->name('pengaturan-denda.index');

        Route::put('/pengaturan-denda', [PengaturanDendaController::class, 'perbarui'])
            ->name('pengaturan-denda.perbarui');

        // Pendapatan
        Route::get('/keuangan/pendapatan', [PengelolaanKeuanganController::class, 'daftarPendapatan'])
            ->name('keuangan.pendapatan.index');

        // Pengeluaran
        Route::get('/keuangan/pengeluaran', [PengelolaanKeuanganController::class, 'daftarPengeluaran'])
            ->name('keuangan.pengeluaran.index');
    });

// ROUTE ADMIN
Route::middleware(['auth', 'peran:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'admin'])
            ->name('dashboard');

        // Riwayat penyewaan
        Route::get('/penyewaan', [RiwayatPenyewaanController::class, 'daftar'])
            ->name('penyewaan.index');

        // DETAIL RIWAYAT PENYEWAAN
        Route::get('/penyewaan/{penyewaan}', [RiwayatPenyewaanController::class, 'detail'])
            ->whereNumber('penyewaan')
            ->name('penyewaan.detail');

        // Harga PS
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

        Route::delete('/harga-sewa/{hargaSewa}', [PengaturanHargaSewaController::class, 'hapus'])
            ->name('harga-sewa.hapus');

        // Harga TV
        Route::get('/harga-sewa/tv/tambah', [PengaturanHargaSewaController::class, 'formulirTambahTv'])
            ->name('harga-sewa.tv.tambah');

        Route::post('/harga-sewa/tv', [PengaturanHargaSewaController::class, 'simpanTv'])
            ->name('harga-sewa.tv.simpan');

        Route::get('/harga-sewa/tv/{hargaTv}/ubah', [PengaturanHargaSewaController::class, 'formulirUbahTv'])
            ->name('harga-sewa.tv.ubah');

        Route::put('/harga-sewa/tv/{hargaTv}', [PengaturanHargaSewaController::class, 'perbaruiTv'])
            ->name('harga-sewa.tv.perbarui');

        // Unit PS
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

        Route::delete('/unit-ps/{unitPs}', [PengelolaanUnitPsController::class, 'hapus'])
            ->name('unit-ps.hapus');

        // Kasir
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

        // Unit TV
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

        Route::delete('/unit-tv/{unitTv}', [PengelolaanUnitTvController::class, 'hapus'])
            ->name('unit-tv.hapus');

        // Tempat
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

        Route::patch('/tempat/{tempat}/status', [PengelolaanTempatController::class, 'ubahStatus'])
            ->name('tempat.status');

        // Pengaturan denda
        Route::get('/pengaturan-denda', [PengaturanDendaController::class, 'daftar'])
            ->name('pengaturan-denda.index');

        Route::put('/pengaturan-denda', [PengaturanDendaController::class, 'perbarui'])
            ->name('pengaturan-denda.perbarui');

        // Pendapatan
        Route::get('/keuangan/pendapatan', [PengelolaanKeuanganController::class, 'daftarPendapatan'])
            ->name('keuangan.pendapatan.index');

        // Pengeluaran
        Route::get('/keuangan/pengeluaran', [PengelolaanKeuanganController::class, 'daftarPengeluaran'])
            ->name('keuangan.pengeluaran.index');

        Route::get('/keuangan/pengeluaran/tambah', [PengelolaanKeuanganController::class, 'formulirTambahPengeluaran'])
            ->name('keuangan.pengeluaran.tambah');

        Route::post('/keuangan/pengeluaran', [PengelolaanKeuanganController::class, 'simpanPengeluaran'])
            ->name('keuangan.pengeluaran.simpan');
    });

// ROUTE KASIR
Route::middleware(['auth', 'peran:cashier'])
    ->prefix('kasir')
    ->name('kasir.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'kasir'])
            ->name('dashboard');

        Route::get('/penyewaan', [PengelolaanPenyewaanController::class, 'daftar'])
            ->name('penyewaan.index');

        Route::get('/penyewaan/tambah', [PengelolaanPenyewaanController::class, 'formulirTambah'])
            ->name('penyewaan.tambah');

        Route::post('/penyewaan', [PengelolaanPenyewaanController::class, 'simpan'])
            ->name('penyewaan.simpan');

        // Perpanjangan
        Route::get('/penyewaan/{penyewaan}/perpanjangan', [
            PengelolaanPenyewaanController::class,
            'formulirPerpanjangan'
        ])->name('penyewaan.perpanjangan');

        Route::post('/penyewaan/{penyewaan}/perpanjangan', [
            PengelolaanPenyewaanController::class,
            'simpanPerpanjangan'
        ])->name('penyewaan.perpanjangan.simpan');

        // Akhiri otomatis
        Route::post('/penyewaan/{penyewaan}/akhiri-otomatis', [
            PengelolaanPenyewaanController::class,
            'akhiriOtomatis'
        ])->name('penyewaan.akhiri-otomatis');

        // Pengembalian
        Route::get('/penyewaan/{penyewaan}/pengembalian', [
            PengelolaanPenyewaanController::class,
            'formulirPengembalian'
        ])->name('penyewaan.pengembalian');

        Route::post('/penyewaan/{penyewaan}/pengembalian', [
            PengelolaanPenyewaanController::class,
            'prosesPengembalian'
        ])->name('penyewaan.proses-pengembalian');

        // Pembayaran denda
        Route::get('/penyewaan/{penyewaan}/denda', [
            PengelolaanPenyewaanController::class,
            'formulirBayarDenda'
        ])->name('penyewaan.denda');

        Route::post('/penyewaan/{penyewaan}/denda/lunas', [
            PengelolaanPenyewaanController::class,
            'lunasiDenda'
        ])->name('penyewaan.denda.lunas');

        Route::get('/pengaturan-denda', [PengaturanDendaController::class, 'daftar'])
            ->name('pengaturan-denda.index');
    });

// ROUTE DOKUMENTASI PENYEWAAN
Route::middleware(['auth', 'peran:admin,cashier'])->group(function () {

    Route::get(
        '/penyewaan/{penyewaan}/dokumentasi',
        [PengelolaanPenyewaanController::class, 'formulirDokumentasi']
    )->name('kasir.penyewaan.dokumentasi');

    Route::post(
        '/penyewaan/{penyewaan}/dokumentasi',
        [PengelolaanPenyewaanController::class, 'simpanDokumentasi']
    )->name('kasir.penyewaan.dokumentasi.simpan');
});

// MELIHAT FOTO DOKUMENTASI
Route::get(
    '/dokumentasi-penyewaan/{dokumentasi}',
    [PengelolaanPenyewaanController::class, 'lihatDokumentasi']
)
    ->middleware('auth')
    ->name('penyewaan.dokumentasi.lihat');

// MELIHAT BUKTI PENGELUARAN
Route::get(
    '/pengeluaran/{pengeluaran}/bukti',
    [PengelolaanKeuanganController::class, 'lihatBuktiPengeluaran']
)
    ->middleware(['auth', 'peran:owner,admin'])
    ->whereNumber('pengeluaran')
    ->name('pengeluaran.bukti.lihat');

// PROFIL
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
});

// AUTENTIKASI BREEZE
require __DIR__ . '/auth.php';