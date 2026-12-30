<?php

namespace App\Models\Concerns;

use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Shared relationships and presentation helpers for archived letter models.
 */
trait HasArsipFile
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getFileExtensionAttribute(): string
    {
        return strtolower(pathinfo((string) $this->file_surat, PATHINFO_EXTENSION));
    }

    public function getIsPreviewableAttribute(): bool
    {
        return in_array($this->file_extension, ['pdf', 'jpg', 'jpeg', 'png'], true);
    }

    public function getDownloadFilenameAttribute(): string
    {
        if (! empty($this->original_filename)) {
            return $this->original_filename;
        }

        $safeNumber = preg_replace('/[^A-Za-z0-9._-]+/', '_', (string) $this->nomor_surat) ?: 'dokumen';
        $ext = $this->file_extension;

        return $ext ? "{$safeNumber}.{$ext}" : $safeNumber;
    }

    public function getSifatBadgeClassAttribute(): string
    {
        return match ($this->sifat_surat) {
            'Penting' => 'bg-warning text-dark',
            'Rahasia' => 'bg-danger',
            default => 'bg-secondary',
        };
    }
}
