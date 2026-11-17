<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Tempat;
use App\Models\UnitPs;
use App\Models\UnitTv;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengelolaanTempatController extends Controller
{
    //menampilkan daftar 
    public function daftar(): View
    {
        $daftar_tempat = Tempat::with(['unitPs', 'unitTv'])
            ->orderBy('kode_tempat')
            ->get();

        return view('tempat.index', compact('daftar_tempat'));
    }
    public function formulirTambah(): View
    {
        $daftar_ps = UnitPs::where('status', 'tersedia')
            ->whereNotIn('id', Tempat::select('unit_ps_id'))
            ->orderBy('kode_ps')
            ->get();

        $daftar_tv = UnitTv::where('status', 'tersedia')
            ->whereNotIn('id', Tempat::select('unit_tv_id'))
            ->orderBy('kode_tv')
            ->get();

        return view('tempat.tambah', compact(
            'daftar_ps',
            'daftar_tv'
        ));
    }

    // menyimpan tempat baru
    public function simpan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_tempat' => [
                'required',
                'string',
                'max:100'
            ],
            'unit_ps_id' => [
                'required',
                'integer',
                'exists:unit_ps,id'
            ],
            'unit_tv_id' => [
                'required',
                'integer',
                'exists:unit_tvs,id'
            ],
        ]);

        // memastikan ps tersedia dan belum dipasangkan
        $ps = UnitPs::findOrFail($data['unit_ps_id']);

        if (
            $ps->status !== 'tersedia' ||
            Tempat::where('unit_ps_id', $ps->id)->exists()
        ) {
            return back()->withInput()->withErrors([
                'unit_ps_id' => 'PS tidak tersedia atau sudah dipasangkan ke tempat lain.',
            ]);
        }

        // memastikan  tv tersedia dan belum dipasangkan
        $tv = UnitTv::findOrFail($data['unit_tv_id']);

        if (
            $tv->status !== 'tersedia' ||
            Tempat::where('unit_tv_id', $tv->id)->exists()
        ) {
            return back()->withInput()->withErrors([
                'unit_tv_id' => 'TV tidak tersedia'
            ]);
        }
        // membuat kode temoat otomatis
        $nomor = 1;

        do {
            $kodeTempat = 'TMP-' . str_pad($nomor, 3, '0', STR_PAD_LEFT);
            $nomor++;
        } while (Tempat::where('kode_tempat', $kodeTempat)->exists());

        Tempat::create([
            'kode_tempat' => $kodeTempat,
            'nama_tempat' => $data['nama_tempat'],
            'unit_ps_id' => $data['unit_ps_id'],
            'unit_tv_id' => $data['unit_tv_id']
        ]);

        return redirect()->route($this->routeDaftar())
            ->with('success', 'Tempat berhasil ditambahkan.');
    }

    // menampilan formulir ubah
    public function formulirUbah(Tempat $tempat): View
    {
        $this->pastikanTidakSedangDigunakan($tempat);

        // unit yg sudah terpasang di tempat lain tidak ditampilkan
        // unit untuk tempat ini bisa dipilih
        $daftar_ps = UnitPs::where(function ($query) use ($tempat) {
            $query->where('status', 'tersedia')
                ->whereNotIn('id', Tempat::where('id', '!=', $tempat->id)
                    ->select('unit_ps_id'));
        })
            ->orWhere('id', $tempat->unit_ps_id)
            ->orderBy('kode_ps')
            ->get();

        $daftar_tv = UnitTv::where(function ($query) use ($tempat) {
            $query->where('status', 'tersedia')
                ->whereNotIn('id', Tempat::where('id', '!=', $tempat->id)
                    ->select('unit_tv_id'));
        })
            ->orWhere('id', $tempat->unit_tv_id)
            ->orderBy('kode_tv')
            ->get();
        return view('tempat.ubah', compact(
            'tempat',
            'daftar_ps',
            'daftar_tv'
        ));
    }

    // memperbarui tempat
    public function perbarui(Request $request, Tempat $tempat): RedirectResponse
    {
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
                'exists:unit_ps,id'
            ],
            'unit_tv_id' => [
                'required',
                'integer',
                'exists:unit_tvs,id'
            ],
        ]);
        $ps = UnitPs::findOrFail($data['unit_ps_id']);
        $tv = UnitTv::findOrFail($data['unit_tv_id']);
        // memeriksa ps yg dipilih
        if (
            (int) $data['unit_ps_id'] !== $tempat->unit_ps_id &&
            (
                $ps->status !== 'tersedia' ||
                Tempat::where('unit_ps_id', $ps->id)->exists()
            )
        ) {
            return back()->withInput()->withErrors([
                'unit_ps_id' => 'Ps tidak tersedia atau sudah dipasangkan ke temoat lain'
            ]);
        }
        // memeriksa tv yg dipilih 
        if (
            (int) $data['unit_tv_id'] !== $tempat->unit_tv_id &&
            (
                $tv->status !== 'tersedia' ||
                Tempat::where('unit_tv_id', $tv->id)->exists()
            )
        ) {
            return back()->withInput()->withErrors([
                'unit_tv_id' => 'TV tidak tersedia atau sudah dipasangkan ke temoat lain'
            ]);
        }

        $tempat->update($data);

        return redirect()->route($this->routeDaftar())
            ->with('success', 'Data tempat berhasil diperbarui.');
    }

    // mencegah perubahan  tempat yang sedang digunakan
    private function pastikanTidakSedangDigunakan(Tempat $tempat): void
    {
        $tempat->loadMissing(['unitPs', 'unitTv']);

        if (
            $tempat->unitPs->status === 'disewa' ||
            $tempat->unitTv->status === 'disewa'
        ) {
            abort(403, 'Tempat sedang digunakan dan tidak dapat diubah.');
        }
    }

    // mengarahkan kembali  sesuai peran pengguna
    private function routeDaftar(): string
    {
        return auth()->user()->peran === 'owner'
            ? 'owner.tempat.index' : 'admin.tempat.index';
    }
}
