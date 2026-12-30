@extends('layouts.app')

@section('title', 'Monitoring Guru - SDN Kencana Indah 02')
@section('page-title', 'Monitoring Pengumpulan Dokumen')
@section('page-subtitle', 'Pantau progres pengumpulan dan pemeriksaan dokumen per guru')

@section('content')
    <div class="card-panel p-3 mb-4">
        <form method="GET" action="{{ route('admin.monitoring.index') }}" class="row g-2 align-items-end">
            <div class="col-12 col-lg-4">
                <label for="pengumpulan_id" class="form-label small fw-semibold mb-1">Nama Pengumpulan</label>
                <select name="pengumpulan_id" id="pengumpulan_id" class="form-select form-select-sm">
                    @forelse ($pengumpulanOptions as $opt)
                        <option value="{{ $opt->id }}" {{ $selectedPengumpulan?->id === $opt->id ? 'selected' : '' }}>
                            {{ $opt->nama_pengumpulan }} ({{ ucfirst($opt->status) }})
                        </option>
                    @empty
                        <option value="">Belum ada pengumpulan</option>
                    @endforelse
                </select>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <label for="q" class="form-label small fw-semibold mb-1">Cari Nama Guru</label>
                <input type="text" name="q" id="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Nama atau NIP...">
            </div>

            <div class="col-6 col-sm-3 col-lg-2">
                <label for="status_pengumpulan" class="form-label small fw-semibold mb-1">Status</label>
                <select name="status_pengumpulan" id="status_pengumpulan" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    <option value="lengkap" {{ request('status_pengumpulan') === 'lengkap' ? 'selected' : '' }}>Sudah Lengkap</option>
                    <option value="belum_lengkap" {{ request('status_pengumpulan') === 'belum_lengkap' ? 'selected' : '' }}>Belum Lengkap</option>
                    <option value="perlu_pemeriksaan" {{ request('status_pengumpulan') === 'perlu_pemeriksaan' ? 'selected' : '' }}>Menunggu Pemeriksaan</option>
                    <option value="ada_ditolak" {{ request('status_pengumpulan') === 'ada_ditolak' ? 'selected' : '' }}>Ada Ditolak</option>
                    <option value="disetujui_semua" {{ request('status_pengumpulan') === 'disetujui_semua' ? 'selected' : '' }}>Disetujui Semua</option>
                </select>
            </div>

            <div class="col-6 col-sm-3 col-lg-2">
                <label for="sort" class="form-label small fw-semibold mb-1">Urutkan</label>
                <select name="sort" id="sort" class="form-select form-select-sm">
                    <option value="nama_asc" {{ request('sort', 'nama_asc') === 'nama_asc' ? 'selected' : '' }}>Nama (A-Z)</option>
                    <option value="kelengkapan_desc" {{ request('sort') === 'kelengkapan_desc' ? 'selected' : '' }}>Kelengkapan Tertinggi</option>
                    <option value="kelengkapan_asc" {{ request('sort') === 'kelengkapan_asc' ? 'selected' : '' }}>Kelengkapan Terendah</option>
                </select>
            </div>

            <div class="col-12 col-lg-1 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm w-100" title="Terapkan Filter">
                    <i class="bi bi-funnel"></i>
                </button>
            </div>
        </form>
    </div>

    @if (!$selectedPengumpulan)
        <div class="card-panel p-5 text-center text-muted">
            <i class="bi bi-folder-plus fs-2 d-block mb-2"></i>
            Belum ada permintaan pengumpulan dokumen.
            <div class="mt-2">
                <a href="{{ route('admin.pengumpulan.create') }}" class="btn btn-primary btn-sm">Buat Pengumpulan Baru</a>
            </div>
        </div>
    @else
        @php
            $rataKelengkapan = $guruRows->count() > 0 ? (int) round($guruRows->avg(fn ($r) => $r['summary']['persentase'])) : 0;
            $totalMenunggu = $guruRows->sum(fn ($r) => $r['summary']['menunggu']);
            $totalDitolak = $guruRows->sum(fn ($r) => $r['summary']['ditolak']);
        @endphp

        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="stat-card p-3 h-100">
                    <div class="small text-muted fw-semibold">Guru Ditampilkan</div>
                    <div class="h4 fw-bold text-primary mb-0">{{ $guruRows->count() }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card p-3 h-100">
                    <div class="small text-muted fw-semibold">Rata-rata Kelengkapan</div>
                    <div class="h4 fw-bold text-dark mb-0">{{ $rataKelengkapan }}%</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card p-3 h-100">
                    <div class="small text-muted fw-semibold">Menunggu Pemeriksaan</div>
                    <div class="h4 fw-bold text-warning mb-0">{{ $totalMenunggu }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card p-3 h-100">
                    <div class="small text-muted fw-semibold">Dokumen Ditolak</div>
                    <div class="h4 fw-bold text-danger mb-0">{{ $totalDitolak }}</div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            @forelse ($guruRows as $row)
                @php
                    /** @var \App\Models\Guru $guru */
                    $guru = $row['guru'];
                    $s = $row['summary'];
                @endphp
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card-panel p-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="rounded-circle bg-primary text-white fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px;">
                                    {{ $guru->inisial }}
                                </div>
                                <div class="min-w-0">
                                    <div class="fw-bold text-dark text-truncate">{{ $guru->nama }}</div>
                                    <div class="small text-muted">NIP: {{ $guru->nip ?: '-' }}</div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="text-muted">Kelengkapan ({{ $s['sudah_dikumpulkan'] }}/{{ $s['total'] }})</span>
                                    <span class="fw-bold text-primary">{{ $s['persentase'] }}%</span>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar {{ $s['persentase'] === 100 ? 'bg-success' : 'bg-primary' }}" style="width: {{ $s['persentase'] }}%"></div>
                                </div>
                            </div>

                            <div class="row g-2 small text-center mb-3">
                                <div class="col-6">
                                    <div class="p-2 bg-light rounded border">
                                        <div class="text-muted" style="font-size: 0.72rem;">Sudah Dikumpulkan</div>
                                        <div class="fw-bold text-dark">{{ $s['sudah_dikumpulkan'] }}</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-2 bg-light rounded border">
                                        <div class="text-muted" style="font-size: 0.72rem;">Belum Dikumpulkan</div>
                                        <div class="fw-bold text-secondary">{{ $s['belum_dikumpulkan'] }}</div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="p-2 bg-warning-subtle rounded">
                                        <div class="text-muted" style="font-size: 0.7rem;">Menunggu</div>
                                        <div class="fw-bold text-warning-emphasis">{{ $s['menunggu'] }}</div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="p-2 bg-success-subtle rounded">
                                        <div class="text-muted" style="font-size: 0.7rem;">Disetujui</div>
                                        <div class="fw-bold text-success">{{ $s['disetujui'] }}</div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="p-2 bg-danger-subtle rounded">
                                        <div class="text-muted" style="font-size: 0.7rem;">Ditolak</div>
                                        <div class="fw-bold text-danger">{{ $s['ditolak'] }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="pt-2 border-top d-flex justify-content-end">
                            <a href="{{ route('admin.monitoring.show', ['pengumpulan' => $selectedPengumpulan, 'guru' => $guru]) }}" class="btn btn-primary btn-sm w-100">
                                <i class="bi bi-clipboard2-check me-1"></i>Lihat Detail &amp; Periksa
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card-panel p-5 text-center text-muted">
                        Tidak ada guru yang cocok dengan filter yang dipilih.
                    </div>
                </div>
            @endforelse
        </div>
    @endif
@endsection
