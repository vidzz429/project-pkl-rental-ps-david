<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\DokumentasiPenyewaan;
use App\Models\Penyewaan;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DokumentasiPenyewaanController extends Controller
{
    /**
     * Menampilkan formulir dokumentasi.
     */
    public function formulir(Penyewaan $penyewaan): View
    {
        abort_unless(
            $penyewaan->jenis_sewa === 'dibawa_pulang',
            404
        );

        $tahap = $penyewaan->status_penyewaan === 'berjalan'
            ? 'sebelum'
            : 'sesudah';

        $daftarDokumentasi = $penyewaan
            ->dokumentasi()
            ->with('pengunggah')
            ->orderBy('created_at')
            ->get();

        return view(
            'kasir.penyewaan.dokumentasi',
            compact(
                'penyewaan',
                'tahap',
                'daftarDokumentasi'
            )
        );
    }

    /**
     * Menyimpan dokumentasi sebelum dan sesudah penyewaan.
     */
    public function simpan(
        Request $request,
        Penyewaan $penyewaan
    ): RedirectResponse {
        abort_unless(
            $penyewaan->jenis_sewa === 'dibawa_pulang',
            404
        );

        // Tahap ditentukan dari status transaksi di database.
        // Tidak menerima keputusan tahap dari input pengguna.
        $tahap = $penyewaan->status_penyewaan === 'berjalan'
            ? 'sebelum'
            : 'sesudah';

        $adaKtp = $penyewaan->dokumentasi()
            ->where('jenis_dokumentasi', 'ktp')
            ->exists();

        $adaFotoSebelum = $penyewaan->dokumentasi()
            ->where('jenis_dokumentasi', 'foto_sebelum')
            ->exists();

        $adaFotoSesudah = $penyewaan->dokumentasi()
            ->where('jenis_dokumentasi', 'foto_sesudah')
            ->exists();

        $aturan = [];

        if ($tahap === 'sebelum') {
            $aturan = [
                'ktp' => [
                    $adaKtp ? 'nullable' : 'required',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:5120',
                ],

                'foto_sebelum' => [
                    $adaFotoSebelum ? 'nullable' : 'required',
                    'array',
                    'min:1',
                    'max:10',
                ],

                'foto_sebelum.*' => [
                    'required',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:5120',
                ],
            ];
        } else {
            $aturan = [
                'foto_sesudah' => [
                    $adaFotoSesudah ? 'nullable' : 'required',
                    'array',
                    'min:1',
                    'max:10',
                ],

                'foto_sesudah.*' => [
                    'required',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:5120',
                ],
            ];
        }

        $request->validate($aturan, [
            'ktp.required' => 'Foto KTP pelanggan wajib diunggah.',
            'ktp.image' => 'File KTP harus berupa gambar.',
            'ktp.mimes' => 'Format KTP harus JPG, JPEG, PNG, atau WEBP.',
            'ktp.max' => 'Ukuran foto KTP maksimal 5 MB.',

            'foto_sebelum.required' => 'Foto kondisi PS sebelum dibawa pulang wajib diunggah.',
            'foto_sebelum.min' => 'Unggah minimal satu foto kondisi sebelum.',
            'foto_sebelum.max' => 'Maksimal 10 foto dalam sekali unggah.',
            'foto_sebelum.*.image' => 'Semua foto sebelum harus berupa gambar.',
            'foto_sebelum.*.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto_sebelum.*.max' => 'Ukuran setiap foto maksimal 5 MB.',

            'foto_sesudah.required' => 'Foto kondisi PS setelah dikembalikan wajib diunggah.',
            'foto_sesudah.min' => 'Unggah minimal satu foto kondisi sesudah.',
            'foto_sesudah.max' => 'Maksimal 10 foto dalam sekali unggah.',
            'foto_sesudah.*.image' => 'Semua foto sesudah harus berupa gambar.',
            'foto_sesudah.*.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto_sesudah.*.max' => 'Ukuran setiap foto maksimal 5 MB.',
        ]);

        $fileTersimpan = [];

        try {
            DB::transaction(function () use (
                $request,
                $penyewaan,
                $tahap,
                &$fileTersimpan
            ) {
                $simpanFile = function (
                    $file,
                    string $jenis
                ) use (
                    $penyewaan,
                    &$fileTersimpan
                ): void {
                    $path = $file->store(
                        'penyewaan/' . $penyewaan->id . '/' . $jenis,
                        'local'
                    );

                    if (!$path) {
                        throw new \RuntimeException(
                            'File dokumentasi gagal disimpan.'
                        );
                    }

                    $fileTersimpan[] = $path;

                    DokumentasiPenyewaan::create([
                        'penyewaan_id' => $penyewaan->id,
                        'jenis_dokumentasi' => $jenis,
                        'path' => $path,
                        'nama_asli' => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType()
                            ?: 'application/octet-stream',
                        'ukuran_byte' => $file->getSize(),
                        'uploaded_by' => auth()->id(),
                    ]);
                };

                if ($tahap === 'sebelum') {
                    if ($request->hasFile('ktp')) {
                        $adaKtp = $penyewaan->dokumentasi()
                            ->where('jenis_dokumentasi', 'ktp')
                            ->exists();

                        if (!$adaKtp) {
                            $simpanFile(
                                $request->file('ktp'),
                                'ktp'
                            );
                        }
                    }

                    foreach (
                        $request->file('foto_sebelum', [])
                        as $foto
                    ) {
                        $simpanFile($foto, 'foto_sebelum');
                    }
                } else {
                    foreach (
                        $request->file('foto_sesudah', [])
                        as $foto
                    ) {
                        $simpanFile($foto, 'foto_sesudah');
                    }
                }
            });
        } catch (\Throwable $exception) {
            if (!empty($fileTersimpan)) {
                Storage::disk('local')->delete($fileTersimpan);
            }

            throw $exception;
        }

        return redirect()
            ->route('kasir.penyewaan.dokumentasi', $penyewaan)
            ->with(
                'success',
                'Dokumentasi penyewaan berhasil disimpan.'
            );
    }

    /**
     * Melihat file dokumentasi secara privat.
     */
    public function lihat(
        DokumentasiPenyewaan $dokumentasi
    ): BinaryFileResponse {
        $pengguna = auth()->user();

        abort_unless(
            $pengguna &&
                $pengguna->aktif &&
                in_array(
                    $pengguna->peran,
                    ['owner', 'admin', 'cashier'],
                    true
                ),
            403,
            'Kamu tidak memiliki izin melihat dokumentasi.'
        );

        $disk = Storage::disk('local');

        abort_unless(
            $disk->exists($dokumentasi->path),
            404,
            'File dokumentasi tidak ditemukan.'
        );

        $absolutePath = $disk->path($dokumentasi->path);

        abort_unless(
            is_file($absolutePath) && is_readable($absolutePath),
            404,
            'File dokumentasi tidak dapat dibaca.'
        );

        $mimeType = mime_content_type($absolutePath)
            ?: $dokumentasi->mime_type
            ?: 'application/octet-stream';

        abort_unless(
            str_starts_with($mimeType, 'image/'),
            415,
            'File dokumentasi bukan gambar yang didukung.'
        );

        // Bersihkan keluaran tambahan sebelum mengirim gambar.
        if (ob_get_level() > 0) {
            @ob_clean();
        }

        return response()->file($absolutePath, [
            'Content-Type' => $mimeType,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }
}
