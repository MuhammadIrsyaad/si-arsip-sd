<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Permintaan pengumpulan dokumen administrasi guru yang dibuat oleh admin.
 */
class PengumpulanDokumen extends Model
{
    use HasFactory;

    protected $table = 'pengumpulan_dokumen';

    protected $fillable = [
        'nama_pengumpulan',
        'deskripsi',
        'tanggal_mulai',
        'tanggal_akhir',
        'status',
        'target_mode',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_akhir' => 'date',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function persyaratan(): HasMany
    {
        return $this->hasMany(PersyaratanDokumen::class, 'pengumpulan_dokumen_id')->orderBy('id');
    }

    public function dokumenGuru(): HasMany
    {
        return $this->hasMany(DokumenGuru::class, 'pengumpulan_dokumen_id');
    }

    public function targetGuru(): BelongsToMany
    {
        return $this->belongsToMany(Guru::class, 'target_pengumpulan', 'pengumpulan_dokumen_id', 'guru_id')
            ->withTimestamps();
    }

    public function scopeTargetedForGuru(Builder $query, Guru $guru): Builder
    {
        return $query->where(function (Builder $q) use ($guru) {
            $q->where('target_mode', 'semua')
                ->orWhereHas('targetGuru', fn (Builder $tg) => $tg->where('guru.id', $guru->id));
        });
    }

    public function resolveTargetGurus(): Builder
    {
        if ($this->target_mode === 'tertentu') {
            return Guru::with('user')
                ->whereHas('targetPengumpulan', fn (Builder $q) => $q->where('pengumpulan_dokumen.id', $this->id));
        }

        return Guru::with('user')
            ->whereHas('user', fn (Builder $u) => $u->where('is_active', true));
    }

    public function isTargetedFor(Guru $guru): bool
    {
        if ($this->target_mode === 'semua') {
            return (bool) $guru->user?->is_active;
        }

        return $this->targetGuru()->where('guru.id', $guru->id)->exists();
    }

    public function getIsWithinPeriodAttribute(): bool
    {
        $today = now()->startOfDay();

        return $this->status === 'aktif'
            && $this->tanggal_mulai->startOfDay()->lte($today)
            && $this->tanggal_akhir->endOfDay()->gte($today);
    }

    public function getPeriodStatusLabelAttribute(): string
    {
        if ($this->status !== 'aktif') {
            return 'Nonaktif';
        }

        $today = now()->startOfDay();
        if ($this->tanggal_mulai->startOfDay()->gt($today)) {
            return 'Belum Dimulai';
        }

        if ($this->tanggal_akhir->endOfDay()->lt($today)) {
            return 'Berakhir';
        }

        return 'Berjalan';
    }
}
