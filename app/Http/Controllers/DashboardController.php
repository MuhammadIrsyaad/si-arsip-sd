<?php

namespace App\Http\Controllers;

use App\Models\DokumenGuru;
use App\Models\Guru;
use App\Models\PengumpulanDokumen;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use App\Services\DokumenProgressService;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Menampilkan dashboard sesuai role pengguna (admin atau guru).
 */
class DashboardController extends Controller
{
    public function __construct(private readonly DokumenProgressService $progressService)
    {
    }

    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->isGuru()) {
            $guru = $user->guru ?? abort(403, 'Profil guru tidak ditemukan.');
            $summary = $this->progressService->summarizeForGuruDashboard($guru);

            return view('guru.dashboard', [
                'guru' => $guru,
                'summary' => $summary,
            ]);
        }

        $now = now();

        $totalSuratMasuk = SuratMasuk::count();
        $totalSuratKeluar = SuratKeluar::count();

        $suratMasukBulanIni = SuratMasuk::whereYear('tanggal_diterima', $now->year)
            ->whereMonth('tanggal_diterima', $now->month)
            ->count();

        $suratKeluarBulanIni = SuratKeluar::whereYear('tanggal_surat', $now->year)
            ->whereMonth('tanggal_surat', $now->month)
            ->count();

        $suratMasukTerbaru = SuratMasuk::latest('tanggal_diterima')
            ->latest('id')
            ->limit(5)
            ->get();

        $suratKeluarTerbaru = SuratKeluar::latest('tanggal_surat')
            ->latest('id')
            ->limit(5)
            ->get();

        $totalGuruAktif = Guru::whereHas('user', fn ($q) => $q->where('is_active', true))->count();
        $pengumpulanAktifCount = PengumpulanDokumen::where('status', 'aktif')->count();
        $dokumenMenungguCount = DokumenGuru::where('status', 'menunggu')->count();

        return view('dashboard.index', compact(
            'totalSuratMasuk',
            'totalSuratKeluar',
            'suratMasukBulanIni',
            'suratKeluarBulanIni',
            'suratMasukTerbaru',
            'suratKeluarTerbaru',
            'totalGuruAktif',
            'pengumpulanAktifCount',
            'dokumenMenungguCount',
        ));
    }
}
