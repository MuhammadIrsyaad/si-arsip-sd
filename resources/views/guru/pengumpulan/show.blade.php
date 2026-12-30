@extends('layouts.app')

@section('title', $pengumpulan->nama_pengumpulan . ' - Upload Dokumen')
@section('page-title', $pengumpulan->nama_pengumpulan)
@section('page-subtitle', 'Unggah dokumen sesuai persyaratan yang ditetapkan admin')

@section('content')
    <div class="card-panel p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div>
                <p class="small text-muted mb-2">{{ $pengumpulan->deskripsi ?: 'Lengkapi seluruh persyaratan dokumen di bawah ini.' }}</p>
                <div class="d-flex flex-wrap gap-3 small text-muted">
                    <span><i class="bi bi-calendar3 me-1"></i>Periode: {{ $pengumpulan->tanggal_mulai->format('d/m/Y') }} - {{ $pengumpulan->tanggal_akhir->format('d/m/Y') }}</span>
                    <span>
                        <span class="badge {{ $pengumpulan->is_within_period ? 'bg-success' : 'bg-secondary' }}">
                            {{ $pengumpulan->period_status_label }}
                        </span>
                    </span>
                </div>
            </div>
            <div class="text-end">
                <div class="small text-muted">Kelengkapan Anda</div>
                <div class="h4 fw-bold text-primary mb-0">{{ $summary['persentase'] }}% ({{ $summary['sudah_dikumpulkan'] }}/{{ $summary['total'] }})</div>
            </div>
        </div>
        <div class="progress mt-3" style="height: 8px;">
            <div class="progress-bar bg-primary" style="width: {{ $summary['persentase'] }}%"></div>
        </div>
    </div>

    @if (!$pengumpulan->is_within_period)
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle me-1"></i>
            Pengumpulan dokumen ini saat ini berstatus <strong>{{ $pengumpulan->period_status_label }}</strong>. Unggah atau penggantian dokumen tidak tersedia di luar periode aktif.
        </div>
    @endif

    <div class="d-flex flex-column gap-3">
        @foreach ($pengumpulan->persyaratan as $index => $req)
            @php
                /** @var \App\Models\DokumenGuru|null $doc */
                $doc = $uploads->get($req->id);
                $status = $doc?->status;
                $canUpload = $pengumpulan->is_within_period && $status !== 'disetujui';
            @endphp

            <div class="card-panel p-4">
                <div class="row g-3 align-items-center">
                    <div class="col-12 col-lg-6">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <span class="fw-bold text-dark">{{ $index + 1 }}. {{ $req->nama_dokumen }}</span>
                            <span class="badge {{ $req->wajib ? 'bg-danger-subtle text-danger' : 'bg-secondary-subtle text-secondary' }}">
                                {{ $req->wajib ? 'Wajib' : 'Opsional' }}
                            </span>
                            <span class="badge {{ \App\Models\DokumenGuru::statusBadgeClass($status) }}">
                                {{ \App\Models\DokumenGuru::statusLabel($status) }}
                            </span>
                        </div>

                        @if ($req->deskripsi)
                            <div class="small text-muted mb-2">{{ $req->deskripsi }}</div>
                        @endif

                        <div class="small text-muted">
                            Format: <span class="text-uppercase fw-semibold">{{ str_replace(',', ', ', $req->format_file) }}</span>
                            &bull; Maksimal: <span class="fw-semibold">{{ $req->max_size_label }}</span>
                        </div>

                        @if ($doc)
                            <div class="mt-2 p-2 bg-light border rounded small">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                    <div>
                                        <i class="bi bi-file-earmark-check text-primary me-1"></i>
                                        <strong>{{ $doc->nama_file_asli }}</strong>
                                        <div class="text-muted" style="font-size: 0.75rem;">
                                            Diunggah: {{ $doc->updated_at->format('d/m/Y H:i') }}
                                        </div>
                                    </div>
                                    <div class="d-flex gap-1">
                                        @if ($doc->is_previewable)
                                            <a href="{{ route('guru.dokumen.preview', $doc) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                                <i class="bi bi-eye"></i> Lihat
                                            </a>
                                        @endif
                                        <a href="{{ route('guru.dokumen.download', $doc) }}" class="btn btn-outline-success btn-sm">
                                            <i class="bi bi-download"></i> Unduh
                                        </a>
                                    </div>
                                </div>

                                @if ($doc->status === 'ditolak' && $doc->catatan_admin)
                                    <div class="alert alert-danger py-2 px-3 mt-2 mb-0 small">
                                        <strong>Alasan Penolakan / Perbaikan:</strong> {{ $doc->catatan_admin }}
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="col-12 col-lg-6">
                        @if ($canUpload)
                            <form method="POST"
                                  action="{{ route('guru.pengumpulan.upload', [$pengumpulan, $req]) }}"
                                  enctype="multipart/form-data"
                                  class="border rounded-3 p-3 bg-light">
                                @csrf
                                <label for="file_{{ $req->id }}" class="form-label small fw-semibold mb-1">
                                    {{ $doc ? 'Ganti / Unggah Ulang Dokumen' : 'Unggah Dokumen' }}
                                </label>
                                <div class="input-group input-group-sm">
                                    <input type="file"
                                           name="file"
                                           id="file_{{ $req->id }}"
                                           accept="{{ $req->accept_attribute }}"
                                           class="form-control"
                                           required>
                                    <button type="submit" class="btn {{ $doc ? 'btn-warning' : 'btn-primary' }}">
                                        <i class="bi bi-upload me-1"></i>{{ $doc ? 'Ganti' : 'Upload' }}
                                    </button>
                                </div>
                            </form>
                        @elseif ($status === 'disetujui')
                            <div class="p-3 bg-success-subtle text-success border border-success-subtle rounded-3 small">
                                <i class="bi bi-check-circle-fill me-1"></i>
                                Dokumen telah disetujui oleh admin dan terkunci dari perubahan.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4">
        <a href="{{ route('guru.pengumpulan.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Pengumpulan
        </a>
    </div>
@endsection
