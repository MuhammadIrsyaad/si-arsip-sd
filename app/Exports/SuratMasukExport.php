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
 * Export laporan arsip surat masuk ke file Excel (.xlsx).
 */
class SuratMasukExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping, WithStyles, WithTitle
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
        return 'Laporan Surat Masuk';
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
            'Pengirim',
            'Tanggal Surat',
            'Tanggal Diterima',
            'Jenis Surat',
            'Sifat Surat',
            'Status',
            'Keterangan',
            'Nama File',
        ];
    }

    /**
     * @param  \App\Models\SuratMasuk  $row
     * @return list<string|int|null>
     */
    public function map($row): array
    {
        return [
            ++$this->rowNumber,
            $row->nomor_surat,
            $row->perihal,
            $row->pengirim,
            $row->tanggal_surat?->format('d/m/Y'),
            $row->tanggal_diterima?->format('d/m/Y'),
            $row->jenis_surat,
            $row->sifat_surat,
            $row->status,
            $row->keterangan ?: '-',
            $row->download_filename,
        ];
    }
}
