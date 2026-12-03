<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\HargaSewa;
use App\Models\HargaTv;
use App\Models\UnitPs;
use App\Models\UnitTv;
use App\Models\Penyewaan;
use App\Models\RiwayatHarga;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PengaturanHargaSewaController extends Controller
{
    // Menentukan route sesuai peran akun.
    private function prefix(): string
    {
        return auth()->user()->peran === 'owner'
            ? 'owner'
            : 'admin';
    }

    // Menentukan penempatan berdasarkan jenis penyewaan.
    private function penempatanSewa(string $jenisSewa): string
    {
        return $jenisSewa;
    }

    // Mengambil jenis PS yang belum memiliki harga.
    private function ambilJenisPsUntukSewa(string $jenisSewa)
    {
        $jenisSudahDiatur = HargaSewa::where(
            'jenis_sewa',
            $jenisSewa
        )->pluck('jenis_ps')->all();

        return UnitPs::where(
            'penempatan',
            $this->penempatanSewa($jenisSewa)
        )
            ->where('status', '!=', 'nonaktif')
            ->whereNotNull('jenis_ps')
            ->where('jenis_ps', '!=', '')
            ->select('jenis_ps')
            ->distinct()
            ->orderBy('jenis_ps')
            ->pluck('jenis_ps')
            ->reject(fn ($jenis) => in_array(
                $jenis,
                $jenisSudahDiatur,
                true
            ))
            ->values();
    }

    // Memeriksa apakah harga PS sedang dipakai.
    private function hargaPsSedangDipakai(HargaSewa $hargaSewa): bool
    {
        return Penyewaan::where(
            'harga_sewa_id',
            $hargaSewa->id
        )
            ->where('status_penyewaan', 'berjalan')
            ->exists();
    }

    // Memeriksa apakah harga PS pernah dipakai.
    private function hargaPsPernahDipakai(HargaSewa $hargaSewa): bool
    {
        return Penyewaan::where(
            'harga_sewa_id',
            $hargaSewa->id
        )->exists();
    }

    // Memeriksa apakah harga TV sedang dipakai.
    private function hargaTvSedangDipakai(HargaTv $hargaTv): bool
    {
        return Penyewaan::where('jenis_sewa', 'dibawa_pulang')
            ->where('status_penyewaan', 'berjalan')
            ->whereHas('unitTv', function ($query) use ($hargaTv) {
                $query->where(
                    'ukuran_inci',
                    $hargaTv->ukuran_inci
                );
            })
            ->exists();
    }

    // Memeriksa apakah harga TV pernah dipakai.
    private function hargaTvPernahDipakai(HargaTv $hargaTv): bool
    {
        return Penyewaan::where('jenis_sewa', 'dibawa_pulang')
            ->whereHas('unitTv', function ($query) use ($hargaTv) {
                $query->where(
                    'ukuran_inci',
                    $hargaTv->ukuran_inci
                );
            })
            ->exists();
    }

    // Mencatat perubahan harga.
    private function catatRiwayat(
        string $jenisBarang,
        string $namaBarang,
        ?string $jenisSewa,
        $hargaLama,
        $hargaBaru,
        string $aksi
    ): void {
        RiwayatHarga::create([
            'jenis_barang' => $jenisBarang,
            'nama_barang' => $namaBarang,
            'jenis_sewa' => $jenisSewa,
            'harga_lama' => $hargaLama,
            'harga_baru' => $hargaBaru,
            'aksi' => $aksi,
            'diubah_oleh' => auth()->id(),
        ]);
    }

    // Mengambil ukuran TV yang belum memiliki harga.
    // Ukuran yang sedang diedit tetap ditampilkan.
    private function ambilDaftarUkuranTv(?int $ukuranSaatIni = null)
    {
        $tvPerUkuran = UnitTv::where(
            'penempatan',
            'dibawa_pulang'
        )
            ->where('status', '!=', 'nonaktif')
            ->whereNotNull('ukuran_inci')
            ->select('ukuran_inci', 'merek_tv')
            ->orderBy('ukuran_inci')
            ->orderBy('merek_tv')
            ->get()
            ->groupBy(fn ($tv) => (int) $tv->ukuran_inci);

        $ukuranSudahDiatur = HargaTv::pluck('ukuran_inci')
            ->map(fn ($ukuran) => (int) $ukuran)
            ->all();

        $daftar = $tvPerUkuran->map(function ($daftarTv, $ukuran) {
            return [
                'ukuran_inci' => (int) $ukuran,
                'merek_tv' => $daftarTv
                    ->pluck('merek_tv')
                    ->filter()
                    ->unique()
                    ->sort()
                    ->values()
                    ->all(),
            ];
        });

        $daftar = $daftar->reject(function ($item) use (
            $ukuranSudahDiatur,
            $ukuranSaatIni
        ) {
            return in_array(
                $item['ukuran_inci'],
                $ukuranSudahDiatur,
                true
            ) && $item['ukuran_inci'] !== $ukuranSaatIni;
        });

        if (
            $ukuranSaatIni !== null &&
            !$daftar->contains('ukuran_inci', $ukuranSaatIni)
        ) {
            $daftar->push([
                'ukuran_inci' => $ukuranSaatIni,
                'merek_tv' => [],
            ]);
        }

        return $daftar->sortBy('ukuran_inci')->values();
    }

    // Menampilkan halaman pengaturan harga.
    public function daftar(): View
    {
        $daftar_harga = HargaSewa::orderBy('jenis_sewa')
            ->orderBy('jenis_ps')
            ->get();

        // Mengambil informasi unit PS.
        foreach ($daftar_harga as $harga) {

            $unitPs = UnitPs::where(
                'jenis_ps',
                $harga->jenis_ps
            )
                ->where('penempatan', $harga->jenis_sewa)
                ->orderBy('kode_ps')
                ->get();

            $harga->setAttribute(
                'kode_unit',
                $unitPs->pluck('kode_ps')->implode(', ')
            );

            $harga->setAttribute(
                'status_unit',
                $unitPs->contains(
                    fn ($unit) => $unit->status !== 'nonaktif'
                ) ? 'aktif' : 'nonaktif'
            );

            $harga->setAttribute(
                'sedang_dipakai',
                $this->hargaPsSedangDipakai($harga)
            );

            $harga->setAttribute(
                'pernah_dipakai',
                $this->hargaPsPernahDipakai($harga)
            );
        }

        // Mengambil daftar harga TV.
        $daftar_harga_tv = HargaTv::orderBy('ukuran_inci')
            ->get();

        // Mengambil merek TV berdasarkan ukuran.
        $tvPerUkuran = UnitTv::where(
            'penempatan',
            'dibawa_pulang'
        )
            ->select('ukuran_inci', 'merek_tv')
            ->orderBy('ukuran_inci')
            ->orderBy('merek_tv')
            ->get()
            ->groupBy(fn ($tv) => (int) $tv->ukuran_inci);

        $daftar_merek_tv = $tvPerUkuran->map(function ($daftarTv) {
            return $daftarTv
                ->pluck('merek_tv')
                ->filter()
                ->unique()
                ->sort()
                ->values()
                ->implode(', ');
        });

        // Menghitung status harga TV.
        foreach ($daftar_harga_tv as $hargaTv) {

            $adaUnitAktif = UnitTv::where(
                'ukuran_inci',
                $hargaTv->ukuran_inci
            )
                ->where('penempatan', 'dibawa_pulang')
                ->where('status', '!=', 'nonaktif')
                ->exists();

            $hargaTv->setAttribute(
                'status_unit',
                $adaUnitAktif ? 'aktif' : 'nonaktif'
            );

            $hargaTv->setAttribute(
                'sedang_dipakai',
                $this->hargaTvSedangDipakai($hargaTv)
            );

            $hargaTv->setAttribute(
                'pernah_dipakai',
                $this->hargaTvPernahDipakai($hargaTv)
            );
        }

        $daftar_ukuran_tv = $this->ambilDaftarUkuranTv();

        // Mengambil maksimal 50 riwayat harga terbaru.
        $daftar_riwayat_harga = RiwayatHarga::with('pengubah')
            ->latest()
            ->limit(50)
            ->get();

        $prefix = $this->prefix();

        return view('owner.harga-sewa.index', compact(
            'daftar_harga',
            'daftar_harga_tv',
            'daftar_ukuran_tv',
            'daftar_merek_tv',
            'daftar_riwayat_harga',
            'prefix'
        ));
    }

    // Menampilkan formulir tambah harga PS.
    public function formulirTambah(): View
    {
        $daftar_jenis_ps_di_tempat =
            $this->ambilJenisPsUntukSewa('di_tempat');

        $daftar_jenis_ps_dibawa_pulang =
            $this->ambilJenisPsUntukSewa('dibawa_pulang');

        // Data jenis PS untuk pilihan berdasarkan jenis sewa.
        $jenis_ps_per_sewa = [
            'di_tempat' => $daftar_jenis_ps_di_tempat->values()->all(),
            'dibawa_pulang' => $daftar_jenis_ps_dibawa_pulang->values()->all(),
        ];

        $daftar_jenis_ps = $daftar_jenis_ps_di_tempat
            ->merge($daftar_jenis_ps_dibawa_pulang)
            ->unique()
            ->sort()
            ->values();

        // Mengambil kode unit berdasarkan jenis sewa.
        $kode_unit_per_sewa = [];

        foreach (['di_tempat', 'dibawa_pulang'] as $jenisSewa) {

            $kode_unit_per_sewa[$jenisSewa] = UnitPs::where(
                'penempatan',
                $jenisSewa
            )
                ->where('status', '!=', 'nonaktif')
                ->whereNotNull('jenis_ps')
                ->where('jenis_ps', '!=', '')
                ->orderBy('kode_ps')
                ->get()
                ->groupBy('jenis_ps')
                ->map(fn ($units) => $units->pluck('kode_ps')->values()->all())
                ->all();
        }

        $prefix = $this->prefix();

        return view('owner.harga-sewa.tambah', compact(
            'daftar_jenis_ps',
            'daftar_jenis_ps_di_tempat',
            'daftar_jenis_ps_dibawa_pulang',
            'jenis_ps_per_sewa',
            'kode_unit_per_sewa',
            'prefix'
        ));
    }

    // Menyimpan harga PS.
    public function simpan(Request $request): RedirectResponse
    {
        $request->merge([
            'jenis_ps' => strtoupper(
                trim(preg_replace('/\s+/', ' ', (string) $request->jenis_ps))
            ),
        ]);

        $data = $request->validate([
            'jenis_sewa' => [
                'required',
                Rule::in(['di_tempat', 'dibawa_pulang']),
            ],

            'jenis_ps' => [
                'required',
                'string',
                Rule::exists('unit_ps', 'jenis_ps'),
            ],

            'harga' => [
                'required',
                'numeric',
                'min:1',
            ],
        ]);

        // Memastikan unit sesuai jenis penyewaan dan masih aktif.
        $adaUnitAktif = UnitPs::where(
            'jenis_ps',
            $data['jenis_ps']
        )
            ->where('penempatan', $data['jenis_sewa'])
            ->where('status', '!=', 'nonaktif')
            ->exists();

        if (!$adaUnitAktif) {
            throw ValidationException::withMessages([
                'jenis_ps' => 'Tidak ada unit PS aktif untuk jenis penyewaan tersebut.',
            ]);
        }

        $sudahAda = HargaSewa::where(
            'jenis_sewa',
            $data['jenis_sewa']
        )
            ->where('jenis_ps', $data['jenis_ps'])
            ->exists();

        if ($sudahAda) {
            throw ValidationException::withMessages([
                'jenis_ps' => 'Harga untuk jenis PS dan penyewaan tersebut sudah tersedia.',
            ]);
        }

        // Simpan harga dan riwayat secara bersamaan.
        DB::transaction(function () use ($data) {

            HargaSewa::create($data);

            $this->catatRiwayat(
                'PS',
                $data['jenis_ps'],
                $data['jenis_sewa'],
                null,
                $data['harga'],
                'ditambahkan'
            );
        });

        return redirect()
            ->route($this->prefix() . '.harga-sewa.index')
            ->with('success', 'Harga PS berhasil ditambahkan.');
    }

    // Menampilkan formulir ubah harga PS.
    public function formulirUbah(HargaSewa $hargaSewa): View|RedirectResponse
    {
        if ($this->hargaPsSedangDipakai($hargaSewa)) {
            return redirect()
                ->route($this->prefix() . '.harga-sewa.index')
                ->with('error', 'Harga PS sedang dipakai transaksi berjalan sehingga tidak dapat diubah.');
        }

        // Mengambil kode unit yang menggunakan harga ini.
        $kode_unit = UnitPs::where(
            'jenis_ps',
            $hargaSewa->jenis_ps
        )
            ->where('penempatan', $hargaSewa->jenis_sewa)
            ->orderBy('kode_ps')
            ->get(['kode_ps', 'status']);

        $prefix = $this->prefix();

        return view('owner.harga-sewa.ubah', compact(
            'hargaSewa',
            'kode_unit',
            'prefix'
        ));
    }

    // Memperbarui nominal harga PS.
    // Jenis PS dan jenis sewa tidak diubah.
    public function perbarui(
        Request $request,
        HargaSewa $hargaSewa
    ): RedirectResponse {

        if ($this->hargaPsSedangDipakai($hargaSewa)) {
            return redirect()
                ->route($this->prefix() . '.harga-sewa.index')
                ->with('error', 'Harga PS sedang dipakai transaksi berjalan sehingga tidak dapat diubah.');
        }

        $data = $request->validate([
            'harga' => [
                'required',
                'numeric',
                'min:1',
            ],
        ]);

        $hargaLama = (float) $hargaSewa->harga;
        $hargaBaru = (float) $data['harga'];

        DB::transaction(function () use (
            $hargaSewa,
            $hargaLama,
            $hargaBaru
        ) {

            $hargaSewa->update([
                'harga' => $hargaBaru,
            ]);

            if ($hargaLama !== $hargaBaru) {
                $this->catatRiwayat(
                    'PS',
                    $hargaSewa->jenis_ps,
                    $hargaSewa->jenis_sewa,
                    $hargaLama,
                    $hargaBaru,
                    'diubah'
                );
            }
        });

        return redirect()
            ->route($this->prefix() . '.harga-sewa.index')
            ->with('success', 'Harga PS berhasil diperbarui.');
    }

    // Menghapus harga PS yang belum pernah dipakai.
    public function hapus(HargaSewa $hargaSewa): RedirectResponse
    {
        if ($this->hargaPsSedangDipakai($hargaSewa)) {
            return redirect()
                ->route($this->prefix() . '.harga-sewa.index')
                ->with('error', 'Harga PS sedang dipakai transaksi berjalan dan tidak dapat dihapus.');
        }

        if ($this->hargaPsPernahDipakai($hargaSewa)) {
            return redirect()
                ->route($this->prefix() . '.harga-sewa.index')
                ->with('error', 'Harga PS pernah digunakan transaksi sehingga tidak dapat dihapus.');
        }

        DB::transaction(function () use ($hargaSewa) {

            $this->catatRiwayat(
                'PS',
                $hargaSewa->jenis_ps,
                $hargaSewa->jenis_sewa,
                $hargaSewa->harga,
                null,
                'dihapus'
            );

            $hargaSewa->delete();
        });

        return redirect()
            ->route($this->prefix() . '.harga-sewa.index')
            ->with('success', 'Harga PS berhasil dihapus.');
    }

    // Menampilkan formulir tambah harga TV.
    public function formulirTambahTv(): View
    {
        $daftar_ukuran_tv = $this->ambilDaftarUkuranTv();

        $prefix = $this->prefix();

        return view('owner.harga-sewa.tambah-tv', compact(
            'daftar_ukuran_tv',
            'prefix'
        ));
    }

    // Menyimpan harga tambahan TV.
    public function simpanTv(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ukuran_inci' => [
                'required',
                'integer',
                'min:1',
                'max:200',
                'exists:unit_tvs,ukuran_inci',
                Rule::unique('harga_tvs', 'ukuran_inci'),
            ],

            'harga' => [
                'required',
                'numeric',
                'min:1',
            ],
        ], [
            'ukuran_inci.exists' => 'Ukuran tersebut belum tersedia di data Unit TV.',
            'ukuran_inci.unique' => 'Harga untuk ukuran TV tersebut sudah diatur.',
        ]);

        $adaTvAktif = UnitTv::where(
            'ukuran_inci',
            $data['ukuran_inci']
        )
            ->where('penempatan', 'dibawa_pulang')
            ->where('status', '!=', 'nonaktif')
            ->exists();

        if (!$adaTvAktif) {
            throw ValidationException::withMessages([
                'ukuran_inci' => 'Tidak ada TV aktif dengan ukuran tersebut untuk dibawa pulang.',
            ]);
        }

        DB::transaction(function () use ($data) {

            HargaTv::create($data);

            $this->catatRiwayat(
                'TV',
                'TV ' . $data['ukuran_inci'] . ' inci',
                'dibawa_pulang',
                null,
                $data['harga'],
                'ditambahkan'
            );
        });

        return redirect()
            ->route($this->prefix() . '.harga-sewa.index')
            ->with('success', 'Harga TV berhasil ditambahkan.');
    }

    // Menampilkan formulir ubah harga TV.
    public function formulirUbahTv(HargaTv $hargaTv): View|RedirectResponse
    {
        if ($this->hargaTvSedangDipakai($hargaTv)) {
            return redirect()
                ->route($this->prefix() . '.harga-sewa.index')
                ->with('error', 'Harga TV sedang dipakai transaksi berjalan sehingga tidak dapat diubah.');
        }

        $daftar_ukuran_tv = $this->ambilDaftarUkuranTv(
            (int) $hargaTv->ukuran_inci
        );

        $prefix = $this->prefix();

        return view('owner.harga-sewa.ubah-tv', compact(
            'hargaTv',
            'daftar_ukuran_tv',
            'prefix'
        ));
    }

    // Memperbarui ukuran dan harga TV.
    public function perbaruiTv(
        Request $request,
        HargaTv $hargaTv
    ): RedirectResponse {

        if ($this->hargaTvSedangDipakai($hargaTv)) {
            return redirect()
                ->route($this->prefix() . '.harga-sewa.index')
                ->with('error', 'Harga TV sedang dipakai transaksi berjalan sehingga tidak dapat diubah.');
        }

        $data = $request->validate([
            'ukuran_inci' => [
                'required',
                'integer',
                'min:1',
                'max:200',
                'exists:unit_tvs,ukuran_inci',
                Rule::unique('harga_tvs', 'ukuran_inci')
                    ->ignore($hargaTv->id),
            ],

            'harga' => [
                'required',
                'numeric',
                'min:1',
            ],
        ], [
            'ukuran_inci.exists' => 'Ukuran tersebut belum tersedia di data Unit TV.',
            'ukuran_inci.unique' => 'Harga untuk ukuran TV tersebut sudah diatur.',
        ]);

        $ukuranBaru = (int) $data['ukuran_inci'];

        // Ukuran baru harus mempunyai unit TV yang masih aktif.
        if ($ukuranBaru !== (int) $hargaTv->ukuran_inci) {

            $adaTvAktif = UnitTv::where(
                'ukuran_inci',
                $ukuranBaru
            )
                ->where('penempatan', 'dibawa_pulang')
                ->where('status', '!=', 'nonaktif')
                ->exists();

            if (!$adaTvAktif) {
                throw ValidationException::withMessages([
                    'ukuran_inci' => 'Tidak ada TV aktif dengan ukuran tersebut untuk dibawa pulang.',
                ]);
            }
        }

        $ukuranLama = (int) $hargaTv->ukuran_inci;
        $hargaLama = (float) $hargaTv->harga;
        $hargaBaru = (float) $data['harga'];

        DB::transaction(function () use (
            $hargaTv,
            $ukuranBaru,
            $ukuranLama,
            $hargaLama,
            $hargaBaru
        ) {

            $hargaTv->update([
                'ukuran_inci' => $ukuranBaru,
                'harga' => $hargaBaru,
            ]);

            if (
                $hargaLama !== $hargaBaru ||
                $ukuranLama !== $ukuranBaru
            ) {
                $namaBarang = $ukuranLama === $ukuranBaru
                    ? 'TV ' . $ukuranLama . ' inci'
                    : 'TV ' . $ukuranLama . ' inci menjadi ' . $ukuranBaru . ' inci';

                $this->catatRiwayat(
                    'TV',
                    $namaBarang,
                    'dibawa_pulang',
                    $hargaLama,
                    $hargaBaru,
                    'diubah'
                );
            }
        });

        return redirect()
            ->route($this->prefix() . '.harga-sewa.index')
            ->with('success', 'Harga TV berhasil diperbarui.');
    }
}
