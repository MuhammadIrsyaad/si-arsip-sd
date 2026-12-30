@extends('layouts.app')

@section('title', 'Detail Surat Keluar - Sistem Informasi Arsip Surat Sekolah')
@section('page-title', 'Detail Surat Keluar')
@section('page-subtitle', $suratKeluar->nomor_surat)

@section('content')
    <div class="row g-4">
        <div class="col-12 col-lg-5">
            <div class="card-panel p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <h2 class="h6 fw-bold mb-0">Informasi Surat Keluar</h2>
                    <span class="badge {{ $suratKeluar->sifat_badge_class }}">{{ $suratKeluar->sifat_surat }}</span>
                </div>

                <dl class="row mb-0 small">
                    <dt class="col-5 text-muted mb-2">Nomor Surat</dt>
                    <dd class="col-7 fw-semibold text-dark mb-2">{{ $suratKeluar->nomor_surat }}</dd>

                    <dt class="col-5 text-muted mb-2">Perihal</dt>
                    <dd class="col-7 mb-2">{{ $suratKeluar->perihal }}</dd>

                    <dt class="col-5 text-muted mb-2">Tujuan</dt>
                    <dd class="col-7 mb-2">{{ $suratKeluar->tujuan }}</dd>

                    <dt class="col-5 text-muted mb-2">Tanggal Surat</dt>
                    <dd class="col-7 mb-2">{{ $suratKeluar->tanggal_surat->translatedFormat('d F Y') }}</dd>

                    <dt class="col-5 text-muted mb-2">Jenis Surat</dt>
                    <dd class="col-7 mb-2">{{ $suratKeluar->jenis_surat }}</dd>

                    <dt class="col-5 text-muted mb-2">Sifat Surat</dt>
                    <dd class="col-7 mb-2">
                        <span class="badge {{ $suratKeluar->sifat_badge_class }}">{{ $suratKeluar->sifat_surat }}</span>
                    </dd>

                    <dt class="col-5 text-muted mb-2">Nama Berkas</dt>
                    <dd class="col-7 mb-2 text-break">{{ $suratKeluar->download_filename }}</dd>

                    <dt class="col-5 text-muted mb-2">Keterangan</dt>
                    <dd class="col-7 mb-2">{{ $suratKeluar->keterangan ?: '-' }}</dd>

                    <dt class="col-5 text-muted mb-0">Diinput Oleh</dt>
                    <dd class="col-7 mb-0">{{ $suratKeluar->user->name ?? '-' }}</dd>
                </dl>

                <div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('surat-keluar.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                    <a href="{{ route('surat-keluar.edit', $suratKeluar) }}" class="btn btn-outline-warning btn-sm">
                        <i class="bi bi-pencil-square me-1"></i>Edit
                    </a>
                    <a href="{{ route('surat-keluar.download', $suratKeluar) }}" class="btn btn-success btn-sm">
                        <i class="bi bi-download me-1"></i>Unduh Dokumen
                    </a>
                    <button type="button"
                        class="btn btn-outline-danger btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#deleteConfirmModal"
                        data-delete-url="{{ route('surat-keluar.destroy', $suratKeluar) }}"
                        data-delete-name="{{ $suratKeluar->nomor_surat }} - {{ $suratKeluar->perihal }}">
                        <i class="bi bi-trash3 me-1"></i>Hapus
                    </button>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-7">
            <x-document-preview
                :surat="$suratKeluar"
                previewRoute="surat-keluar.preview"
                downloadRoute="surat-keluar.download" />
        </div>
    </div>
@endsection
