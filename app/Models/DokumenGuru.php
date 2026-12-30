<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Dokumen yang diunggah oleh guru untuk memenuhi persyaratan pengumpulan.
 */
class DokumenGuru extends Model
{
    use HasFactory;

    protected $table = 'dokumen_guru';

    protected $fillable = [
        'pengumpulan_dokumen_id',
        'persyaratan_dokumen_id',
        'guru_id',
        'file_path',
        'nama_file_asli',
        'status',
        'catatan_admin',
        'diperiksa_oleh',
        'diperiksa_pada',
    ];

    protected function casts(): array
    {
        return [
            'diperiksa_pada' => 'datetime',
        ];
    }

    public function pengumpulan(): BelongsTo
    {
        return $this->belongsTo(PengumpulanDokumen::class, 'pengumpulan_dokumen_id');
    }

    public function persyaratan(): BelongsTo
    {
        return $this->belongsTo(PersyaratanDokumen::class, 'persyaratan_dokumen_id');
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function pemeriksa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diperiksa_oleh');
    }

    public function getFileExtensionAttribute(): string
    {
        return strtolower(pathinfo((string) $this->file_path, PATHINFO_EXTENSION));
    }

    public function getIsPreviewableAttribute(): bool
    {
        return in_array($this->file_extension, ['pdf', 'jpg', 'jpeg', 'png'], true);
    }

    public function getDownloadFilenameAttribute(): string
    {
        return $this->nama_file_asli ?: basename((string) $this->file_path);
    }

    public static function statusLabel(?string $status): string
    {
        return match ($status) {
            'menunggu' => 'Menunggu pemeriksaan',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Perlu diperbaiki',
            default => 'Belum dikumpulkan',
        };
    }

    public static function statusBadgeClass(?string $status): string
    {
        return match ($status) {
            'menunggu' => 'bg-warning text-dark',
            'disetujui' => 'bg-success',
            'ditolak' => 'bg-danger',
            default => 'bg-secondary',
        };
    }
}
