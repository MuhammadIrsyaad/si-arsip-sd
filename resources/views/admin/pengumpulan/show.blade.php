@extends('layouts.app')

@section('title', 'Detail Pengumpulan Dokumen - SDN Kencana Indah 02')
@section('page-title', 'Detail Pengumpulan Dokumen')
@section('page-subtitle', $pengumpulan->nama_pengumpulan)

@section('content')
    <div class="row g-4">
        <div class="col-12 col-lg-5">
            <div class="card-panel p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <h2 class="h6 fw-bold mb-0">Informasi Pengumpulan</h2>
                    <span class="badge {{ $pengumpulan->status === 'aktif' ? 'bg-success' : 'bg-secondary' }}">
                        {{ ucfirst($pengumpulan->status) }}
                    </span>
                </div>

                <dl class="row small mb-0">
                    <dt class="col-5 text-muted mb-2">Nama Pengumpulan</dt>
                    <dd class="col-7 fw-semibold mb-2">{{ $pengumpulan->nama_pengumpulan }}</dd>

                    <dt class="col-5 text-muted mb-2">Periode</dt>
                    <dd class="col-7 mb-2">{{ $pengumpulan->tanggal_mulai->format('d/m/Y') }} - {{ $pengumpulan->tanggal_akhir->format('d/m/Y') }}</dd>

                    <dt class="col-5 text-muted mb-2">Status Periode</dt>
                    <dd class="col-7 mb-2">{{ $pengumpulan->period_status_label }}</dd>

                    <dt class="col-5 text-muted mb-2">Target Guru</dt>
                    <dd class="col-7 mb-2">
                        {{ $pengumpulan->target_mode === 'semua' ? 'Seluruh Guru Aktif' : 'Guru Tertentu' }}
                        ({{ $targetGurus->count() }} guru)
                    </dd>

                    <dt class="col-5 text-muted mb-2">Deskripsi</dt>
                    <dd class="col-7 mb-2">{{ $pengumpulan->deskripsi ?: '-' }}</dd>

                    <dt class="col-5 text-muted mb-0">Dibuat Oleh</dt>
                    <dd class="col-7 mb-0">{{ $pengumpulan->creator->name ?? '-' }}</dd>
                </dl>

                <div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('admin.pengumpulan.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                    <a href="{{ route('admin.pengumpulan.edit', $pengumpulan) }}" class="btn btn-outline-warning btn-sm">
                        <i class="bi bi-pencil-square me-1"></i>Edit
                    </a>
                    @if (Route::has('admin.monitoring.index'))
                        <a href="{{ route('admin.monitoring.index', ['pengumpulan_id' => $pengumpulan->id]) }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-clipboard2-data me-1"></i>Monitoring Guru
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-7">
            <div class="card-panel overflow-hidden mb-4">
                <div class="px-3 py-3 border-bottom bg-white fw-bold">
                    Daftar Persyaratan ({{ $pengumpulan->persyaratan->count() }} Dokumen)
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Dokumen</th>
                                <th>Sifat</th>
                                <th>Format</th>
                                <th>Maks. Ukuran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pengumpulan->persyaratan as $index => $req)
                                <tr>
                                    <td class="small text-muted">{{ $index + 1 }}</td>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $req->nama_dokumen }}</div>
                                        @if ($req->deskripsi)
                                            <div class="small text-muted">{{ $req->deskripsi }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $req->wajib ? 'bg-danger-subtle text-danger' : 'bg-secondary-subtle text-secondary' }}">
                                            {{ $req->wajib ? 'Wajib' : 'Opsional' }}
                                        </span>
                                    </td>
                                    <td class="small text-uppercase">{{ str_replace(',', ', ', $req->format_file) }}</td>
                                    <td class="small">{{ $req->max_size_label }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card-panel p-3">
                <div class="fw-bold small mb-2">Daftar Guru Target ({{ $targetGurus->count() }})</div>
                <div class="d-flex flex-wrap gap-2">
                    @forelse ($targetGurus as $guru)
                        <span class="badge bg-light text-dark border py-2 px-2">
                            {{ $guru->nama }}{{ $guru->nip ? ' - ' . $guru->nip : '' }}
                        </span>
                    @empty
                        <span class="small text-muted">Belum ada guru target.</span>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
