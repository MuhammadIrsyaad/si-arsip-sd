<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Menangani penyimpanan, pratinjau, pengunduhan, dan penghapusan berkas arsip surat secara privat.
 */
class ArsipFileService
{
    private function disk(): string
    {
        return (string) config('arsip.storage_disk', 'local');
    }

    /**
     * @return array{path: string, original_name: string}
     */
    public function store(UploadedFile $file, string $folder): array
    {
        $path = $file->store($folder, $this->disk());

        return [
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
        ];
    }

    /**
     * @return array{path: string, original_name: string}
     */
    public function replace(UploadedFile $file, string $folder, ?string $oldPath): array
    {
        $stored = $this->store($file, $folder);

        if ($oldPath && $oldPath !== $stored['path']) {
            $this->delete($oldPath);
        }

        return $stored;
    }

    public function delete(?string $path): void
    {
        if (! $path) {
            return;
        }

        $disk = Storage::disk($this->disk());
        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }

    public function preview(Model $surat): StreamedResponse|RedirectResponse
    {
        $disk = Storage::disk($this->disk());
        $path = (string) ($surat->getAttribute('file_surat') ?? $surat->getAttribute('file_path'));

        if (! $path || ! $disk->exists($path)) {
            abort(404, 'Dokumen surat tidak ditemukan.');
        }

        if (! $surat->is_previewable) {
            return $this->download($surat);
        }

        $filename = addslashes((string) $surat->download_filename);
        $mimeType = $disk->mimeType($path) ?: 'application/octet-stream';

        return $disk->response($path, $surat->download_filename, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }

    public function download(Model $surat): StreamedResponse
    {
        $disk = Storage::disk($this->disk());
        $path = (string) ($surat->getAttribute('file_surat') ?? $surat->getAttribute('file_path'));

        if (! $path || ! $disk->exists($path)) {
            abort(404, 'Dokumen surat tidak ditemukan.');
        }

        return $disk->download($path, $surat->download_filename);
    }
}
