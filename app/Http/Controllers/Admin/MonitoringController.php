<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DokumenGuru;
use App\Models\Guru;
use App\Models\PengumpulanDokumen;
use App\Services\ArsipFileService;
use App\Services\DokumenProgressService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Memantau progres pengumpulan dokumen guru dan melakukan verifikasi berkas oleh admin.
 */
class MonitoringController extends Controller
{
    public function __construct(
        private readonly DokumenProgressService $progressService,
        private readonly ArsipFileService $fileService,
    ) {
    }

    public function index(Request $request): View
    {
        $pengumpulanOptions = PengumpulanDokumen::with('persyaratan')
            ->orderByRaw("CASE WHEN status = 'aktif' THEN 0 ELSE 1 END")
            ->latest('id')
            ->get();

        $selectedPengumpulan = null;
        if ($request->filled('pengumpulan_id')) {
            $selectedPengumpulan = $pengumpulanOptions->firstWhere('id', (int) $request->input('pengumpulan_id'));
        }
        $selectedPengumpulan ??= $pengumpulanOptions->first();

        $guruRows = collect();

        if ($selectedPengumpulan) {
            $targetQuery = $selectedPengumpulan->resolveTargetGurus();

            if ($request->filled('q')) {
                $keyword = trim((string) $request->input('q'));
                $targetQuery->where(function ($q) use ($keyword) {
                    $q->where('nama', 'like', "%{$keyword}%")
                        ->orWhere('nip', 'like', "%{$keyword}%");
                });
            }

            $gurus = $targetQuery->orderBy('nama')->get();

            $uploadsByGuru = DokumenGuru::where('pengumpulan_dokumen_id', $selectedPengumpulan->id)
                ->whereIn('guru_id', $gurus->pluck('id'))
                ->get()
                ->groupBy('guru_id');

            $guruRows = $gurus->map(function (Guru $guru) use ($selectedPengumpulan, $uploadsByGuru) {
                $uploads = ($uploadsByGuru->get($guru->id) ?? collect())->keyBy('persyaratan_dokumen_id');
                $summary = $this->progressService->summarizeForPengumpulan($selectedPengumpulan, $uploads);

                return [
                    'guru' => $guru,
                    'summary' => $summary,
                ];
            });

            $statusFilter = $request->input('status_pengumpulan');
            if ($statusFilter) {
                $guruRows = $guruRows->filter(function (array $row) use ($statusFilter) {
                    $s = $row['summary'];

                    return match ($statusFilter) {
                        'lengkap' => $s['total'] > 0 && $s['sudah_dikumpulkan'] === $s['total'],
                        'belum_lengkap' => $s['belum_dikumpulkan'] > 0,
                        'perlu_pemeriksaan' => $s['menunggu'] > 0,
                        'ada_ditolak' => $s['ditolak'] > 0,
                        'disetujui_semua' => $s['total'] > 0 && $s['disetujui'] === $s['total'],
                        default => true,
                    };
                });
            }

            $sort = $request->input('sort', 'nama_asc');
            $guruRows = match ($sort) {
                'kelengkapan_desc' => $guruRows->sortByDesc(fn ($r) => $r['summary']['persentase'])->values(),
                'kelengkapan_asc' => $guruRows->sortBy(fn ($r) => $r['summary']['persentase'])->values(),
                default => $guruRows->sortBy(fn ($r) => mb_strtolower($r['guru']->nama))->values(),
            };
        }

        return view('admin.monitoring.index', [
            'pengumpulanOptions' => $pengumpulanOptions,
            'selectedPengumpulan' => $selectedPengumpulan,
            'guruRows' => $guruRows,
        ]);
    }

    public function show(PengumpulanDokumen $pengumpulan, Guru $guru): View
    {
        abort_unless($pengumpulan->isTargetedFor($guru) || DokumenGuru::where('pengumpulan_dokumen_id', $pengumpulan->id)->where('guru_id', $guru->id)->exists(), 404);

        $pengumpulan->load('persyaratan');
        $guru->load('user');

        $uploads = DokumenGuru::with('pemeriksa')
            ->where('pengumpulan_dokumen_id', $pengumpulan->id)
            ->where('guru_id', $guru->id)
            ->get()
            ->keyBy('persyaratan_dokumen_id');

        $summary = $this->progressService->summarizeForPengumpulan($pengumpulan, $uploads);

        return view('admin.monitoring.show', compact('pengumpulan', 'guru', 'uploads', 'summary'));
    }

    public function verify(Request $request, DokumenGuru $dokumenGuru): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['disetujui', 'ditolak'])],
            'catatan_admin' => ['required_if:status,ditolak', 'nullable', 'string', 'max:1000'],
        ], [
            'status.required' => 'Status pemeriksaan wajib dipilih.',
            'status.in' => 'Status pemeriksaan tidak valid.',
            'catatan_admin.required_if' => 'Alasan penolakan wajib diisi apabila dokumen ditolak.',
            'catatan_admin.max' => 'Catatan admin maksimal 1000 karakter.',
        ]);

        $dokumenGuru->update([
            'status' => $validated['status'],
            'catatan_admin' => $validated['status'] === 'ditolak'
                ? trim((string) $validated['catatan_admin'])
                : ($validated['catatan_admin'] ?? null),
            'diperiksa_oleh' => $request->user()?->id,
            'diperiksa_pada' => now(),
        ]);

        $message = $validated['status'] === 'disetujui'
            ? 'Dokumen berhasil disetujui.'
            : 'Dokumen ditandai perlu diperbaiki dan alasan telah disimpan.';

        return redirect()->route('admin.monitoring.show', [
            'pengumpulan' => $dokumenGuru->pengumpulan_dokumen_id,
            'guru' => $dokumenGuru->guru_id,
        ])->with('success', $message);
    }

    public function preview(DokumenGuru $dokumenGuru): StreamedResponse|RedirectResponse
    {
        return $this->fileService->preview($dokumenGuru);
    }

    public function download(DokumenGuru $dokumenGuru): StreamedResponse
    {
        return $this->fileService->download($dokumenGuru);
    }
}
