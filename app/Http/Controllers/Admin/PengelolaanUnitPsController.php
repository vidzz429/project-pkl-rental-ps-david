<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tempat;
use App\Models\UnitPs;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PengelolaanUnitPsController extends Controller
{
    // Route Unit PS di proyek ini menggunakan grup admin.
    private function prefix(): string
    {
        return 'admin';
    }

    // Membuat kode PS unik berdasarkan jenis PS.
    private function buatKodePs(
        string $jenisPs,
        ?int $abaikanId = null
    ): string {
        $prefixKode = preg_replace(
            '/[^A-Z0-9]/',
            '',
            strtoupper($jenisPs)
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

    // Menampilkan daftar unit PS.
    public function daftar(): View
    {
        $daftar_ps = UnitPs::orderBy('jenis_ps')
            ->orderBy('kode_ps')
            ->get();

        $prefix = $this->prefix();

        return view('admin.unit-ps.index', compact(
            'daftar_ps',
            'prefix'
        ));
    }

    // Menampilkan formulir tambah PS.
    public function formulirTambah(): View
    {
        $prefix = $this->prefix();

        return view('admin.unit-ps.tambah', compact('prefix'));
    }

    // Menyimpan unit PS baru.
    public function simpan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'jenis_ps' => [
                'required',
                'string',
                'max:30',
                'regex:/^[A-Za-z0-9 ]+$/',
            ],
            'penempatan' => [
                'required',
                'in:di_tempat,dibawa_pulang',
            ],
        ]);

        $jenisPs = strtoupper(
            preg_replace('/\s+/', ' ', trim($data['jenis_ps']))
        );

        UnitPs::create([
            'kode_ps' => $this->buatKodePs($jenisPs),
            'jenis_ps' => $jenisPs,
            'penempatan' => $data['penempatan'],
            'status' => 'tersedia',
        ]);

        return redirect()
            ->route($this->prefix() . '.unit-ps.index')
            ->with('success', 'Unit PS berhasil ditambahkan.');
    }

    // Menampilkan formulir ubah unit PS.
    public function formulirUbah(UnitPs $unitPs): View|RedirectResponse
    {
        if ($unitPs->status === 'disewa') {
            return redirect()
                ->route($this->prefix() . '.unit-ps.index')
                ->with('error', 'PS yang sedang disewa tidak dapat diubah.');
        }

        $prefix = $this->prefix();

        $masihTerpasang = Tempat::where('unit_ps_id', $unitPs->id)
            ->exists();

        return view('admin.unit-ps.ubah', compact(
            'unitPs',
            'prefix',
            'masihTerpasang'
        ));
    }

    // Memperbarui jenis, penempatan, dan status PS.
    public function perbarui(
        Request $request,
        UnitPs $unitPs
    ): RedirectResponse {
        if ($unitPs->status === 'disewa') {
            return redirect()
                ->route($this->prefix() . '.unit-ps.index')
                ->with('error', 'PS yang sedang disewa tidak dapat diubah.');
        }

        $data = $request->validate([
            'jenis_ps' => [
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
                'in:tersedia,perbaikan',
            ],
        ]);

        $masihTerpasang = Tempat::where('unit_ps_id', $unitPs->id)
            ->exists();

        // PS harus dilepaskan dari Tempat sebelum dipindahkan ke Dibawa Pulang.
        if (
            $masihTerpasang
            && $data['penempatan'] === 'dibawa_pulang'
        ) {
            throw ValidationException::withMessages([
                'penempatan' => 'PS masih terpasang pada Tempat. Lepaskan atau ganti PS melalui menu Tempat terlebih dahulu.',
            ]);
        }

        $jenisPs = strtoupper(
            preg_replace('/\s+/', ' ', trim($data['jenis_ps']))
        );

        $kodePs = $unitPs->kode_ps;

        // Memperbarui kode jika jenis PS berubah.
        if ($jenisPs !== $unitPs->jenis_ps) {
            $kodePs = $this->buatKodePs($jenisPs, $unitPs->id);
        }

        $unitPs->update([
            'kode_ps' => $kodePs,
            'jenis_ps' => $jenisPs,
            'penempatan' => $data['penempatan'],
            'status' => $data['status'],
        ]);

        return redirect()
            ->route($this->prefix() . '.unit-ps.index')
            ->with('success', 'Data unit PS berhasil diperbarui.');
    }
}
