<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tempat;
use App\Models\UnitTv;
use App\Models\Penyewaan;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PengelolaanUnitTvController extends Controller
{
    private function prefix(): string
    {
        return 'admin';
    }

    private function normalisasiMerek(string $merek): string
    {
        $merekInput = trim(preg_replace('/\s+/', ' ', $merek));

        return match (strtolower($merekInput)) {
            'lg' => 'LG',
            'tcl' => 'TCL',
            'sony' => 'Sony',
            'samsung' => 'Samsung',
            default => ucwords(strtolower($merekInput)),
        };
    }

    private function buatKodeTv(
        string $merek,
        ?int $abaikanId = null
    ): string {
        $singkatan = strtoupper(substr(
            preg_replace('/[^A-Z0-9]/', '', strtoupper($merek)),
            0,
            3
        ));

        $nomor = 1;

        do {
            $kodeTv = 'TV-' . $singkatan . '-' . str_pad(
                $nomor,
                3,
                '0',
                STR_PAD_LEFT
            );

            $query = UnitTv::where('kode_tv', $kodeTv);

            if ($abaikanId !== null) {
                $query->where('id', '!=', $abaikanId);
            }

            $sudahAda = $query->exists();

            $nomor++;
        } while ($sudahAda);

        return $kodeTv;
    }

    /**
     * Memeriksa apakah TV pernah digunakan dalam transaksi.
     */
    private function pernahDisewa(int $unitTvId): bool
    {
        return Penyewaan::where('unit_tv_id', $unitTvId)->exists();
    }

    /**
     * Memeriksa apakah TV masih terpasang pada Tempat.
     */
    private function masihTerpasang(int $unitTvId): bool
    {
        return Tempat::where('unit_tv_id', $unitTvId)->exists();
    }

    // =========================================================
    // DAFTAR UNIT TV
    // =========================================================

    public function daftar(): View
    {
        $daftar_tv = UnitTv::orderBy('kode_tv')->get();

        $idTvPernahDisewa = Penyewaan::whereIn(
            'unit_tv_id',
            $daftar_tv->pluck('id')
        )
            ->whereNotNull('unit_tv_id')
            ->distinct()
            ->pluck('unit_tv_id')
            ->all();

        $idTvPernahDisewa = array_fill_keys(
            $idTvPernahDisewa,
            true
        );

        $daftar_tv->each(function ($unitTv) use ($idTvPernahDisewa) {
            $unitTv->setAttribute(
                'pernah_disewa',
                isset($idTvPernahDisewa[$unitTv->id])
            );
        });

        $prefix = $this->prefix();

        return view('admin.unit-tv.index', compact(
            'daftar_tv',
            'prefix'
        ));
    }

    // =========================================================
    // FORM TAMBAH UNIT TV
    // =========================================================

    public function formulirTambah(): View
    {
        $prefix = $this->prefix();

        return view('admin.unit-tv.tambah', compact('prefix'));
    }

    // =========================================================
    // SIMPAN UNIT TV
    // =========================================================

    public function simpan(Request $request): RedirectResponse
    {
        $request->merge([
            'merek_tv' => $this->normalisasiMerek(
                (string) $request->merek_tv
            ),
        ]);

        $data = $request->validate([
            'merek_tv' => [
                'required',
                'string',
                'max:50',
            ],

            'ukuran_inci' => [
                'required',
                'integer',
                'min:1',
                'max:200',
            ],

            'penempatan' => [
                'required',
                'in:di_tempat,dibawa_pulang',
            ],
        ]);

        $kodeTv = $this->buatKodeTv($data['merek_tv']);

        UnitTv::create([
            'kode_tv' => $kodeTv,
            'merek_tv' => $data['merek_tv'],
            'ukuran_inci' => $data['ukuran_inci'],
            'penempatan' => $data['penempatan'],
            'status' => 'tersedia',
        ]);

        return redirect()
            ->route($this->prefix() . '.unit-tv.index')
            ->with(
                'success',
                "TV berhasil ditambahkan dengan kode {$kodeTv}."
            );
    }

    // =========================================================
    // FORM UBAH UNIT TV
    // =========================================================

    public function formulirUbah(
        UnitTv $unitTv
    ): View|RedirectResponse {
        if ($unitTv->status === 'disewa') {
            return redirect()
                ->route($this->prefix() . '.unit-tv.index')
                ->with(
                    'error',
                    'TV yang sedang disewa tidak dapat diubah.'
                );
        }

        $prefix = $this->prefix();

        $masihTerpasang = $this->masihTerpasang($unitTv->id);

        $pernahDisewa = $this->pernahDisewa($unitTv->id);

        return view('admin.unit-tv.ubah', compact(
            'unitTv',
            'prefix',
            'masihTerpasang',
            'pernahDisewa'
        ));
    }

    // =========================================================
    // PERBARUI UNIT TV
    // =========================================================

    public function perbarui(
        Request $request,
        UnitTv $unitTv
    ): RedirectResponse {
        return DB::transaction(function () use ($request, $unitTv) {

            $unit = UnitTv::whereKey($unitTv->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($unit->status === 'disewa') {
                return redirect()
                    ->route($this->prefix() . '.unit-tv.index')
                    ->with(
                        'error',
                        'TV yang sedang disewa tidak dapat diubah.'
                    );
            }

            $pernahDisewa = $this->pernahDisewa($unit->id);

            $masihTerpasang = $this->masihTerpasang($unit->id);

            /*
            |--------------------------------------------------------------------------
            | TV YANG SUDAH PERNAH DISEWA
            |--------------------------------------------------------------------------
            | Merek dan ukuran terkunci.
            | Penempatan dan status tetap boleh diubah.
            */

            if ($pernahDisewa) {
                $data = $request->validate([
                    'penempatan' => [
                        'required',
                        'in:di_tempat,dibawa_pulang',
                    ],

                    'status' => [
                        'required',
                        'in:tersedia,perbaikan,nonaktif',
                    ],
                ]);

                if (
                    $masihTerpasang
                    && $data['penempatan'] === 'dibawa_pulang'
                    && $unit->penempatan !== 'dibawa_pulang'
                ) {
                    throw ValidationException::withMessages([
                        'penempatan' =>
                            'TV masih terpasang pada Tempat. Lepaskan atau ganti TV melalui menu Tempat terlebih dahulu.',
                    ]);
                }

                if (
                    $masihTerpasang
                    && $data['status'] === 'nonaktif'
                ) {
                    throw ValidationException::withMessages([
                        'status' =>
                            'TV masih terpasang pada Tempat. Lepaskan TV terlebih dahulu sebelum menonaktifkannya.',
                    ]);
                }

                $unit->update([
                    'penempatan' => $data['penempatan'],
                    'status' => $data['status'],
                ]);

                return redirect()
                    ->route($this->prefix() . '.unit-tv.index')
                    ->with(
                        'success',
                        'Penempatan dan status TV berhasil diperbarui. Merek dan ukuran tetap terkunci karena TV pernah disewa.'
                    );
            }

            /*
            |--------------------------------------------------------------------------
            | TV YANG BELUM PERNAH DISEWA
            |--------------------------------------------------------------------------
            */

            $request->merge([
                'merek_tv' => $this->normalisasiMerek(
                    (string) $request->merek_tv
                ),
            ]);

            $data = $request->validate([
                'merek_tv' => [
                    'required',
                    'string',
                    'max:50',
                ],

                'ukuran_inci' => [
                    'required',
                    'integer',
                    'min:1',
                    'max:200',
                ],

                'penempatan' => [
                    'required',
                    'in:di_tempat,dibawa_pulang',
                ],

                'status' => [
                    'required',
                    'in:tersedia,perbaikan,nonaktif',
                ],
            ]);

            if (
                $masihTerpasang
                && $data['penempatan'] === 'dibawa_pulang'
                && $unit->penempatan !== 'dibawa_pulang'
            ) {
                throw ValidationException::withMessages([
                    'penempatan' =>
                        'TV masih terpasang pada Tempat. Lepaskan atau ganti TV melalui menu Tempat terlebih dahulu.',
                ]);
            }

            if (
                $masihTerpasang
                && $data['status'] === 'nonaktif'
            ) {
                throw ValidationException::withMessages([
                    'status' =>
                        'TV masih terpasang pada Tempat. Lepaskan TV terlebih dahulu sebelum menonaktifkannya.',
                ]);
            }

            $merek = $data['merek_tv'];
            $kodeTv = $unit->kode_tv;

            if ($merek !== $unit->merek_tv) {
                $kodeTv = $this->buatKodeTv(
                    $merek,
                    $unit->id
                );
            }

            $unit->update([
                'kode_tv' => $kodeTv,
                'merek_tv' => $merek,
                'ukuran_inci' => $data['ukuran_inci'],
                'penempatan' => $data['penempatan'],
                'status' => $data['status'],
            ]);

            return redirect()
                ->route($this->prefix() . '.unit-tv.index')
                ->with(
                    'success',
                    'Data unit TV berhasil diperbarui.'
                );
        });
    }

    // =========================================================
    // HAPUS UNIT TV
    // =========================================================

    public function hapus(UnitTv $unitTv): RedirectResponse
    {
        if ($unitTv->status === 'disewa') {
            return redirect()
                ->route($this->prefix() . '.unit-tv.index')
                ->with(
                    'error',
                    'TV yang sedang disewa tidak dapat dihapus.'
                );
        }

        if ($this->masihTerpasang($unitTv->id)) {
            return redirect()
                ->route($this->prefix() . '.unit-tv.index')
                ->with(
                    'error',
                    'TV masih terpasang pada Tempat sehingga tidak dapat dihapus.'
                );
        }

        if ($this->pernahDisewa($unitTv->id)) {
            return redirect()
                ->route($this->prefix() . '.unit-tv.index')
                ->with(
                    'error',
                    'TV sudah memiliki riwayat penyewaan sehingga tidak dapat dihapus.'
                );
        }

        $kodeTv = $unitTv->kode_tv;

        $unitTv->delete();

        return redirect()
            ->route($this->prefix() . '.unit-tv.index')
            ->with(
                'success',
                "Unit TV {$kodeTv} berhasil dihapus."
            );
    }
}
