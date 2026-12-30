<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Mengelola profil dan perubahan kata sandi akun guru.
 */
class ProfilController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();
        $guru = $user->guru ?? abort(403, 'Profil guru tidak ditemukan.');

        return view('guru.profil', compact('user', 'guru'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $guru = $user->guru ?? abort(403, 'Profil guru tidak ditemukan.');

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        DB::transaction(function () use ($validated, $user, $guru) {
            $userData = [
                'name' => $validated['nama'],
                'email' => $validated['email'],
            ];

            if (! empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }

            $user->update($userData);
            $guru->update(['nama' => $validated['nama']]);
        });

        return redirect()->route('guru.profil.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
