@extends('layouts.app')

@section('title', 'Surat Keluar - Sistem Informasi Arsip Surat Sekolah')
@section('page-title', 'Surat Keluar')
@section('page-subtitle', 'Kelola arsip surat yang diterbitkan oleh sekolah')

@section('content')
    <div class="card-panel p-3 mb-4">
        <form method="GET" action="{{ route('surat-keluar.index') }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <label for="q" class="form-label small fw-semibold mb-1">Cari Surat</label>
                <input type="text" name="q" id="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Nomor surat, perihal, atau tujuan...">
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <label for="jenis_surat" class="form-label small fw-semibold mb-1">Jenis Surat</label>
                <select name="jenis_surat" id="jenis_surat" class="form-select form-select-sm">
                    <option value="">Semua Jenis</option>
                    @foreach ($jenisSuratList as $jenis)
                        <option value="{{ $jenis }}" {{ request('jenis_surat') === $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-sm-3 col-md-2">
                <label for="tanggal_dari" class="form-label small fw-semibold mb-1">Tanggal Dari</label>
                <input type="date" name="tanggal_dari" id="tanggal_dari" value="{{ request('tanggal_dari') }}" class="form-control form-control-sm">
            </div>
            <div class="col-6 col-sm-3 col-md-2">
                <label for="tanggal_sampai" class="form-label small fw-semibold mb-1">Sampai</label>
                <input type="date" name="tanggal_sampai" id="tanggal_sampai" value="{{ request('tanggal_sampai') }}" class="form-control form-control-sm">
            </div>
            <div class="col-12 col-md-1 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm w-100" title="Terapkan Filter">
                    <i class="bi bi-search"></i>
                </button>
                @if (request()->hasAny(['q', 'jenis_surat', 'tanggal_dari', 'tanggal_sampai']))
                    <a href="{{ route('surat-keluar.index') }}" class="btn btn-outline-secondary btn-sm" title="Reset Filter">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="card-panel overflow-hidden">
        <div class="px-3 py-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2 bg-white">
            <div>
                <span class="fw-bold text-dark">Daftar Surat Keluar</span>
                <span class="badge bg-primary-subtle text-primary ms-2">{{ $suratKeluar->total() }} data</span>
            </div>
            <a href="{{ route('surat-keluar.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i>Tambah Surat Keluar
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor Surat</th>
                        <th>Perihal</th>
                        <th>Tujuan</th>
                        <th>Tgl. Surat</th>
                        <th>Jenis / Sifat</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($suratKeluar as $index => $item)
                        <tr>
                            <td class="text-muted small">{{ $suratKeluar->firstItem() + $index }}</td>
                            <td class="fw-semibold text-dark text-nowrap">{{ $item->nomor_surat }}</td>
                            <td>
                                <div class="text-dark">{{ $item->perihal }}</div>
                                @if ($item->original_filename)
                                    <div class="small text-muted">
                                        <i class="bi bi-paperclip me-1"></i>{{ $item->original_filename }}
                                    </div>
                                @endif
                            </td>
                            <td>{{ $item->tujuan }}</td>
                            <td class="small text-nowrap">{{ $item->tanggal_surat->format('d/m/Y') }}</td>
                            <td>
                                <div class="small fw-medium">{{ $item->jenis_surat }}</div>
                                <span class="badge {{ $item->sifat_badge_class }}">{{ $item->sifat_surat }}</span>
                            </td>
                            <td class="text-end text-nowrap">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('surat-keluar.show', $item) }}" class="btn btn-outline-primary" title="Lihat Detail &amp; Dokumen">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('surat-keluar.download', $item) }}" class="btn btn-outline-success" title="Unduh Dokumen">
                                        <i class="bi bi-download"></i>
                                    </a>
                                    <a href="{{ route('surat-keluar.edit', $item) }}" class="btn btn-outline-warning" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <button type="button"
                                        class="btn btn-outline-danger"
                                        title="Hapus"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteConfirmModal"
                                        data-delete-url="{{ route('surat-keluar.destroy', $item) }}"
                                        data-delete-name="{{ $item->nomor_surat }} - {{ $item->perihal }}">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-send fs-2 d-block mb-2"></i>
                                Tidak ada data surat keluar yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($suratKeluar->hasPages())
            <div class="px-3 py-3 border-top bg-white">
                {{ $suratKeluar->links() }}
            </div>
        @endif
    </div>
@endsection
