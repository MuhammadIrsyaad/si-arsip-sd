<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\DokumenGuru;
use App\Models\Guru;
use App\Models\PengumpulanDokumen;
use App\Models\PersyaratanDokumen;
use App\Services\ArsipFileService;
use App\Services\DokumenProgressService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Mengelola daftar pengumpulan, unggah dokumen, dan riwayat pengumpulan milik guru.
 */
class PengumpulanController extends Controller
{
    public function __construct(
        private readonly ArsipFileService $fileService,
        private readonly DokumenProgressService $progressService,
    ) {
    }

    private function resolveGuru(Request $request): Guru
    {
        return $request->user()?->guru ?? abort(403, 'Profil guru tidak ditemukan.');
    }

    public function index(Request $request): View
    {
        $guru = $this->resolveGuru($request);

        $pengumpulanList = PengumpulanDokumen::with('persyaratan')
            ->targetedForGuru($guru)
            ->orderByRaw("CASE WHEN status = 'aktif' THEN 0 ELSE 1 END")
            ->orderBy('tanggal_akhir')
            ->paginate(10);

        $uploadsByPengumpulan = DokumenGuru::where('guru_id', $guru->id)
            ->whereIn('pengumpulan_dokumen_id', $pengumpulanList->pluck('id'))
            ->get()
            ->groupBy('pengumpulan_dokumen_id');

        $summaries = [];
        foreach ($pengumpulanList as $item) {
            $perReq = ($uploadsByPengumpulan->get($item->id) ?? collect())->keyBy('persyaratan_dokumen_id');
            $summaries[$item->id] = $this->progressService->summarizeForPengumpulan($item, $perReq);
        }

        return view('guru.pengumpulan.index', compact('guru', 'pengumpulanList', 'summaries'));
    }

    public function show(Request $request, PengumpulanDokumen $pengumpulan): View
    {
        $guru = $this->resolveGuru($request);
        abort_unless($pengumpulan->isTargetedFor($guru), 403, 'Anda tidak memiliki akses ke pengumpulan dokumen ini.');

        $pengumpulan->load('persyaratan');

        $uploads = DokumenGuru::where('pengumpulan_dokumen_id', $pengumpulan->id)
            ->where('guru_id', $guru->id)
            ->get()
            ->keyBy('persyaratan_dokumen_id');

        $summary = $this->progressService->summarizeForPengumpulan($pengumpulan, $uploads);

        return view('guru.pengumpulan.show', compact('guru', 'pengumpulan', 'uploads', 'summary'));
    }

    public function upload(Request $request, PengumpulanDokumen $pengumpulan, PersyaratanDokumen $persyaratan): RedirectResponse
    {
        $guru = $this->resolveGuru($request);

        abort_unless($pengumpulan->isTargetedFor($guru), 403, 'Anda tidak memiliki akses ke pengumpulan dokumen ini.');
        abort_unless($persyaratan->pengumpulan_dokumen_id === $pengumpulan->id, 404);

        if (! $pengumpulan->is_within_period) {
            return back()->with('error', 'Periode pengumpulan dokumen ini sudah tidak aktif atau telah berakhir.');
        }

        $existing = DokumenGuru::where('pengumpulan_dokumen_id', $pengumpulan->id)
            ->where('persyaratan_dokumen_id', $persyaratan->id)
            ->where('guru_id', $guru->id)
            ->first();

        if ($existing && $existing->status === 'disetujui') {
            abort(403, 'Dokumen yang sudah disetujui tidak dapat diganti.');
        }

        $allowedMimes = $persyaratan->allowed_extensions;
        $mimesRule = implode(',', $allowedMimes);
        $maxKb = (int) $persyaratan->maksimal_ukuran;

        $request->validate([
            'file' => ['required', 'file', "mimes:{$mimesRule}", "max:{$maxKb}"],
        ], [
            'file.required' => 'Pilih file dokumen terlebih dahulu.',
            'file.file' => 'Berkas yang diunggah tidak valid.',
            'file.mimes' => 'Format file untuk ' . $persyaratan->nama_dokumen . ' harus: ' . strtoupper(implode(', ', $allowedMimes)) . '.',
            'file.max' => 'Ukuran file untuk ' . $persyaratan->nama_dokumen . ' maksimal ' . $persyaratan->max_size_label . '.',
        ]);

        $folder = "dokumen_guru/{$pengumpulan->id}/{$guru->id}";
        $stored = $existing
            ? $this->fileService->replace($request->file('file'), $folder, $existing->file_path)
            : $this->fileService->store($request->file('file'), $folder);

        DokumenGuru::updateOrCreate(
            [
                'pengumpulan_dokumen_id' => $pengumpulan->id,
                'persyaratan_dokumen_id' => $persyaratan->id,
                'guru_id' => $guru->id,
            ],
            [
                'file_path' => $stored['path'],
                'nama_file_asli' => $stored['original_name'],
                'status' => 'menunggu',
                'catatan_admin' => null,
                'diperiksa_oleh' => null,
                'diperiksa_pada' => null,
            ]
        );

        return redirect()->route('guru.pengumpulan.show', $pengumpulan)
            ->with('success', "Dokumen \"{$persyaratan->nama_dokumen}\" berhasil diunggah dan menunggu pemeriksaan.");
    }

    public function preview(Request $request, DokumenGuru $dokumenGuru): StreamedResponse|RedirectResponse
    {
        $guru = $this->resolveGuru($request);
        abort_unless($dokumenGuru->guru_id === $guru->id, 403, 'Anda tidak memiliki izin untuk melihat dokumen guru lain.');

        return $this->fileService->preview($dokumenGuru);
    }

    public function download(Request $request, DokumenGuru $dokumenGuru): StreamedResponse
    {
        $guru = $this->resolveGuru($request);
        abort_unless($dokumenGuru->guru_id === $guru->id, 403, 'Anda tidak memiliki izin untuk mengunduh dokumen guru lain.');

        return $this->fileService->download($dokumenGuru);
    }

    public function riwayat(Request $request): View
    {
        $guru = $this->resolveGuru($request);

        $query = DokumenGuru::with(['pengumpulan', 'persyaratan', 'pemeriksa'])
            ->where('guru_id', $guru->id);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('q')) {
            $keyword = trim((string) $request->input('q'));
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_file_asli', 'like', "%{$keyword}%")
                    ->orWhereHas('persyaratan', fn ($p) => $p->where('nama_dokumen', 'like', "%{$keyword}%"))
                    ->orWhereHas('pengumpulan', fn ($c) => $c->where('nama_pengumpulan', 'like', "%{$keyword}%"));
            });
        }

        $riwayatList = $query->latest('updated_at')->paginate(12)->withQueryString();

        return view('guru.riwayat', compact('guru', 'riwayatList'));
    }
}
