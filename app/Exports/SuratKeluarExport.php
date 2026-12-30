<?php

namespace App\Exports;

use App\Exports\Concerns\FormatsArsipSheet;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;

/**
 * Export laporan arsip surat keluar ke file Excel (.xlsx).
 */
class SuratKeluarExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping, WithStyles, WithTitle
{
    use FormatsArsipSheet;

    public function __construct(private readonly Builder $query)
    {
    }

    public function query(): Builder
    {
        return $this->query;
    }

    public function title(): string
    {
        return 'Laporan Surat Keluar';
    }

    /**
     * @return list<string>
     */
    public function headings(): array
    {
        return [
            'No',
            'Nomor Surat',
            'Perihal',
            'Tujuan',
            'Tanggal Surat',
            'Jenis Surat',
            'Sifat Surat',
            'Keterangan',
            'Nama File',
        ];
    }

    /**
     * @param  \App\Models\SuratKeluar  $row
     * @return list<string|int|null>
     */
    public function map($row): array
    {
        return [
            ++$this->rowNumber,
            $row->nomor_surat,
            $row->perihal,
            $row->tujuan,
            $row->tanggal_surat?->format('d/m/Y'),
            $row->jenis_surat,
            $row->sifat_surat,
            $row->keterangan ?: '-',
            $row->download_filename,
        ];
    }
}
