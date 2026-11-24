<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\HargaSewa;
use App\Models\HargaTv;
use App\Models\UnitPs;
use App\Models\UnitTv;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PengaturanHargaSewaController extends Controller
{
    // Menentukan route sesuai peran akun
    private function prefix(): string
    {
        return auth()->user()->peran === 'owner'
            ? 'owner'
            : 'admin';
    }

    // Mengambil ukuran TV yang belum memiliki tarif.
    // Untuk halaman Ubah, ukuran tarif yang sedang diedit tetap ditampilkan.
    private function ambilDaftarUkuranTv(?int $ukuranSaatIni = null)
    {
        $tvPerUkuran = UnitTv::where('penempatan', 'dibawa_pulang')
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

        // Hilangkan ukuran yang sudah memiliki tarif,
        // kecuali ukuran yang sedang diedit.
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

        // Pertahankan ukuran lama jika unitnya sudah tidak tersedia.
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


    // Menampilkan pengaturan harga PS dan TV
    public function daftar(): View
    {
        $daftar_harga = HargaSewa::orderBy('jenis_sewa')
            ->orderBy('jenis_ps')
            ->get();

        $daftar_harga_tv = HargaTv::orderBy('ukuran_inci')
            ->get();

        // Mengambil unit TV untuk penyewaan dibawa pulang.
        $tv_per_ukuran = UnitTv::where('penempatan', 'dibawa_pulang')
            ->select('ukuran_inci', 'merek_tv')
            ->orderBy('ukuran_inci')
            ->orderBy('merek_tv')
            ->get()
            ->groupBy(fn ($tv) => (int) $tv->ukuran_inci);

        // Mengumpulkan merek unik per ukuran.
        $daftar_merek_tv = $tv_per_ukuran->map(function ($daftarTv) {
            return $daftarTv
                ->pluck('merek_tv')
                ->filter()
                ->unique()
                ->sort()
                ->values()
                ->implode(', ');
        });

        // Dropdown ukuran TV yang belum memiliki tarif.
        $daftar_ukuran_tv = $this->ambilDaftarUkuranTv();

        $prefix = $this->prefix();

        return view('owner.harga-sewa.index', compact(
            'daftar_harga',
            'daftar_harga_tv',
            'daftar_ukuran_tv',
            'daftar_merek_tv',
            'prefix'
        ));
    }


    // Menampilkan formulir tambah harga PS
    public function formulirTambah(): View
    {
        $daftar_jenis_ps = UnitPs::whereNotNull('jenis_ps')
            ->where('jenis_ps', '!=', '')
            ->select('jenis_ps')
            ->distinct()
            ->orderBy('jenis_ps')
            ->pluck('jenis_ps');

        $prefix = $this->prefix();

        return view('owner.harga-sewa.tambah', compact(
            'daftar_jenis_ps',
            'prefix'
        ));
    }


    // Menyimpan harga PS
    public function simpan(Request $request): RedirectResponse
    {
        $request->merge([
            'jenis_ps' => strtoupper(trim((string) $request->jenis_ps)),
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

        $sudahAda = HargaSewa::where('jenis_sewa', $data['jenis_sewa'])
            ->where('jenis_ps', $data['jenis_ps'])
            ->exists();

        if ($sudahAda) {
            throw ValidationException::withMessages([
                'jenis_ps' => 'Harga untuk jenis PS dan penyewaan tersebut sudah tersedia.',
            ]);
        }

        HargaSewa::create($data);

        return redirect()
            ->route($this->prefix() . '.harga-sewa.index')
            ->with('success', 'Harga PS berhasil ditambahkan.');
    }


    // Menampilkan formulir ubah harga PS
    public function formulirUbah(HargaSewa $hargaSewa): View
    {
        $daftar_jenis_ps = UnitPs::whereNotNull('jenis_ps')
            ->where('jenis_ps', '!=', '')
            ->select('jenis_ps')
            ->distinct()
            ->orderBy('jenis_ps')
            ->pluck('jenis_ps');

        // Jenis PS lama tetap tersedia saat diedit.
        if (!$daftar_jenis_ps->contains($hargaSewa->jenis_ps)) {
            $daftar_jenis_ps->push($hargaSewa->jenis_ps);
            $daftar_jenis_ps = $daftar_jenis_ps->sort()->values();
        }

        $prefix = $this->prefix();

        return view('owner.harga-sewa.ubah', compact(
            'hargaSewa',
            'daftar_jenis_ps',
            'prefix'
        ));
    }


    // Memperbarui jenis PS, jenis penyewaan, dan harga
    public function perbarui(
        Request $request,
        HargaSewa $hargaSewa
    ): RedirectResponse {

        $request->merge([
            'jenis_ps' => strtoupper(trim((string) $request->jenis_ps)),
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

        // Mencegah dua tarif dengan kombinasi yang sama.
        $sudahAda = HargaSewa::where('jenis_sewa', $data['jenis_sewa'])
            ->where('jenis_ps', $data['jenis_ps'])
            ->where('id', '!=', $hargaSewa->id)
            ->exists();

        if ($sudahAda) {
            throw ValidationException::withMessages([
                'jenis_ps' => 'Harga untuk jenis PS dan penyewaan tersebut sudah tersedia.',
            ]);
        }

        $hargaSewa->update($data);

        return redirect()
            ->route($this->prefix() . '.harga-sewa.index')
            ->with('success', 'Harga PS berhasil diperbarui.');
    }


    // Menampilkan formulir tambah harga TV
    public function formulirTambahTv(): View
    {
        $daftar_ukuran_tv = $this->ambilDaftarUkuranTv();

        $prefix = $this->prefix();

        return view('owner.harga-sewa.tambah-tv', compact(
            'daftar_ukuran_tv',
            'prefix'
        ));
    }


    // Menyimpan harga tambahan TV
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

        // Pastikan ukuran memiliki unit yang boleh dibawa pulang.
        $adaTvDibawaPulang = UnitTv::where(
            'ukuran_inci',
            $data['ukuran_inci']
        )
            ->where('penempatan', 'dibawa_pulang')
            ->exists();

        if (!$adaTvDibawaPulang) {
            throw ValidationException::withMessages([
                'ukuran_inci' => 'Tidak ada TV dengan ukuran tersebut yang ditempatkan untuk dibawa pulang.',
            ]);
        }

        HargaTv::create($data);

        return redirect()
            ->route($this->prefix() . '.harga-sewa.index')
            ->with('success', 'Harga TV berhasil ditambahkan.');
    }


    // Menampilkan formulir ubah harga TV
    public function formulirUbahTv(HargaTv $hargaTv): View
    {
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


    // Memperbarui ukuran dan harga TV
    public function perbaruiTv(
        Request $request,
        HargaTv $hargaTv
    ): RedirectResponse {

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

        // Jika ukuran diubah, ukuran baru wajib memiliki TV Dibawa Pulang.
        if ((int) $data['ukuran_inci'] !== (int) $hargaTv->ukuran_inci) {
            $adaTvDibawaPulang = UnitTv::where(
                'ukuran_inci',
                $data['ukuran_inci']
            )
                ->where('penempatan', 'dibawa_pulang')
                ->exists();

            if (!$adaTvDibawaPulang) {
                throw ValidationException::withMessages([
                    'ukuran_inci' => 'Tidak ada TV dengan ukuran tersebut yang ditempatkan untuk dibawa pulang.',
                ]);
            }
        }

        $hargaTv->update($data);

        return redirect()
            ->route($this->prefix() . '.harga-sewa.index')
            ->with('success', 'Harga TV berhasil diperbarui.');
    }
}