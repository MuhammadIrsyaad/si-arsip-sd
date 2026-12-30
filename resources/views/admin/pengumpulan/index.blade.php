@extends('layouts.app')

@section('title', 'Pengumpulan Dokumen - SDN Kencana Indah 02')
@section('page-title', 'Pengumpulan Dokumen Guru')
@section('page-subtitle', 'Buat dan kelola permintaan pengumpulan dokumen beserta persyaratannya')

@section('content')
    <div class="card-panel p-3 mb-4">
        <form method="GET" action="{{ route('admin.pengumpulan.index') }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-6">
                <label for="q" class="form-label small fw-semibold mb-1">Cari Pengumpulan</label>
                <input type="text" name="q" id="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Nama pengumpulan dokumen...">
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <label for="status" class="form-label small fw-semibold mb-1">Status</label>
                <select name="status" id="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="bi bi-search me-1"></i>Cari
                </button>
                @if (request()->hasAny(['q', 'status']))
                    <a href="{{ route('admin.pengumpulan.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="card-panel overflow-hidden">
        <div class="px-3 py-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2 bg-white">
            <div>
                <span class="fw-bold text-dark">Daftar Permintaan Pengumpulan</span>
                <span class="badge bg-primary-subtle text-primary ms-2">{{ $pengumpulanList->total() }} pengumpulan</span>
            </div>
            <a href="{{ route('admin.pengumpulan.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i>Buat Pengumpulan Baru
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pengumpulan</th>
                        <th>Periode</th>
                        <th>Persyaratan</th>
                        <th>Target Guru</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengumpulanList as $index => $item)
                        <tr>
                            <td class="text-muted small">{{ $pengumpulanList->firstItem() + $index }}</td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $item->nama_pengumpulan }}</div>
                                @if ($item->deskripsi)
                                    <div class="small text-muted text-truncate" style="max-width: 300px;">{{ $item->deskripsi }}</div>
                                @endif
                            </td>
                            <td class="small text-nowrap">
                                {{ $item->tanggal_mulai->format('d/m/Y') }} - {{ $item->tanggal_akhir->format('d/m/Y') }}
                            </td>
                            <td>
                                <span class="badge bg-info-subtle text-info-emphasis">{{ $item->persyaratan_count }} dokumen</span>
                            </td>
                            <td class="small">
                                {{ $item->target_mode === 'semua' ? 'Seluruh Guru Aktif' : 'Guru Tertentu' }}
                            </td>
                            <td>
                                <span class="badge {{ $item->status === 'aktif' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                                <span class="badge bg-light text-dark border">{{ $item->period_status_label }}</span>
                            </td>
                            <td class="text-end text-nowrap">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('admin.pengumpulan.show', $item) }}" class="btn btn-outline-primary" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.pengumpulan.edit', $item) }}" class="btn btn-outline-warning" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.pengumpulan.toggle-status', $item) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn {{ $item->status === 'aktif' ? 'btn-outline-secondary' : 'btn-outline-success' }}" title="{{ $item->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}">
                                            <i class="bi {{ $item->status === 'aktif' ? 'bi-pause-circle' : 'bi-play-circle' }}"></i>
                                        </button>
                                    </form>
                                    <button type="button"
                                        class="btn btn-outline-danger"
                                        title="Hapus"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteConfirmModal"
                                        data-delete-url="{{ route('admin.pengumpulan.destroy', $item) }}"
                                        data-delete-name="{{ $item->nama_pengumpulan }}">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-folder-x fs-2 d-block mb-2"></i>
                                Belum ada permintaan pengumpulan dokumen.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pengumpulanList->hasPages())
            <div class="px-3 py-3 border-top bg-white">
                {{ $pengumpulanList->links() }}
            </div>
        @endif
    </div>
@endsection
