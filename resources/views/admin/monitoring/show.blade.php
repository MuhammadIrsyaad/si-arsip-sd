@extends('layouts.app')

@section('title', 'Detail Pengumpulan Guru - SDN Kencana Indah 02')
@section('page-title', 'Detail Pengumpulan Dokumen Guru')
@section('page-subtitle', $pengumpulan->nama_pengumpulan)

@section('content')
    <div class="card-panel p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle bg-primary text-white fw-bold d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    {{ $guru->inisial }}
                </div>
                <div>
                    <h2 class="h5 fw-bold mb-0">{{ $guru->nama }}</h2>
                    <div class="small text-muted">
                        NIP: {{ $guru->nip ?: '-' }} &bull; {{ $guru->user->email ?? '-' }}
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="text-end">
                    <div class="small text-muted">Kelengkapan Dokumen</div>
                    <div class="h5 fw-bold text-primary mb-0">
                        {{ $summary['persentase'] }}% ({{ $summary['sudah_dikumpulkan'] }}/{{ $summary['total'] }})
                    </div>
                </div>
                <a href="{{ route('admin.monitoring.index', ['pengumpulan_id' => $pengumpulan->id]) }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="card-panel overflow-hidden">
        <div class="px-3 py-3 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span class="fw-bold text-dark">Daftar Persyaratan &amp; Pemeriksaan</span>
            <div class="d-flex flex-wrap gap-2 small">
                <span class="badge bg-success-subtle text-success">Disetujui: {{ $summary['disetujui'] }}</span>
                <span class="badge bg-warning-subtle text-warning-emphasis">Menunggu: {{ $summary['menunggu'] }}</span>
                <span class="badge bg-danger-subtle text-danger">Ditolak: {{ $summary['ditolak'] }}</span>
                <span class="badge bg-secondary-subtle text-secondary">Belum: {{ $summary['belum_dikumpulkan'] }}</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Dokumen</th>
                        <th>Berkas Diunggah</th>
                        <th>Status</th>
                        <th>Catatan Pemeriksaan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pengumpulan->persyaratan as $index => $req)
                        @php
                            /** @var \App\Models\DokumenGuru|null $doc */
                            $doc = $uploads->get($req->id);
                            $status = $doc?->status;
                        @endphp
                        <tr>
                            <td class="small text-muted">{{ $index + 1 }}</td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $req->nama_dokumen }}</div>
                                <div class="small text-muted">
                                    {{ $req->wajib ? 'Wajib' : 'Opsional' }} &bull;
                                    <span class="text-uppercase">{{ str_replace(',', ', ', $req->format_file) }}</span>
                                    ({{ $req->max_size_label }})
                                </div>
                            </td>
                            <td class="small">
                                @if ($doc)
                                    <div class="fw-medium text-dark">{{ $doc->nama_file_asli }}</div>
                                    <div class="text-muted" style="font-size: 0.75rem;">
                                        Diunggah {{ $doc->updated_at->format('d/m/Y H:i') }}
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ \App\Models\DokumenGuru::statusBadgeClass($status) }}">
                                    {{ \App\Models\DokumenGuru::statusLabel($status) }}
                                </span>
                            </td>
                            <td class="small">
                                @if ($doc && $doc->catatan_admin)
                                    <div class="text-danger">{{ $doc->catatan_admin }}</div>
                                @endif
                                @if ($doc && $doc->diperiksa_pada)
                                    <div class="text-muted" style="font-size: 0.75rem;">
                                        Oleh {{ $doc->pemeriksa->name ?? 'Admin' }} ({{ $doc->diperiksa_pada->format('d/m/Y H:i') }})
                                    </div>
                                @elseif (!$doc || !$doc->catatan_admin)
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                @if ($doc)
                                    <div class="d-inline-flex flex-wrap gap-1 justify-content-end">
                                        @if ($doc->is_previewable)
                                            <a href="{{ route('admin.monitoring.dokumen.preview', $doc) }}" target="_blank" class="btn btn-sm btn-outline-primary" title="Lihat Dokumen">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        @endif
                                        <a href="{{ route('admin.monitoring.dokumen.download', $doc) }}" class="btn btn-sm btn-outline-secondary" title="Unduh Dokumen">
                                            <i class="bi bi-download"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.monitoring.dokumen.verify', $doc) }}" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="disetujui">
                                            <button type="submit" class="btn btn-sm btn-success" title="Setujui Dokumen">
                                                <i class="bi bi-check-lg"></i> Setujui
                                            </button>
                                        </form>
                                        <button type="button"
                                            class="btn btn-sm btn-danger"
                                            title="Tolak / Minta Perbaikan"
                                            data-bs-toggle="modal"
                                            data-bs-target="#rejectDokumenModal"
                                            data-verify-url="{{ route('admin.monitoring.dokumen.verify', $doc) }}"
                                            data-dokumen-name="{{ $req->nama_dokumen }} ({{ $guru->nama }})">
                                            <i class="bi bi-x-lg"></i> Tolak
                                        </button>
                                    </div>
                                @else
                                    <span class="small text-muted">Menunggu unggahan guru</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Penolakan Dokumen --}}
    <div class="modal fade" id="rejectDokumenModal" tabindex="-1" aria-labelledby="rejectDokumenModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="rejectDokumenModalLabel">
                        <i class="bi bi-exclamation-octagon me-2"></i>Tolak / Minta Perbaikan Dokumen
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="rejectDokumenForm" method="POST" action="">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="ditolak">
                    <div class="modal-body">
                        <p class="small mb-2">
                            Dokumen: <strong id="rejectDokumenName">-</strong>
                        </p>
                        <label for="catatan_admin" class="form-label small fw-semibold">
                            Alasan Penolakan / Catatan Perbaikan <span class="text-danger">*</span>
                        </label>
                        <textarea name="catatan_admin" id="catatan_admin" rows="3" class="form-control" placeholder="Jelaskan alasan penolakan agar guru dapat memperbaiki..." required></textarea>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger btn-sm">Kirim Penolakan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('rejectDokumenModal');
        if (!modal) return;
        modal.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            if (!btn) return;
            document.getElementById('rejectDokumenForm').setAttribute('action', btn.getAttribute('data-verify-url'));
            document.getElementById('rejectDokumenName').textContent = btn.getAttribute('data-dokumen-name');
            document.getElementById('catatan_admin').value = '';
        });
    });
</script>
@endpush
