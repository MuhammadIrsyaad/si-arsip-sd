@extends('layouts.app')

@section('title', 'Riwayat Pengumpulan - Portal Guru')
@section('page-title', 'Riwayat Pengumpulan Dokumen')
@section('page-subtitle', 'Seluruh dokumen yang pernah Anda unggah ke sistem')

@section('content')
    <div class="card-panel p-3 mb-4">
        <form method="GET" action="{{ route('guru.riwayat') }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-6">
                <label for="q" class="form-label small fw-semibold mb-1">Cari Dokumen</label>
                <input type="text" name="q" id="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Nama dokumen, nama pengumpulan, atau file...">
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <label for="status" class="form-label small fw-semibold mb-1">Status Pemeriksaan</label>
                <select name="status" id="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu pemeriksaan</option>
                    <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Perlu diperbaiki</option>
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="bi bi-search me-1"></i>Filter
                </button>
                @if (request()->hasAny(['q', 'status']))
                    <a href="{{ route('guru.riwayat') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="card-panel overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Pengumpulan</th>
                        <th>Persyaratan</th>
                        <th>File Diunggah</th>
                        <th>Status</th>
                        <th>Catatan Admin</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayatList as $index => $doc)
                        <tr>
                            <td class="small text-muted">{{ $riwayatList->firstItem() + $index }}</td>
                            <td class="small">
                                <a href="{{ route('guru.pengumpulan.show', $doc->pengumpulan_dokumen_id) }}" class="fw-semibold text-decoration-none">
                                    {{ $doc->pengumpulan->nama_pengumpulan ?? '-' }}
                                </a>
                            </td>
                            <td class="fw-medium">{{ $doc->persyaratan->nama_dokumen ?? '-' }}</td>
                            <td class="small">
                                <div>{{ $doc->nama_file_asli }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">{{ $doc->updated_at->format('d/m/Y H:i') }}</div>
                            </td>
                            <td>
                                <span class="badge {{ \App\Models\DokumenGuru::statusBadgeClass($doc->status) }}">
                                    {{ \App\Models\DokumenGuru::statusLabel($doc->status) }}
                                </span>
                            </td>
                            <td class="small text-muted">{{ $doc->catatan_admin ?: '-' }}</td>
                            <td class="text-end text-nowrap">
                                @if ($doc->is_previewable)
                                    <a href="{{ route('guru.dokumen.preview', $doc) }}" target="_blank" class="btn btn-sm btn-outline-primary" title="Lihat">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                @endif
                                <a href="{{ route('guru.dokumen.download', $doc) }}" class="btn btn-sm btn-outline-success" title="Unduh">
                                    <i class="bi bi-download"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                Belum ada riwayat dokumen yang diunggah.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($riwayatList->hasPages())
            <div class="px-3 py-3 border-top bg-white">
                {{ $riwayatList->links() }}
            </div>
        @endif
    </div>
@endsection
