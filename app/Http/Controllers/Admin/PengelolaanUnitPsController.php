<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tempat;
use App\Models\UnitPs;
use App\Models\Penyewaan;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PengelolaanUnitPsController extends Controller
{
    private function prefix(): string
    {
        return 'admin';
    }

    private function rapikanTeks(string $teks): string
    {
        return strtoupper(
            trim(preg_replace('/\s+/', ' ', $teks))
        );
    }

    private function buatKodePs(
        string $jenisDanModel,
        ?int $abaikanId = null
    ): string {
        $prefixKode = trim(
            preg_replace(
                '/[^A-Z0-9]+/',
                '-',
                strtoupper($jenisDanModel)
            ),
            '-'
        );

        $nomor = 1;

        do {
            $kodePs = $prefixKode . '-' . str_pad(
                $nomor,
                3,
                '0',
                STR_PAD_LEFT
            );

            $query = UnitPs::where('kode_ps', $kodePs);

            if ($abaikanId !== null) {
                $query->where('id', '!=', $abaikanId);
            }

            $sudahAda = $query->exists();

            $nomor++;
        } while ($sudahAda);

        return $kodePs;
    }

    /**
     * Memeriksa apakah PS pernah digunakan dalam transaksi.
     */
    private function pernahDisewa(int $unitPsId): bool
    {
        return Penyewaan::query()
            ->where('unit_ps_id', $unitPsId)
            ->exists();
    }

    /**
     * Memeriksa apakah PS masih terpasang pada Tempat.
     */
    private function masihTerpasang(int $unitPsId): bool
    {
        return Tempat::query()
            ->where('unit_ps_id', $unitPsId)
            ->exists();
    }

    // =========================================================
    // DAFTAR UNIT PS
    // =========================================================

    public function daftar(): View
    {
        $daftar_ps = UnitPs::orderBy('jenis_ps')
            ->orderBy('kode_ps')
            ->get();

        $idPsPernahDisewa = Penyewaan::query()
            ->whereIn('unit_ps_id', $daftar_ps->pluck('id'))
            ->whereNotNull('unit_ps_id')
            ->distinct()
            ->pluck('unit_ps_id')
            ->all();

        $idPsPernahDisewa = array_fill_keys(
            $idPsPernahDisewa,
            true
        );

        $daftar_ps->each(function ($unitPs) use ($idPsPernahDisewa) {
            $unitPs->setAttribute(
                'pernah_disewa',
                isset($idPsPernahDisewa[$unitPs->id])
            );
        });

        $prefix = $this->prefix();

        return view('admin.unit-ps.index', compact(
            'daftar_ps',
            'prefix'
        ));
    }

    // =========================================================
    // FORM TAMBAH UNIT PS
    // =========================================================

    public function formulirTambah(): View
    {
        $prefix = $this->prefix();

        return view('admin.unit-ps.tambah', compact('prefix'));
    }

    // =========================================================
    // SIMPAN UNIT PS
    // =========================================================

    public function simpan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'generasi_ps' => [
                'required',
                'string',
                'max:15',
                'regex:/^[A-Za-z0-9 ]+$/',
            ],

            'model_ps' => [
                'required',
                'string',
                'max:30',
                'regex:/^[A-Za-z0-9 ]+$/',
            ],

            'penempatan' => [
                'required',
                'in:di_tempat,dibawa_pulang',
            ],
        ], [
            'generasi_ps.required' => 'Jenis PS wajib diisi.',
            'generasi_ps.regex' => 'Jenis PS hanya boleh berisi huruf dan angka.',
            'model_ps.required' => 'Model PS wajib diisi.',
            'model_ps.regex' => 'Model PS hanya boleh berisi huruf dan angka.',
            'penempatan.required' => 'Penempatan PS wajib dipilih.',
        ]);

        $generasiPs = $this->rapikanTeks($data['generasi_ps']);
        $modelPs = $this->rapikanTeks($data['model_ps']);

        $jenisDanModel = $generasiPs . ' ' . $modelPs;

        UnitPs::create([
            'kode_ps' => $this->buatKodePs($jenisDanModel),
            'jenis_ps' => $jenisDanModel,
            'penempatan' => $data['penempatan'],
            'status' => 'tersedia',
        ]);

        return redirect()
            ->route($this->prefix() . '.unit-ps.index')
            ->with('success', 'Unit PS berhasil ditambahkan.');
    }

    // =========================================================
    // FORM UBAH UNIT PS
    // =========================================================

    public function formulirUbah(
        UnitPs $unitPs
    ): View|RedirectResponse {
        if ($unitPs->status === 'disewa') {
            return redirect()
                ->route($this->prefix() . '.unit-ps.index')
                ->with(
                    'error',
                    'PS yang sedang disewa tidak dapat diubah.'
                );
        }

        $prefix = $this->prefix();

        $masihTerpasang = $this->masihTerpasang($unitPs->id);

        $pernahDisewa = $this->pernahDisewa($unitPs->id);

        return view('admin.unit-ps.ubah', compact(
            'unitPs',
            'prefix',
            'masihTerpasang',
            'pernahDisewa'
        ));
    }

    // =========================================================
    // PERBARUI UNIT PS
    // =========================================================

    public function perbarui(
        Request $request,
        UnitPs $unitPs
    ): RedirectResponse {
        return DB::transaction(function () use ($request, $unitPs) {

            $unit = UnitPs::whereKey($unitPs->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($unit->status === 'disewa') {
                return redirect()
                    ->route($this->prefix() . '.unit-ps.index')
                    ->with(
                        'error',
                        'PS yang sedang disewa tidak dapat diubah.'
                    );
            }

            $pernahDisewa = $this->pernahDisewa($unit->id);
            $masihTerpasang = $this->masihTerpasang($unit->id);

            /*
             * PS YANG SUDAH PERNAH DISEWA
             * Jenis dan model terkunci.
             * Penempatan dan status masih boleh diubah.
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
                        'PS masih terpasang pada Tempat. Lepaskan atau ganti PS melalui menu Tempat terlebih dahulu.',
                    ]);
                }

                if (
                    $masihTerpasang
                    && $data['status'] === 'nonaktif'
                ) {
                    throw ValidationException::withMessages([
                        'status' =>
                        'PS masih terpasang pada Tempat. Lepaskan PS terlebih dahulu sebelum menonaktifkannya.',
                    ]);
                }

                $unit->update([
                    'penempatan' => $data['penempatan'],
                    'status' => $data['status'],
                ]);

                return redirect()
                    ->route($this->prefix() . '.unit-ps.index')
                    ->with(
                        'success',
                        'Penempatan dan status PS berhasil diperbarui. Jenis dan model tetap terkunci karena PS pernah disewa.'
                    );
            }

            /*
             * PS YANG BELUM PERNAH DISEWA
             * Semua data dapat diubah.
             */

            if (
                $request->exists('generasi_ps')
                || $request->exists('model_ps')
            ) {
                $data = $request->validate([
                    'generasi_ps' => [
                        'required',
                        'string',
                        'max:15',
                        'regex:/^[A-Za-z0-9 ]+$/',
                    ],

                    'model_ps' => [
                        'required',
                        'string',
                        'max:30',
                        'regex:/^[A-Za-z0-9 ]+$/',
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

                $generasiPs = $this->rapikanTeks($data['generasi_ps']);
                $modelPs = $this->rapikanTeks($data['model_ps']);

                $jenisDanModel = $generasiPs . ' ' . $modelPs;
            } else {
                // Mendukung form lama yang mengirim jenis_ps.
                $data = $request->validate([
                    'jenis_ps' => [
                        'required',
                        'string',
                        'max:60',
                        'regex:/^[A-Za-z0-9 ]+$/',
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

                $jenisDanModel = $this->rapikanTeks($data['jenis_ps']);
            }

            if (
                $masihTerpasang
                && $data['penempatan'] === 'dibawa_pulang'
                && $unit->penempatan !== 'dibawa_pulang'
            ) {
                throw ValidationException::withMessages([
                    'penempatan' =>
                    'PS masih terpasang pada Tempat. Lepaskan atau ganti PS melalui menu Tempat terlebih dahulu.',
                ]);
            }

            if (
                $masihTerpasang
                && $data['status'] === 'nonaktif'
            ) {
                throw ValidationException::withMessages([
                    'status' =>
                    'PS masih terpasang pada Tempat. Lepaskan PS terlebih dahulu sebelum menonaktifkannya.',
                ]);
            }

            $kodePs = $unit->kode_ps;

            if ($jenisDanModel !== $unit->jenis_ps) {
                $kodePs = $this->buatKodePs(
                    $jenisDanModel,
                    $unit->id
                );
            }

            $unit->update([
                'kode_ps' => $kodePs,
                'jenis_ps' => $jenisDanModel,
                'penempatan' => $data['penempatan'],
                'status' => $data['status'],
            ]);

            return redirect()
                ->route($this->prefix() . '.unit-ps.index')
                ->with(
                    'success',
                    'Data unit PS berhasil diperbarui.'
                );
        });
    }

    // =========================================================
    // HAPUS UNIT PS
    // =========================================================

    public function hapus(UnitPs $unitPs): RedirectResponse
    {
        return DB::transaction(function () use ($unitPs) {

            // Kunci data unit selama pemeriksaan dan penghapusan.
            $unit = UnitPs::whereKey($unitPs->id)
                ->lockForUpdate()
                ->firstOrFail();

            // PS yang sedang disewa tidak boleh dihapus.
            if ($unit->status === 'disewa') {
                return redirect()
                    ->route($this->prefix() . '.unit-ps.index')
                    ->with(
                        'error',
                        'PS yang sedang disewa tidak dapat dihapus.'
                    );
            }

            // PS yang masih terpasang pada tempat tidak boleh dihapus.
            if (
                Tempat::where('unit_ps_id', $unit->id)->exists()
            ) {
                return redirect()
                    ->route($this->prefix() . '.unit-ps.index')
                    ->with(
                        'error',
                        'Lepaskan PS dari Tempat terlebih dahulu sebelum menghapusnya.'
                    );
            }

            // PERLINDUNGAN UTAMA:
            // Riwayat penyewaan diperiksa langsung sebelum DELETE.
            $memilikiRiwayat = Penyewaan::query()
                ->where('unit_ps_id', $unit->id)
                ->exists();

            if ($memilikiRiwayat) {
                return redirect()
                    ->route($this->prefix() . '.unit-ps.index')
                    ->with(
                        'error',
                        'PS tidak dapat dihapus karena sudah memiliki riwayat penyewaan.'
                    );
            }

            $kodePs = $unit->kode_ps;

            $unit->delete();

            return redirect()
                ->route($this->prefix() . '.unit-ps.index')
                ->with(
                    'success',
                    "Unit PS {$kodePs} berhasil dihapus."
                );
        });
    }
}
