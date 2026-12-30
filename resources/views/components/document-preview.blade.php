@props(['surat', 'previewRoute', 'downloadRoute'])

<div class="card-panel p-4 h-100">
    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
        <h2 class="h6 fw-bold mb-0">Pratinjau Dokumen</h2>
        @if ($surat->is_previewable)
            <a href="{{ route($previewRoute, $surat) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-box-arrow-up-right me-1"></i>Buka di Tab Baru
            </a>
        @endif
    </div>

    @if ($surat->file_extension === 'pdf')
        <div class="ratio ratio-4x3 border rounded overflow-hidden bg-light">
            <iframe src="{{ route($previewRoute, $surat) }}" title="Pratinjau PDF"></iframe>
        </div>
    @elseif (in_array($surat->file_extension, ['jpg', 'jpeg', 'png'], true))
        <div class="text-center border rounded p-2 bg-light">
            <img src="{{ route($previewRoute, $surat) }}" alt="Dokumen {{ $surat->nomor_surat }}" class="img-fluid rounded" style="max-height: 520px;">
        </div>
    @else
        <div class="text-center py-5 bg-light rounded border">
            <i class="bi bi-file-earmark-word fs-1 text-primary d-block mb-2"></i>
            <p class="mb-1 fw-semibold">Pratinjau langsung tidak tersedia untuk format .{{ strtoupper($surat->file_extension) }}</p>
            <p class="text-muted small mb-3">Silakan unduh dokumen untuk membukanya di Microsoft Word atau aplikasi terkait.</p>
            <a href="{{ route($downloadRoute, $surat) }}" class="btn btn-primary btn-sm">
                <i class="bi bi-download me-1"></i>Unduh {{ $surat->download_filename }}
            </a>
        </div>
    @endif
</div>
