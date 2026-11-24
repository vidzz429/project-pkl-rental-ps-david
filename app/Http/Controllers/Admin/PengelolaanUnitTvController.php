<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tempat;
use App\Models\UnitTv;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PengelolaanUnitTvController extends Controller
{
    // Route Unit TV di proyek ini menggunakan grup admin.
    private function prefix(): string
    {
        return 'admin';
    }

    // Menyeragamkan penulisan merek TV.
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

    // Membuat kode TV unik berdasarkan merek.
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

    // Menampilkan daftar unit TV.
    public function daftar(): View
    {
        $daftar_tv = UnitTv::orderBy('kode_tv')->get();
        $prefix = $this->prefix();

        return view('admin.unit-tv.index', compact(
            'daftar_tv',
            'prefix'
        ));
    }

    // Menampilkan formulir tambah TV.
    public function formulirTambah(): View
    {
        $prefix = $this->prefix();

        return view('admin.unit-tv.tambah', compact('prefix'));
    }

    // Menyimpan unit TV baru.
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
            ->with('success', "TV berhasil ditambahkan dengan kode {$kodeTv}.");
    }

    // Menampilkan formulir ubah unit TV.
    public function formulirUbah(UnitTv $unitTv): View|RedirectResponse
    {
        if ($unitTv->status === 'disewa') {
            return redirect()
                ->route($this->prefix() . '.unit-tv.index')
                ->with('error', 'TV yang sedang disewa tidak dapat diubah.');
        }

        $prefix = $this->prefix();

        $masihTerpasang = Tempat::where('unit_tv_id', $unitTv->id)
            ->exists();

        return view('admin.unit-tv.ubah', compact(
            'unitTv',
            'prefix',
            'masihTerpasang'
        ));
    }

    // Memperbarui merek, ukuran, penempatan, dan status TV.
    public function perbarui(
        Request $request,
        UnitTv $unitTv
    ): RedirectResponse {
        if ($unitTv->status === 'disewa') {
            return redirect()
                ->route($this->prefix() . '.unit-tv.index')
                ->with('error', 'TV yang sedang disewa tidak dapat diubah.');
        }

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
                'in:tersedia,perbaikan',
            ],
        ]);

        $masihTerpasang = Tempat::where('unit_tv_id', $unitTv->id)
            ->exists();

        // TV harus dilepaskan dari Tempat sebelum dipindahkan ke Dibawa Pulang.
        if (
            $masihTerpasang
            && $data['penempatan'] === 'dibawa_pulang'
        ) {
            throw ValidationException::withMessages([
                'penempatan' => 'TV masih terpasang pada Tempat. Lepaskan atau ganti TV melalui menu Tempat terlebih dahulu.',
            ]);
        }

        $merek = $data['merek_tv'];
        $kodeTv = $unitTv->kode_tv;

        // Kode TV diperbarui otomatis jika mereknya diganti.
        if ($merek !== $unitTv->merek_tv) {
            $kodeTv = $this->buatKodeTv($merek, $unitTv->id);
        }

        $unitTv->update([
            'kode_tv' => $kodeTv,
            'merek_tv' => $merek,
            'ukuran_inci' => $data['ukuran_inci'],
            'penempatan' => $data['penempatan'],
            'status' => $data['status'],
        ]);

        return redirect()
            ->route($this->prefix() . '.unit-tv.index')
            ->with('success', 'Data unit TV berhasil diperbarui.');
    }
}
