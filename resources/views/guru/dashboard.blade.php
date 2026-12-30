@extends('layouts.app')

@section('title', 'Dashboard Guru - SDN Kencana Indah 02')
@section('page-title', 'Dashboard Guru')
@section('page-subtitle', 'Portal pengumpulan dokumen administrasi guru')

@section('content')
    {{-- Identitas & Progres Keseluruhan --}}
    <div class="card-panel p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle bg-primary text-white fw-bold d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    {{ $guru->inisial }}
                </div>
                <div>
                    <h2 class="h5 fw-bold mb-0">{{ $guru->nama }}</h2>
                    <div class="small text-muted">NIP: {{ $guru->nip ?: '-' }}</div>
                </div>
            </div>
            <div class="text-end">
                <div class="small text-muted fw-semibold">Kelengkapan Pengumpulan Aktif</div>
                <div class="h4 fw-bold text-primary mb-0">{{ $summary['persentase'] }}%</div>
            </div>
        </div>
        <div class="progress" style="height: 10px;" role="progressbar" aria-valuenow="{{ $summary['persentase'] }}" aria-valuemin="0" aria-valuemax="100">
            <div class="progress-bar bg-primary" style="width: {{ $summary['persentase'] }}%"></div>
        </div>
    </div>

    {{-- Kartu Statistik --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl">
            <div class="stat-card p-3 h-100">
                <div class="text-muted small fw-semibold mb-1">Total Persyaratan</div>
                <div class="h3 fw-bold text-primary mb-0">{{ $summary['total_dokumen'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl">
            <div class="stat-card p-3 h-100">
                <div class="text-muted small fw-semibold mb-1">Sudah Dikumpulkan</div>
                <div class="h3 fw-bold text-dark mb-0">{{ $summary['sudah_dikumpulkan'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl">
            <div class="stat-card p-3 h-100">
                <div class="text-muted small fw-semibold mb-1">Belum Dikumpulkan</div>
                <div class="h3 fw-bold text-secondary mb-0">{{ $summary['belum_dikumpulkan'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-6 col-xl">
            <div class="stat-card p-3 h-100">
                <div class="text-muted small fw-semibold mb-1">Disetujui</div>
                <div class="h3 fw-bold text-success mb-0">{{ $summary['disetujui'] }}</div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl">
            <div class="stat-card p-3 h-100">
                <div class="text-muted small fw-semibold mb-1">Perlu Diperbaiki</div>
                <div class="h3 fw-bold text-danger mb-0">{{ $summary['ditolak'] }}</div>
            </div>
        </div>
    </div>

    {{-- Daftar Pengumpulan Aktif --}}
    <div class="card-panel overflow-hidden">
        <div class="px-3 py-3 border-bottom d-flex justify-content-between align-items-center bg-white">
            <h2 class="h6 fw-bold mb-0">
                <i class="bi bi-folder-check text-primary me-2"></i>Pengumpulan Dokumen Aktif
            </h2>
            <a href="{{ route('guru.pengumpulan.index') }}" class="btn btn-sm btn-link text-decoration-none p-0">Lihat semua</a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama Pengumpulan</th>
                        <th>Batas Akhir</th>
                        <th>Progres</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($summary['pengumpulan_aktif'] as $entry)
                        @php
                            $item = $entry['pengumpulan'];
                            $stat = $entry['summary'];
                        @endphp
                        <tr>
                            <td>
                                <div class="fw-semibold text-dark">{{ $item->nama_pengumpulan }}</div>
                                @if ($item->deskripsi)
                                    <div class="small text-muted text-truncate" style="max-width: 340px;">{{ $item->deskripsi }}</div>
                                @endif
                            </td>
                            <td class="small text-nowrap">{{ $item->tanggal_akhir->format('d/m/Y') }}</td>
                            <td style="min-width: 180px;">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span>{{ $stat['sudah_dikumpulkan'] }}/{{ $stat['total'] }} dokumen</span>
                                    <span class="fw-semibold">{{ $stat['persentase'] }}%</span>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-primary" style="width: {{ $stat['persentase'] }}%"></div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info-subtle text-info-emphasis">{{ $item->period_status_label }}</span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('guru.pengumpulan.show', $item) }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-cloud-arrow-up me-1"></i>Kumpulkan
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                Saat ini belum ada permintaan pengumpulan dokumen yang aktif untuk Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
