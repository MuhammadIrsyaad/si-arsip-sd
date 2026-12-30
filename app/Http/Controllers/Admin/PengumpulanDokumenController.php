<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PengumpulanDokumenRequest;
use App\Models\DokumenGuru;
use App\Models\Guru;
use App\Models\PengumpulanDokumen;
use App\Services\ArsipFileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Mengelola permintaan pengumpulan dokumen dan daftar persyaratan dinamis oleh admin.
 */
class PengumpulanDokumenController extends Controller
{
    public function __construct(private readonly ArsipFileService $fileService)
    {
    }

    public function index(Request $request): View
    {
        $query = PengumpulanDokumen::withCount('persyaratan');

        if ($request->filled('q')) {
            $keyword = trim((string) $request->input('q'));
            $query->where('nama_pengumpulan', 'like', "%{$keyword}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $pengumpulanList = $query->latest('id')->paginate(10)->withQueryString();

        return view('admin.pengumpulan.index', compact('pengumpulanList'));
    }

    public function create(): View
    {
        $guruAktif = Guru::with('user')
            ->whereHas('user', fn ($q) => $q->where('is_active', true))
            ->orderBy('nama')
            ->get();

        return view('admin.pengumpulan.create', [
            'guruAktif' => $guruAktif,
            'allowedFormats' => config('arsip.allowed_mimes'),
        ]);
    }

    public function store(PengumpulanDokumenRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $request) {
            $pengumpulan = PengumpulanDokumen::create([
                'nama_pengumpulan' => $data['nama_pengumpulan'],
                'deskripsi' => $data['deskripsi'] ?? null,
                'tanggal_mulai' => $data['tanggal_mulai'],
                'tanggal_akhir' => $data['tanggal_akhir'],
                'status' => $data['status'],
                'target_mode' => $data['target_mode'],
                'created_by' => $request->user()?->id,
            ]);

            $this->syncPersyaratan($pengumpulan, $data['persyaratan']);
            $this->syncTarget($pengumpulan, $data['target_mode'], $data['guru_ids'] ?? []);
        });

        return redirect()->route('admin.pengumpulan.index')
            ->with('success', 'Permintaan pengumpulan dokumen berhasil dibuat.');
    }

    public function show(PengumpulanDokumen $pengumpulan): View
    {
        $pengumpulan->load(['persyaratan', 'creator']);
        $targetGurus = $pengumpulan->resolveTargetGurus()->orderBy('nama')->get();

        return view('admin.pengumpulan.show', compact('pengumpulan', 'targetGurus'));
    }

    public function edit(PengumpulanDokumen $pengumpulan): View
    {
        $pengumpulan->load(['persyaratan', 'targetGuru']);

        $guruAktif = Guru::with('user')
            ->whereHas('user', fn ($q) => $q->where('is_active', true))
            ->orderBy('nama')
            ->get();

        return view('admin.pengumpulan.edit', [
            'pengumpulan' => $pengumpulan,
            'guruAktif' => $guruAktif,
            'allowedFormats' => config('arsip.allowed_mimes'),
        ]);
    }

    public function update(PengumpulanDokumenRequest $request, PengumpulanDokumen $pengumpulan): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($pengumpulan, $data) {
            $pengumpulan->update([
                'nama_pengumpulan' => $data['nama_pengumpulan'],
                'deskripsi' => $data['deskripsi'] ?? null,
                'tanggal_mulai' => $data['tanggal_mulai'],
                'tanggal_akhir' => $data['tanggal_akhir'],
                'status' => $data['status'],
                'target_mode' => $data['target_mode'],
            ]);

            $this->syncPersyaratan($pengumpulan, $data['persyaratan']);
            $this->syncTarget($pengumpulan, $data['target_mode'], $data['guru_ids'] ?? []);
        });

        return redirect()->route('admin.pengumpulan.index')
            ->with('success', 'Permintaan pengumpulan dokumen berhasil diperbarui.');
    }

    public function toggleStatus(PengumpulanDokumen $pengumpulan): RedirectResponse
    {
        $newStatus = $pengumpulan->status === 'aktif' ? 'nonaktif' : 'aktif';
        $pengumpulan->update(['status' => $newStatus]);

        return redirect()->route('admin.pengumpulan.index')
            ->with('success', "Status pengumpulan diubah menjadi {$newStatus}.");
    }

    public function destroy(PengumpulanDokumen $pengumpulan): RedirectResponse
    {
        $paths = $pengumpulan->dokumenGuru()->pluck('file_path')->all();
        $pengumpulan->delete();

        foreach ($paths as $path) {
            $this->fileService->delete($path);
        }

        return redirect()->route('admin.pengumpulan.index')
            ->with('success', 'Permintaan pengumpulan dokumen berhasil dihapus.');
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     */
    private function syncPersyaratan(PengumpulanDokumen $pengumpulan, array $items): void
    {
        $keepIds = [];

        foreach ($items as $item) {
            $payload = [
                'nama_dokumen' => $item['nama_dokumen'],
                'deskripsi' => $item['deskripsi'] ?? null,
                'wajib' => (bool) $item['wajib'],
                'format_file' => implode(',', $item['formats']),
                'maksimal_ukuran' => (int) $item['maksimal_ukuran'],
            ];

            if (! empty($item['id'])) {
                $existing = $pengumpulan->persyaratan()->where('id', $item['id'])->first();
                if ($existing) {
                    $existing->update($payload);
                    $keepIds[] = $existing->id;
                    continue;
                }
            }

            $created = $pengumpulan->persyaratan()->create($payload);
            $keepIds[] = $created->id;
        }

        $removedPaths = DokumenGuru::where('pengumpulan_dokumen_id', $pengumpulan->id)
            ->whereNotIn('persyaratan_dokumen_id', $keepIds)
            ->pluck('file_path')
            ->all();

        $pengumpulan->persyaratan()->whereNotIn('id', $keepIds)->delete();

        foreach ($removedPaths as $path) {
            $this->fileService->delete($path);
        }
    }

    /**
     * @param  array<int, int|string>  $guruIds
     */
    private function syncTarget(PengumpulanDokumen $pengumpulan, string $targetMode, array $guruIds): void
    {
        if ($targetMode === 'semua') {
            $pengumpulan->targetGuru()->detach();
            return;
        }

        $pengumpulan->targetGuru()->sync($guruIds);
    }
}
