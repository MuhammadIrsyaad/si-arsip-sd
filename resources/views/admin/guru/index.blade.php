@extends('layouts.app')

@section('title', 'Manajemen Guru - SDN Kencana Indah 02')
@section('page-title', 'Manajemen Guru')
@section('page-subtitle', 'Kelola akun guru, status aktif, dan reset kata sandi')

@section('content')
    <div class="card-panel p-3 mb-4">
        <form method="GET" action="{{ route('admin.guru.index') }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-6">
                <label for="q" class="form-label small fw-semibold mb-1">Cari Guru</label>
                <input type="text" name="q" id="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Nama guru, NIP, atau email...">
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <label for="status" class="form-label small fw-semibold mb-1">Status Akun</label>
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
                    <a href="{{ route('admin.guru.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="card-panel overflow-hidden">
        <div class="px-3 py-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2 bg-white">
            <div>
                <span class="fw-bold text-dark">Daftar Akun Guru</span>
                <span class="badge bg-primary-subtle text-primary ms-2">{{ $guruList->total() }} guru</span>
            </div>
            <a href="{{ route('admin.guru.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-person-plus me-1"></i>Tambah Akun Guru
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Lengkap</th>
                        <th>NIP</th>
                        <th>Email</th>
                        <th>Status Akun</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($guruList as $index => $guru)
                        <tr>
                            <td class="text-muted small">{{ $guruList->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="rounded-circle bg-primary-subtle text-primary fw-bold d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px; font-size: 0.8rem;">
                                        {{ $guru->inisial }}
                                    </span>
                                    <span class="fw-semibold text-dark">{{ $guru->nama }}</span>
                                </div>
                            </td>
                            <td class="small">{{ $guru->nip ?: '-' }}</td>
                            <td class="small">{{ $guru->user->email }}</td>
                            <td>
                                @if ($guru->user->is_active)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('admin.guru.edit', $guru) }}" class="btn btn-outline-warning" title="Edit Guru">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <button type="button"
                                        class="btn btn-outline-info"
                                        title="Reset Password"
                                        data-bs-toggle="modal"
                                        data-bs-target="#resetPasswordModal"
                                        data-reset-url="{{ route('admin.guru.reset-password', $guru) }}"
                                        data-guru-name="{{ $guru->nama }}">
                                        <i class="bi bi-key"></i>
                                    </button>
                                    <form method="POST" action="{{ route('admin.guru.toggle-status', $guru) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="btn {{ $guru->user->is_active ? 'btn-outline-secondary' : 'btn-outline-success' }}"
                                            title="{{ $guru->user->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}">
                                            <i class="bi {{ $guru->user->is_active ? 'bi-person-slash' : 'bi-person-check' }}"></i>
                                        </button>
                                    </form>
                                    <button type="button"
                                        class="btn btn-outline-danger"
                                        title="Hapus Akun"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteConfirmModal"
                                        data-delete-url="{{ route('admin.guru.destroy', $guru) }}"
                                        data-delete-name="Akun Guru: {{ $guru->nama }} ({{ $guru->user->email }})">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-people fs-2 d-block mb-2"></i>
                                Belum ada akun guru yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($guruList->hasPages())
            <div class="px-3 py-3 border-top bg-white">
                {{ $guruList->links() }}
            </div>
        @endif
    </div>

    {{-- Modal Reset Password --}}
    <div class="modal fade" id="resetPasswordModal" tabindex="-1" aria-labelledby="resetPasswordModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="resetPasswordModalLabel">
                        <i class="bi bi-key me-2"></i>Reset Kata Sandi Guru
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="resetPasswordForm" method="POST" action="">
                    @csrf
                    @method('PATCH')
                    <div class="modal-body">
                        <p class="small text-muted mb-3">
                            Atur kata sandi baru untuk guru <strong id="resetGuruName">-</strong>.
                        </p>
                        <div class="mb-3">
                            <label for="reset_password" class="form-label small fw-semibold">Kata Sandi Baru</label>
                            <input type="password" name="password" id="reset_password" class="form-control" minlength="8" required>
                        </div>
                        <div class="mb-0">
                            <label for="reset_password_confirmation" class="form-label small fw-semibold">Konfirmasi Kata Sandi Baru</label>
                            <input type="password" name="password_confirmation" id="reset_password_confirmation" class="form-control" minlength="8" required>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm">Simpan Kata Sandi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('resetPasswordModal');
        if (!modal) return;
        modal.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            if (!btn) return;
            document.getElementById('resetPasswordForm').setAttribute('action', btn.getAttribute('data-reset-url'));
            document.getElementById('resetGuruName').textContent = btn.getAttribute('data-guru-name');
        });
    });
</script>
@endpush
