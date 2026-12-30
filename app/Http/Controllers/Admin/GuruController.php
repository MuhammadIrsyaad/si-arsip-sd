<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreGuruRequest;
use App\Http\Requests\Admin\UpdateGuruRequest;
use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

/**
 * Mengelola akun guru dan status keaktifannya oleh admin.
 */
class GuruController extends Controller
{
    public function index(Request $request): View
    {
        $query = Guru::with('user');

        if ($request->filled('q')) {
            $keyword = trim((string) $request->input('q'));
            $query->where(function ($q) use ($keyword) {
                $q->where('nama', 'like', "%{$keyword}%")
                    ->orWhere('nip', 'like', "%{$keyword}%")
                    ->orWhereHas('user', fn ($u) => $u->where('email', 'like', "%{$keyword}%"));
            });
        }

        if ($request->filled('status')) {
            $isActive = $request->input('status') === 'aktif';
            $query->whereHas('user', fn ($u) => $u->where('is_active', $isActive));
        }

        $guruList = $query->orderBy('nama')->paginate(10)->withQueryString();

        return view('admin.guru.index', compact('guruList'));
    }

    public function create(): View
    {
        return view('admin.guru.create');
    }

    public function store(StoreGuruRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $request) {
            $user = User::create([
                'name' => $data['nama'],
                'email' => $data['email'],
                'role' => 'guru',
                'is_active' => $request->boolean('is_active', true),
                'password' => Hash::make($data['password']),
                'email_verified_at' => now(),
            ]);

            Guru::create([
                'user_id' => $user->id,
                'nama' => $data['nama'],
                'nip' => filled($data['nip'] ?? null) ? trim((string) $data['nip']) : null,
            ]);
        });

        return redirect()->route('admin.guru.index')
            ->with('success', 'Akun guru berhasil ditambahkan.');
    }

    public function edit(Guru $guru): View
    {
        $guru->load('user');

        return view('admin.guru.edit', compact('guru'));
    }

    public function update(UpdateGuruRequest $request, Guru $guru): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $request, $guru) {
            $userData = [
                'name' => $data['nama'],
                'email' => $data['email'],
                'is_active' => $request->boolean('is_active'),
            ];

            if (! empty($data['password'])) {
                $userData['password'] = Hash::make($data['password']);
            }

            $guru->user()->update($userData);
            $guru->update([
                'nama' => $data['nama'],
                'nip' => filled($data['nip'] ?? null) ? trim((string) $data['nip']) : null,
            ]);
        });

        return redirect()->route('admin.guru.index')
            ->with('success', 'Data akun guru berhasil diperbarui.');
    }

    public function toggleStatus(Guru $guru): RedirectResponse
    {
        $guru->load('user');
        $newStatus = ! $guru->user->is_active;
        $guru->user->update(['is_active' => $newStatus]);

        $label = $newStatus ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.guru.index')
            ->with('success', "Akun guru {$guru->nama} berhasil {$label}.");
    }

    public function resetPassword(Request $request, Guru $guru): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $guru->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin.guru.index')
            ->with('success', "Kata sandi akun {$guru->nama} berhasil direset.");
    }

    public function destroy(Guru $guru): RedirectResponse
    {
        $nama = $guru->nama;

        DB::transaction(function () use ($guru) {
            $guru->user()->delete();
        });

        return redirect()->route('admin.guru.index')
            ->with('success', "Akun guru {$nama} berhasil dihapus.");
    }
}
