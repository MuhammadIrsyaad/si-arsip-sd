@extends('layouts.app')

@section('title', 'Dashboard - Sistem Informasi Arsip Surat Sekolah')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan data arsip surat masuk dan surat keluar sekolah')

@section('content')
    {{-- Kartu Statistik --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small fw-semibold mb-1">Total Surat Masuk</div>
                        <div class="h3 fw-bold mb-1 text-primary">{{ $totalSuratMasuk }}</div>
                        <div class="small text-muted">Seluruh arsip masuk</div>
                    </div>
                    <div class="stat-icon bg-primary-subtle text-primary">
                        <i class="bi bi-envelope-arrow-down-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small fw-semibold mb-1">Total Surat Keluar</div>
                        <div class="h3 fw-bold mb-1 text-primary">{{ $totalSuratKeluar }}</div>
                        <div class="small text-muted">Seluruh arsip keluar</div>
                    </div>
                    <div class="stat-icon bg-info-subtle text-info-emphasis">
                        <i class="bi bi-envelope-arrow-up-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small fw-semibold mb-1">Surat Masuk Bulan Ini</div>
                        <div class="h3 fw-bold mb-1 text-dark">{{ $suratMasukBulanIni }}</div>
                        <div class="small text-muted">{{ now()->translatedFormat('F Y') }}</div>
                    </div>
                    <div class="stat-icon bg-secondary-subtle text-secondary">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small fw-semibold mb-1">Surat Keluar Bulan Ini</div>
                        <div class="h3 fw-bold mb-1 text-dark">{{ $suratKeluarBulanIni }}</div>
                        <div class="small text-muted">{{ now()->translatedFormat('F Y') }}</div>
                    </div>
                    <div class="stat-icon bg-secondary-subtle text-secondary">
                        <i class="bi bi-calendar2-event"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Navigasi Cepat --}}
    <div class="card-panel p-3 mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="fw-semibold text-dark">
                <i class="bi bi-lightning-charge-fill text-primary me-1"></i>Akses Cepat
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('surat-masuk.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-1"></i>Tambah Surat Masuk
                </a>
                <a href="{{ route('surat-keluar.create') }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-plus-circle me-1"></i>Tambah Surat Keluar
                </a>
                <a href="{{ route('surat-masuk.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-folder2-open me-1"></i>Daftar Surat Masuk
                </a>
                <a href="{{ route('surat-keluar.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-folder2 me-1"></i>Daftar Surat Keluar
                </a>
                <a href="{{ route('laporan.index') }}" class="btn btn-outline-success btn-sm">
                    <i class="bi bi-file-earmark-excel me-1"></i>Laporan &amp; Export Excel
                </a>
                <a href="{{ route('admin.monitoring.index') }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-clipboard2-data me-1"></i>Monitoring Guru ({{ $dokumenMenungguCount ?? 0 }} menunggu)
                </a>
                <a href="{{ route('admin.pengumpulan.create') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-folder-plus me-1"></i>Buat Pengumpulan ({{ $pengumpulanAktifCount ?? 0 }} aktif / {{ $totalGuruAktif ?? 0 }} guru)
                </a>
            </div>
        </div>
    </div>

    {{-- Daftar Surat Terbaru --}}
    <div class="row g-4">
        <div class="col-12 col-xl-6">
            <div class="card-panel overflow-hidden h-100">
                <div class="px-3 py-3 border-bottom d-flex justify-content-between align-items-center bg-white">
                    <h2 class="h6 fw-bold mb-0">
                        <i class="bi bi-envelope-arrow-down text-primary me-2"></i>Surat Masuk Terbaru
                    </h2>
                    <a href="{{ route('surat-masuk.index') }}" class="btn btn-sm btn-link text-decoration-none p-0">Lihat semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Nomor &amp; Perihal</th>
                                <th>Pengirim</th>
                                <th>Diterima</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($suratMasukTerbaru as $item)
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $item->nomor_surat }}</div>
                                        <div class="small text-muted text-truncate" style="max-width: 220px;">{{ $item->perihal }}</div>
                                    </td>
                                    <td class="small">{{ $item->pengirim }}</td>
                                    <td class="small text-nowrap">{{ $item->tanggal_diterima->format('d/m/Y') }}</td>
                                    <td class="text-end text-nowrap">
                                        <a href="{{ route('surat-masuk.show', $item) }}" class="btn btn-sm btn-outline-primary" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('surat-masuk.download', $item) }}" class="btn btn-sm btn-outline-secondary" title="Unduh">
                                            <i class="bi bi-download"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Belum ada data surat masuk.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-6">
            <div class="card-panel overflow-hidden h-100">
                <div class="px-3 py-3 border-bottom d-flex justify-content-between align-items-center bg-white">
                    <h2 class="h6 fw-bold mb-0">
                        <i class="bi bi-envelope-arrow-up text-primary me-2"></i>Surat Keluar Terbaru
                    </h2>
                    <a href="{{ route('surat-keluar.index') }}" class="btn btn-sm btn-link text-decoration-none p-0">Lihat semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Nomor &amp; Perihal</th>
                                <th>Tujuan</th>
                                <th>Tanggal</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($suratKeluarTerbaru as $item)
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $item->nomor_surat }}</div>
                                        <div class="small text-muted text-truncate" style="max-width: 220px;">{{ $item->perihal }}</div>
                                    </td>
                                    <td class="small">{{ $item->tujuan }}</td>
                                    <td class="small text-nowrap">{{ $item->tanggal_surat->format('d/m/Y') }}</td>
                                    <td class="text-end text-nowrap">
                                        <a href="{{ route('surat-keluar.show', $item) }}" class="btn btn-sm btn-outline-primary" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('surat-keluar.download', $item) }}" class="btn btn-sm btn-outline-secondary" title="Unduh">
                                            <i class="bi bi-download"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Belum ada data surat keluar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
