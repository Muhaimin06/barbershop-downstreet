<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profil pengguna.
     */
    public function edit(Request $request): View
    {
        $user = $request->user()->loadMissing(['role', 'barber']);

        return view('profile.edit', [
            'user' => $user,
        ]);
    }

    /**
     * Memperbarui informasi profil pengguna.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:120',
            ],

            'username' => [
                'required',
                'string',
                'max:60',
                'alpha_dash',
                Rule::unique('users', 'username')->ignore($user->id),
            ],

            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama maksimal 120 karakter.',

            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung, atau garis bawah.',
            'username.unique' => 'Username sudah digunakan pengguna lain.',

            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan pengguna lain.',
        ]);

        $user->update([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
        ]);

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Informasi profil berhasil diperbarui.');
    }

    /**
     * Mengunggah atau mengganti foto profil.
     */
    public function updatePhoto(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'profile_photo' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'profile_photo.required' => 'Silakan pilih foto profil terlebih dahulu.',
            'profile_photo.image' => 'File harus berupa gambar.',
            'profile_photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'profile_photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $user = $request->user();

        // Simpan foto baru terlebih dahulu.
        $path = $request->file('profile_photo')
            ->store('profile-photos', 'public');

        // Pastikan foto baru berhasil disimpan.
        if (! $path) {
            return back()->withErrors([
                'profile_photo' => 'Foto gagal disimpan. Silakan coba kembali.',
            ]);
        }

        // Simpan lokasi foto baru ke database.
        $oldPhoto = $user->profile_photo_path;

        $saved = $user->forceFill([
            'profile_photo_path' => $path,
        ])->save();

        // Jika database gagal diperbarui, hapus foto baru.
        if (! $saved) {
            Storage::disk('public')->delete($path);

            return back()->withErrors([
                'profile_photo' => 'Foto gagal diperbarui. Silakan coba kembali.',
            ]);
        }

        // Hapus foto lama setelah foto baru berhasil tersimpan.
        if ($oldPhoto && $oldPhoto !== $path) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Foto profil berhasil diperbarui.');
    }

    /**
     * Menghapus foto profil pengguna.
     */
    public function deletePhoto(Request $request): RedirectResponse
    {
        $user = $request->user();

        $oldPhoto = $user->profile_photo_path;

        if (! $oldPhoto) {
            return redirect()
                ->route('profile.edit')
                ->with('success', 'Akun ini belum memiliki foto profil.');
        }

        // Kosongkan foto pada database terlebih dahulu.
        $user->forceFill([
            'profile_photo_path' => null,
        ])->save();

        // Hapus file foto dari penyimpanan.
        Storage::disk('public')->delete($oldPhoto);

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Foto profil berhasil dihapus.');
    }

    /**
     * Memperbarui password pengguna.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => [
                'required',
                'string',
            ],

            'password' => [
                'required',
                'confirmed',
                Password::min(6),
            ],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.min' => 'Password baru minimal 6 karakter.',
        ]);

        // Periksa password lama.
        if (! Hash::check($validated['current_password'], $user->password)) {
            return back()
                ->withErrors([
                    'current_password' => 'Password saat ini tidak sesuai.',
                ]);
        }

        // Simpan password baru dalam bentuk hash.
        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Password akun berhasil diperbarui.');
    }
}
