<?php

namespace App\Http\Controllers;

use App\Models\Tempat;
use App\Models\UnitPs;
use App\Models\UnitTv;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PengelolaanTempatController extends Controller
{
    // Menampilkan daftar tempat beserta unit PS dan TV.
    public function daftar(): View
    {
        $daftar_tempat = Tempat::with(['unitPs', 'unitTv'])
            ->orderBy('kode_tempat')
            ->get();

        return view('tempat.index', compact('daftar_tempat'));
    }

    // Hanya PS dan TV Di Tempat yang tersedia dan belum dipasangkan.
    public function formulirTambah(): View
    {
        $daftar_ps = UnitPs::where('penempatan', 'di_tempat')
            ->where('status', 'tersedia')
            ->whereNotIn('id', Tempat::select('unit_ps_id'))
            ->orderBy('kode_ps')
            ->get();

        $daftar_tv = UnitTv::where('penempatan', 'di_tempat')
            ->where('status', 'tersedia')
            ->whereNotIn('id', Tempat::select('unit_tv_id'))
            ->orderBy('kode_tv')
            ->get();

        return view('tempat.tambah', compact(
            'daftar_ps',
            'daftar_tv'
        ));
    }

    // Menyimpan tempat baru dan memeriksa penempatan di sisi server.
    public function simpan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_tempat' => [
                'required',
                'string',
                'max:100',
            ],
            'unit_ps_id' => [
                'required',
                'integer',
                'exists:unit_ps,id',
            ],
            'unit_tv_id' => [
                'required',
                'integer',
                'exists:unit_tvs,id',
            ],
        ]);

        DB::transaction(function () use ($data) {
            $ps = UnitPs::whereKey($data['unit_ps_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $tv = UnitTv::whereKey($data['unit_tv_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $ps->penempatan !== 'di_tempat'
                || $ps->status !== 'tersedia'
                || Tempat::where('unit_ps_id', $ps->id)->exists()
            ) {
                throw ValidationException::withMessages([
                    'unit_ps_id' => 'PS harus berpenempatan Di Tempat, berstatus Tersedia, dan belum dipasangkan ke tempat lain.',
                ]);
            }

            if (
                $tv->penempatan !== 'di_tempat'
                || $tv->status !== 'tersedia'
                || Tempat::where('unit_tv_id', $tv->id)->exists()
            ) {
                throw ValidationException::withMessages([
                    'unit_tv_id' => 'TV harus berpenempatan Di Tempat, berstatus Tersedia, dan belum dipasangkan ke tempat lain.',
                ]);
            }

            // Membuat kode tempat otomatis.
            $nomor = 1;

            do {
                $kodeTempat = 'TMP-' . str_pad(
                    $nomor,
                    3,
                    '0',
                    STR_PAD_LEFT
                );

                $nomor++;
            } while (Tempat::where('kode_tempat', $kodeTempat)->exists());

            Tempat::create([
                'kode_tempat' => $kodeTempat,
                'nama_tempat' => $data['nama_tempat'],
                'unit_ps_id' => $ps->id,
                'unit_tv_id' => $tv->id,
            ]);
        });

        return redirect()
            ->route($this->routeDaftar())
            ->with('success', 'Tempat berhasil ditambahkan.');
    }

    // Menampilkan pilihan unit untuk mengubah tempat.
    public function formulirUbah(Tempat $tempat): View
    {
        $this->pastikanTidakSedangDigunakan($tempat);

        $daftar_ps = UnitPs::where('penempatan', 'di_tempat')
            ->where(function ($query) use ($tempat) {
                $query->where(function ($subQuery) use ($tempat) {
                    $subQuery->where('status', 'tersedia')
                        ->whereNotIn(
                            'id',
                            Tempat::where('id', '!=', $tempat->id)
                                ->select('unit_ps_id')
                        );
                })->orWhere('id', $tempat->unit_ps_id);
            })
            ->orderBy('kode_ps')
            ->get();

        $daftar_tv = UnitTv::where('penempatan', 'di_tempat')
            ->where(function ($query) use ($tempat) {
                $query->where(function ($subQuery) use ($tempat) {
                    $subQuery->where('status', 'tersedia')
                        ->whereNotIn(
                            'id',
                            Tempat::where('id', '!=', $tempat->id)
                                ->select('unit_tv_id')
                        );
                })->orWhere('id', $tempat->unit_tv_id);
            })
            ->orderBy('kode_tv')
            ->get();

        return view('tempat.ubah', compact(
            'tempat',
            'daftar_ps',
            'daftar_tv'
        ));
    }

    // Menyimpan perubahan pasangan PS dan TV.
    public function perbarui(
        Request $request,
        Tempat $tempat
    ): RedirectResponse {
        $this->pastikanTidakSedangDigunakan($tempat);

        $data = $request->validate([
            'nama_tempat' => [
                'required',
                'string',
                'max:100',
            ],
            'unit_ps_id' => [
                'required',
                'integer',
                'exists:unit_ps,id',
            ],
            'unit_tv_id' => [
                'required',
                'integer',
                'exists:unit_tvs,id',
            ],
        ]);

        DB::transaction(function () use ($data, $tempat) {
            $tempatTerkunci = Tempat::whereKey($tempat->id)
                ->lockForUpdate()
                ->firstOrFail();

            $psLama = UnitPs::whereKey($tempatTerkunci->unit_ps_id)
                ->lockForUpdate()
                ->firstOrFail();

            $tvLama = UnitTv::whereKey($tempatTerkunci->unit_tv_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Memastikan tempat tidak sedang digunakan pelanggan.
            if (
                $psLama->status === 'disewa'
                || $tvLama->status === 'disewa'
            ) {
                throw ValidationException::withMessages([
                    'tempat' => 'Tempat sedang digunakan pelanggan dan tidak dapat diubah.',
                ]);
            }

            $ps = UnitPs::whereKey($data['unit_ps_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $tv = UnitTv::whereKey($data['unit_tv_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $psBerubah = (int) $ps->id !== (int) $tempatTerkunci->unit_ps_id;
            $tvBerubah = (int) $tv->id !== (int) $tempatTerkunci->unit_tv_id;

            // Semua PS yang dipasang harus berpenempatan Di Tempat.
            if ($ps->penempatan !== 'di_tempat') {
                throw ValidationException::withMessages([
                    'unit_ps_id' => 'PS untuk Tempat harus memiliki penempatan Di Tempat. Ubah penempatan PS terlebih dahulu.',
                ]);
            }

            if (
                $psBerubah
                && (
                    $ps->status !== 'tersedia'
                    || Tempat::where('unit_ps_id', $ps->id)
                        ->where('id', '!=', $tempatTerkunci->id)
                        ->exists()
                )
            ) {
                throw ValidationException::withMessages([
                    'unit_ps_id' => 'PS pengganti harus tersedia dan belum dipasangkan ke tempat lain.',
                ]);
            }

            // Semua TV yang dipasang harus berpenempatan Di Tempat.
            if ($tv->penempatan !== 'di_tempat') {
                throw ValidationException::withMessages([
                    'unit_tv_id' => 'TV untuk Tempat harus memiliki penempatan Di Tempat. Ubah penempatan TV terlebih dahulu.',
                ]);
            }

            if (
                $tvBerubah
                && (
                    $tv->status !== 'tersedia'
                    || Tempat::where('unit_tv_id', $tv->id)
                        ->where('id', '!=', $tempatTerkunci->id)
                        ->exists()
                )
            ) {
                throw ValidationException::withMessages([
                    'unit_tv_id' => 'TV pengganti harus tersedia dan belum dipasangkan ke tempat lain.',
                ]);
            }

            $tempatTerkunci->update([
                'nama_tempat' => $data['nama_tempat'],
                'unit_ps_id' => $ps->id,
                'unit_tv_id' => $tv->id,
            ]);
        });

        return redirect()
            ->route($this->routeDaftar())
            ->with('success', 'Data tempat berhasil diperbarui.');
    }

    // Mencegah perubahan tempat jika PS atau TV sedang disewa.
    private function pastikanTidakSedangDigunakan(Tempat $tempat): void
    {
        $tempat->loadMissing(['unitPs', 'unitTv']);

        if (
            $tempat->unitPs?->status === 'disewa'
            || $tempat->unitTv?->status === 'disewa'
        ) {
            abort(403, 'Tempat sedang digunakan dan tidak dapat diubah.');
        }
    }

    // Route Tempat tersedia untuk Owner dan Admin.
    private function routeDaftar(): string
    {
        return auth()->user()->peran === 'owner'
            ? 'owner.tempat.index'
            : 'admin.tempat.index';
    }
}
