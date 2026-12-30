<?php

namespace App\Models;

use App\Models\Concerns\HasArsipFile;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model arsip surat keluar sekolah.
 */
class SuratKeluar extends Model
{
    use HasArsipFile, HasFactory;

    protected $table = 'surat_keluar';

    protected $fillable = [
        'user_id',
        'nomor_surat',
        'perihal',
        'tujuan',
        'tanggal_surat',
        'jenis_surat',
        'sifat_surat',
        'keterangan',
        'file_surat',
        'original_filename',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_surat' => 'date',
        ];
    }
}
