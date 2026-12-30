<?php

namespace App\Http\Controllers;

use App\Exports\SuratKeluarExport;
use App\Exports\SuratMasukExport;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Menyajikan laporan arsip surat masuk/keluar serta ekspor Excel (.xlsx).
 */
class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->validatedFilters($request);
        $query = $this->buildQuery($filters);

        $records = $query->paginate(15)->withQueryString();

        return view('laporan.index', [
            'records' => $records,
            'filters' => $filters,
            'jenisSuratList' => config('arsip.jenis_surat'),
        ]);
    }

    public function export(Request $request): BinaryFileResponse
    {
        $filters = $this->validatedFilters($request);
        $query = $this->buildQuery($filters);

        $timestamp = now()->format('Ymd_His');

        if ($filters['jenis_laporan'] === 'keluar') {
            return Excel::download(
                new SuratKeluarExport($query),
                "laporan_surat_keluar_{$timestamp}.xlsx"
            );
        }

        return Excel::download(
            new SuratMasukExport($query),
            "laporan_surat_masuk_{$timestamp}.xlsx"
        );
    }

    /**
     * @return array{jenis_laporan: string, tanggal_awal: ?string, tanggal_akhir: ?string, jenis_surat: ?string}
     */
    private function validatedFilters(Request $request): array
    {
        $validated = $request->validate([
            'jenis_laporan' => ['nullable', Rule::in(['masuk', 'keluar'])],
            'tanggal_awal' => ['nullable', 'date'],
            'tanggal_akhir' => ['nullable', 'date', 'after_or_equal:tanggal_awal'],
            'jenis_surat' => ['nullable', 'string', Rule::in(config('arsip.jenis_surat'))],
        ], [
            'tanggal_akhir.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal awal.',
            'jenis_surat.in' => 'Jenis surat yang dipilih tidak valid.',
        ]);

        return [
            'jenis_laporan' => $validated['jenis_laporan'] ?? 'masuk',
            'tanggal_awal' => $validated['tanggal_awal'] ?? null,
            'tanggal_akhir' => $validated['tanggal_akhir'] ?? null,
            'jenis_surat' => $validated['jenis_surat'] ?? null,
        ];
    }

    /**
     * @param  array{jenis_laporan: string, tanggal_awal: ?string, tanggal_akhir: ?string, jenis_surat: ?string}  $filters
     */
    private function buildQuery(array $filters): Builder
    {
        $isKeluar = $filters['jenis_laporan'] === 'keluar';
        $dateColumn = $isKeluar ? 'tanggal_surat' : 'tanggal_diterima';

        $query = $isKeluar ? SuratKeluar::query() : SuratMasuk::query();

        if (! empty($filters['tanggal_awal'])) {
            $query->whereDate($dateColumn, '>=', $filters['tanggal_awal']);
        }

        if (! empty($filters['tanggal_akhir'])) {
            $query->whereDate($dateColumn, '<=', $filters['tanggal_akhir']);
        }

        if (! empty($filters['jenis_surat'])) {
            $query->where('jenis_surat', $filters['jenis_surat']);
        }

        return $query->orderBy($dateColumn)->orderBy('id');
    }
}
