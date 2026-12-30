<?php

namespace App\Models;

use App\Models\Concerns\HasArsipFile;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model arsip surat masuk sekolah.
 */
class SuratMasuk extends Model
{
    use HasArsipFile, HasFactory;

    protected $table = 'surat_masuk';

    protected $fillable = [
        'user_id',
        'nomor_surat',
        'perihal',
        'pengirim',
        'tanggal_surat',
        'tanggal_diterima',
        'jenis_surat',
        'sifat_surat',
        'status',
        'keterangan',
        'file_surat',
        'original_filename',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_surat' => 'date',
            'tanggal_diterima' => 'date',
        ];
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'Selesai' => 'bg-success',
            'Diproses' => 'bg-info text-dark',
            default => 'bg-primary',
        };
    }
}
