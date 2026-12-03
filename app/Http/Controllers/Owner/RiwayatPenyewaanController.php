<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Penyewaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RiwayatPenyewaanController extends Controller
{
    /**
     * Daftar riwayat transaksi.
     */
    public function daftar(Request $request): View
    {
        $filter = $request->validate([
            'pencarian' => ['nullable', 'string', 'max:100'],

            'tanggal_mulai' => [
                'nullable',
                'date_format:Y-m-d',
            ],

            'tanggal_akhir' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:tanggal_mulai',
            ],

            'jenis_sewa' => [
                'nullable',
                'in:di_tempat,dibawa_pulang',
            ],

            'status_penyewaan' => [
                'nullable',
                'in:berjalan,selesai',
            ],
        ]);

        $query = Penyewaan::with([
            'unitPs',
            'unitTv',
            'tempat',
            'kasir',
        ]);

        if (!empty($filter['pencarian'])) {
            $pencarian = trim($filter['pencarian']);

            $query->where(function ($subQuery) use ($pencarian) {
                $subQuery
                    ->where('nama_pelanggan', 'like', "%{$pencarian}%")
                    ->orWhere('kode_penyewaan', 'like', "%{$pencarian}%")
                    ->orWhere('no_hp', 'like', "%{$pencarian}%");
            });
        }

        if (!empty($filter['tanggal_mulai'])) {
            $query->whereDate(
                'mulai_pada',
                '>=',
                $filter['tanggal_mulai']
            );
        }

        if (!empty($filter['tanggal_akhir'])) {
            $query->whereDate(
                'mulai_pada',
                '<=',
                $filter['tanggal_akhir']
            );
        }

        if (!empty($filter['jenis_sewa'])) {
            $query->where(
                'jenis_sewa',
                $filter['jenis_sewa']
            );
        }

        if (!empty($filter['status_penyewaan'])) {
            $query->where(
                'status_penyewaan',
                $filter['status_penyewaan']
            );
        }

        $totalTransaksi = (clone $query)->count();

        $daftar_penyewaan = $query
            ->orderByDesc('mulai_pada')
            ->paginate(15)
            ->withQueryString();

        return view('owner.penyewaan.index', compact(
            'daftar_penyewaan',
            'totalTransaksi'
        ));
    }

    /**
     * Detail penyewaan.
     */
    public function detail(Penyewaan $penyewaan): View
    {
        $penyewaan->load([
            'unitPs',
            'unitTv',
            'tempat',
            'kasir',
            'dendaDibayarOleh',
            'dokumenDiuploadOleh',
            'pengembalianDicatatOleh',
            'dokumentasi.pengunggah',
        ]);

        return view(
            'owner.penyewaan.detail',
            compact('penyewaan')
        );
    }

    /**
     * Melihat dokumentasi melalui route lama
     * /penyewaan/{penyewaan}/dokumen/{jenis}/{index?}
     */
    public function dokumen(
        Penyewaan $penyewaan,
        string $jenis,
        int $index = 0
    ): StreamedResponse {
        $jenisDokumen = [
            'ktp' => 'ktp',
            'sebelum' => 'foto_sebelum',
            'sesudah' => 'foto_sesudah',
        ];

        abort_unless(isset($jenisDokumen[$jenis]), 404);

        $dokumen = $penyewaan->dokumentasi()
            ->where('jenis_dokumentasi', $jenisDokumen[$jenis])
            ->orderBy('id')
            ->skip($index)
            ->firstOrFail();

        $disk = Storage::disk('local');

        abort_unless($disk->exists($dokumen->path), 404);

        return $disk->response(
            $dokumen->path,
            $dokumen->nama_asli,
            [
                'Content-Type' => $dokumen->mime_type,
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store',
            ],
            'inline'
        );
    }
}
