<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PengelolaanKasirController extends Controller
{
    // Menampilkan daftar kasir
    public function daftar(): View
    {
        $daftar_kasir = User::where('peran', 'cashier')
            ->orderBy('name')
            ->get();

        return view('admin.kasir.index', compact('daftar_kasir'));
    }

    // Menampilkan formulir tambah kasir
    public function formulirTambah(): View
    {
        return view('admin.kasir.tambah');
    }

    // Menyimpan akun kasir baru
    public function simpan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $data['peran'] = 'cashier';
        $data['aktif'] = true;

        User::create($data);

        return redirect()->route('admin.kasir.index')
            ->with('success', 'Akun kasir berhasil dibuat.');
    }

    // Menampilkan formulir edit kasir
    public function formulirUbah(User $kasir): View
    {
        if ($kasir->peran !== 'cashier') {
            abort(404);
        }

        return view('admin.kasir.ubah', compact('kasir'));
    }

    // Memperbarui data kasir
    public function perbarui(Request $request, User $kasir): RedirectResponse
    {
        if ($kasir->peran !== 'cashier') {
            abort(404);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($kasir->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $kasir->update($data);

        return redirect()->route('admin.kasir.index')
            ->with('success', 'Data kasir berhasil diperbarui.');
    }

    // Mengaktifkan atau menonaktifkan akun kasir

    public function ubahStatus(User $kasir): RedirectResponse
    {
        if ($kasir->peran !== 'cashier') {
            abort(404);
        }

        // Admin tidak boleh menonaktifkan akun sendiri
        if ($kasir->id === auth()->id()) {
            return back()->with('error', 'Anda tidak bisa menonaktifkan akun sendiri.');
        }

        $kasir->update([
            'aktif' => !$kasir->aktif,
        ]);

        return redirect()->route('admin.kasir.index')
            ->with('success', 'Status akun kasir berhasil diubah.');
    }
}
