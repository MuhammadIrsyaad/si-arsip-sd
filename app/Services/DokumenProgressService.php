<?php

namespace App\Services;

use App\Models\DokumenGuru;
use App\Models\Guru;
use App\Models\PengumpulanDokumen;
use Illuminate\Support\Collection;

/**
 * Menghitung statistik progres kelengkapan pengumpulan dokumen per guru dan keseluruhan.
 */
class DokumenProgressService
{
    /**
     * @param  Collection<int, DokumenGuru>  $uploadsByPersyaratan
     * @return array{total: int, sudah_dikumpulkan: int, belum_dikumpulkan: int, menunggu: int, disetujui: int, ditolak: int, persentase: int}
     */
    public function summarizeForPengumpulan(PengumpulanDokumen $pengumpulan, Collection $uploadsByPersyaratan): array
    {
        $total = $pengumpulan->persyaratan->count();
        $menunggu = 0;
        $disetujui = 0;
        $ditolak = 0;

        foreach ($pengumpulan->persyaratan as $req) {
            /** @var DokumenGuru|null $doc */
            $doc = $uploadsByPersyaratan->get($req->id);
            if (! $doc) {
                continue;
            }

            if ($doc->status === 'menunggu') {
                $menunggu++;
            } elseif ($doc->status === 'disetujui') {
                $disetujui++;
            } elseif ($doc->status === 'ditolak') {
                $ditolak++;
            }
        }

        $sudah = $menunggu + $disetujui + $ditolak;
        $belum = max(0, $total - $sudah);
        $persentase = $total > 0 ? (int) round(($sudah / $total) * 100) : 0;

        return [
            'total' => $total,
            'sudah_dikumpulkan' => $sudah,
            'belum_dikumpulkan' => $belum,
            'menunggu' => $menunggu,
            'disetujui' => $disetujui,
            'ditolak' => $ditolak,
            'persentase' => $persentase,
        ];
    }

    /**
     * Ringkasan progres keseluruhan guru pada seluruh pengumpulan aktif yang ditargetkan kepadanya.
     *
     * @return array{
     *     pengumpulan_aktif: Collection<int, array{pengumpulan: PengumpulanDokumen, summary: array}>,
     *     total_dokumen: int,
     *     sudah_dikumpulkan: int,
     *     belum_dikumpulkan: int,
     *     menunggu: int,
     *     disetujui: int,
     *     ditolak: int,
     *     persentase: int
     * }
     */
    public function summarizeForGuruDashboard(Guru $guru): array
    {
        $aktifList = PengumpulanDokumen::with('persyaratan')
            ->where('status', 'aktif')
            ->targetedForGuru($guru)
            ->orderBy('tanggal_akhir')
            ->get();

        $uploads = DokumenGuru::where('guru_id', $guru->id)
            ->whereIn('pengumpulan_dokumen_id', $aktifList->pluck('id'))
            ->get()
            ->groupBy('pengumpulan_dokumen_id');

        $totals = [
            'total_dokumen' => 0,
            'sudah_dikumpulkan' => 0,
            'belum_dikumpulkan' => 0,
            'menunggu' => 0,
            'disetujui' => 0,
            'ditolak' => 0,
        ];

        $items = $aktifList->map(function (PengumpulanDokumen $pengumpulan) use ($uploads, &$totals) {
            $perReq = ($uploads->get($pengumpulan->id) ?? collect())->keyBy('persyaratan_dokumen_id');
            $summary = $this->summarizeForPengumpulan($pengumpulan, $perReq);

            $totals['total_dokumen'] += $summary['total'];
            $totals['sudah_dikumpulkan'] += $summary['sudah_dikumpulkan'];
            $totals['belum_dikumpulkan'] += $summary['belum_dikumpulkan'];
            $totals['menunggu'] += $summary['menunggu'];
            $totals['disetujui'] += $summary['disetujui'];
            $totals['ditolak'] += $summary['ditolak'];

            return [
                'pengumpulan' => $pengumpulan,
                'summary' => $summary,
            ];
        });

        $persentase = $totals['total_dokumen'] > 0
            ? (int) round(($totals['sudah_dikumpulkan'] / $totals['total_dokumen']) * 100)
            : 0;

        return array_merge($totals, [
            'pengumpulan_aktif' => $items,
            'persentase' => $persentase,
        ]);
    }
}
