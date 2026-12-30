<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Profil guru yang terhubung dengan akun pengguna pada tabel users.
 */
class Guru extends Model
{
    use HasFactory;

    protected $table = 'guru';

    protected $fillable = [
        'user_id',
        'nama',
        'nip',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function targetPengumpulan(): BelongsToMany
    {
        return $this->belongsToMany(PengumpulanDokumen::class, 'target_pengumpulan', 'guru_id', 'pengumpulan_dokumen_id')
            ->withTimestamps();
    }

    public function dokumenGuru(): HasMany
    {
        return $this->hasMany(DokumenGuru::class, 'guru_id');
    }

    public function getInisialAttribute(): string
    {
        $parts = preg_split('/\s+/', trim((string) $this->nama)) ?: [];
        $initials = '';

        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= strtoupper(mb_substr($part, 0, 1));
        }

        return $initials ?: 'G';
    }
}
