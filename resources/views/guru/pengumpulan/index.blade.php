@extends('layouts.app')

@section('title', 'Pengumpulan Dokumen - Portal Guru')
@section('page-title', 'Pengumpulan Dokumen')
@section('page-subtitle', 'Daftar permintaan pengumpulan dokumen administrasi guru')

@section('content')
    <div class="row g-3">
        @forelse ($pengumpulanList as $item)
            @php
                $stat = $summaries[$item->id];
            @endphp
            <div class="col-12 col-lg-6">
                <div class="card-panel p-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <h2 class="h6 fw-bold text-dark mb-0">{{ $item->nama_pengumpulan }}</h2>
                            <span class="badge {{ $item->is_within_period ? 'bg-success' : 'bg-secondary' }}">
                                {{ $item->period_status_label }}
                            </span>
                        </div>
                        <p class="small text-muted mb-3">{{ $item->deskripsi ?: 'Tidak ada instruksi tambahan.' }}</p>

                        <div class="small text-muted mb-3">
                            <i class="bi bi-calendar-range me-1"></i>
                            Periode: {{ $item->tanggal_mulai->format('d/m/Y') }} - {{ $item->tanggal_akhir->format('d/m/Y') }}
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span>Terkumpul {{ $stat['sudah_dikumpulkan'] }} dari {{ $stat['total'] }} dokumen</span>
                                <span class="fw-semibold text-primary">{{ $stat['persentase'] }}%</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-primary" style="width: {{ $stat['persentase'] }}%"></div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 small mb-3">
                            <span class="badge bg-success-subtle text-success">Disetujui: {{ $stat['disetujui'] }}</span>
                            <span class="badge bg-warning-subtle text-warning-emphasis">Menunggu: {{ $stat['menunggu'] }}</span>
                            <span class="badge bg-danger-subtle text-danger">Perlu Diperbaiki: {{ $stat['ditolak'] }}</span>
                            <span class="badge bg-secondary-subtle text-secondary">Belum: {{ $stat['belum_dikumpulkan'] }}</span>
                        </div>
                    </div>

                    <div class="pt-2 border-top d-flex justify-content-end">
                        <a href="{{ route('guru.pengumpulan.show', $item) }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-folder2-open me-1"></i>Buka &amp; Upload Dokumen
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card-panel p-5 text-center text-muted">
                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                    Belum ada permintaan pengumpulan dokumen untuk Anda.
                </div>
            </div>
        @endforelse
    </div>

    @if ($pengumpulanList->hasPages())
        <div class="mt-4">
            {{ $pengumpulanList->links() }}
        </div>
    @endif
@endsection
