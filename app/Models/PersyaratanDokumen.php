<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Persyaratan dokumen dinamis dalam satu permintaan pengumpulan.
 */
class PersyaratanDokumen extends Model
{
    use HasFactory;

    protected $table = 'persyaratan_dokumen';

    protected $fillable = [
        'pengumpulan_dokumen_id',
        'nama_dokumen',
        'deskripsi',
        'wajib',
        'format_file',
        'maksimal_ukuran',
    ];

    protected function casts(): array
    {
        return [
            'wajib' => 'boolean',
            'maksimal_ukuran' => 'integer',
        ];
    }

    public function pengumpulan(): BelongsTo
    {
        return $this->belongsTo(PengumpulanDokumen::class, 'pengumpulan_dokumen_id');
    }

    /**
     * @return list<string>
     */
    public function getAllowedExtensionsAttribute(): array
    {
        $extensions = array_filter(array_map(
            fn ($item) => strtolower(trim($item)),
            explode(',', (string) $this->format_file)
        ));

        return array_values(array_intersect($extensions, config('arsip.allowed_mimes', ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'])));
    }

    public function getAcceptAttributeAttribute(): string
    {
        return implode(',', array_map(fn ($ext) => ".{$ext}", $this->allowed_extensions));
    }

    public function getMaxSizeLabelAttribute(): string
    {
        $kb = (int) $this->maksimal_ukuran;
        if ($kb >= 1024) {
            return round($kb / 1024, 1) . ' MB';
        }

        return "{$kb} KB";
    }
}
