@extends('layouts.app')

@section('title', 'Laporan Arsip Surat - Sistem Informasi Arsip Surat Sekolah')
@section('page-title', 'Laporan Arsip Surat')
@section('page-subtitle', 'Rekapitulasi surat masuk &amp; surat keluar serta export Excel (.xlsx)')

@section('content')
    @php
        $isKeluar = $filters['jenis_laporan'] === 'keluar';
    @endphp

    {{-- Tab Jenis Laporan --}}
    <ul class="nav nav-pills mb-3 gap-2">
        <li class="nav-item">
            <a class="nav-link {{ !$isKeluar ? 'active' : 'bg-white border text-dark' }}"
               href="{{ route('laporan.index', array_merge($filters, ['jenis_laporan' => 'masuk'])) }}">
                <i class="bi bi-envelope-arrow-down me-1"></i>Laporan Surat Masuk
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $isKeluar ? 'active' : 'bg-white border text-dark' }}"
               href="{{ route('laporan.index', array_merge($filters, ['jenis_laporan' => 'keluar'])) }}">
                <i class="bi bi-envelope-arrow-up me-1"></i>Laporan Surat Keluar
            </a>
        </li>
    </ul>

    {{-- Filter Laporan --}}
    <div class="card-panel p-3 mb-4">
        <form method="GET" action="{{ route('laporan.index') }}" class="row g-2 align-items-end">
            <input type="hidden" name="jenis_laporan" value="{{ $filters['jenis_laporan'] }}">

            <div class="col-12 col-sm-6 col-md-3">
                <label for="tanggal_awal" class="form-label small fw-semibold mb-1">
                    Tanggal Awal ({{ $isKeluar ? 'Tgl. Surat' : 'Tgl. Diterima' }})
                </label>
                <input type="date" name="tanggal_awal" id="tanggal_awal" value="{{ $filters['tanggal_awal'] }}" class="form-control form-control-sm">
            </div>

            <div class="col-12 col-sm-6 col-md-3">
                <label for="tanggal_akhir" class="form-label small fw-semibold mb-1">
                    Tanggal Akhir ({{ $isKeluar ? 'Tgl. Surat' : 'Tgl. Diterima' }})
                </label>
                <input type="date" name="tanggal_akhir" id="tanggal_akhir" value="{{ $filters['tanggal_akhir'] }}" class="form-control form-control-sm">
            </div>

            <div class="col-12 col-md-3">
                <label for="jenis_surat" class="form-label small fw-semibold mb-1">Jenis Surat</label>
                <select name="jenis_surat" id="jenis_surat" class="form-select form-select-sm">
                    <option value="">Semua Jenis</option>
                    @foreach ($jenisSuratList as $jenis)
                        <option value="{{ $jenis }}" {{ $filters['jenis_surat'] === $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-3 d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="bi bi-funnel me-1"></i>Tampilkan
                </button>
                <a href="{{ route('laporan.index', ['jenis_laporan' => $filters['jenis_laporan']]) }}" class="btn btn-outline-secondary btn-sm">
                    Reset
                </a>
                <a href="{{ route('laporan.export', $filters) }}" class="btn btn-success btn-sm ms-auto">
                    <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
                </a>
            </div>
        </form>
    </div>

    {{-- Tabel Rekapitulasi --}}
    <div class="card-panel overflow-hidden">
        <div class="px-3 py-3 border-bottom d-flex justify-content-between align-items-center bg-white">
            <div>
                <span class="fw-bold text-dark">
                    {{ $isKeluar ? 'Rekapitulasi Surat Keluar' : 'Rekapitulasi Surat Masuk' }}
                </span>
                <span class="badge bg-primary-subtle text-primary ms-2">{{ $records->total() }} data</span>
            </div>
            <div class="small text-muted">
                @if ($filters['tanggal_awal'] || $filters['tanggal_akhir'])
                    Periode:
                    {{ $filters['tanggal_awal'] ? \Carbon\Carbon::parse($filters['tanggal_awal'])->format('d/m/Y') : '...' }}
                    s/d
                    {{ $filters['tanggal_akhir'] ? \Carbon\Carbon::parse($filters['tanggal_akhir'])->format('d/m/Y') : '...' }}
                @else
                    Semua periode
                @endif
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor Surat</th>
                        <th>Perihal</th>
                        <th>{{ $isKeluar ? 'Tujuan' : 'Pengirim' }}</th>
                        <th>Tgl. Surat</th>
                        @if (!$isKeluar)
                            <th>Tgl. Diterima</th>
                        @endif
                        <th>Jenis Surat</th>
                        <th>Sifat</th>
                        @if (!$isKeluar)
                            <th>Status</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($records as $index => $item)
                        <tr>
                            <td class="text-muted small">{{ $records->firstItem() + $index }}</td>
                            <td class="fw-semibold text-dark text-nowrap">{{ $item->nomor_surat }}</td>
                            <td>{{ $item->perihal }}</td>
                            <td>{{ $isKeluar ? $item->tujuan : $item->pengirim }}</td>
                            <td class="small text-nowrap">{{ $item->tanggal_surat->format('d/m/Y') }}</td>
                            @if (!$isKeluar)
                                <td class="small text-nowrap">{{ $item->tanggal_diterima->format('d/m/Y') }}</td>
                            @endif
                            <td class="small">{{ $item->jenis_surat }}</td>
                            <td>
                                <span class="badge {{ $item->sifat_badge_class }}">{{ $item->sifat_surat }}</span>
                            </td>
                            @if (!$isKeluar)
                                <td>
                                    <span class="badge {{ $item->status_badge_class }}">{{ $item->status }}</span>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isKeluar ? 7 : 9 }}" class="text-center py-5 text-muted">
                                <i class="bi bi-file-earmark-text fs-2 d-block mb-2"></i>
                                Tidak ada data arsip pada filter yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($records->hasPages())
            <div class="px-3 py-3 border-top bg-white">
                {{ $records->links() }}
            </div>
        @endif
    </div>
@endsection
