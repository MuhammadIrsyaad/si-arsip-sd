@extends('layouts.app')

@section('title', 'Detail Surat Masuk - Sistem Informasi Arsip Surat Sekolah')
@section('page-title', 'Detail Surat Masuk')
@section('page-subtitle', $suratMasuk->nomor_surat)

@section('content')
    <div class="row g-4">
        <div class="col-12 col-lg-5">
            <div class="card-panel p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <h2 class="h6 fw-bold mb-0">Informasi Surat Masuk</h2>
                    <span class="badge {{ $suratMasuk->status_badge_class }}">{{ $suratMasuk->status }}</span>
                </div>

                <dl class="row mb-0 small">
                    <dt class="col-5 text-muted mb-2">Nomor Surat</dt>
                    <dd class="col-7 fw-semibold text-dark mb-2">{{ $suratMasuk->nomor_surat }}</dd>

                    <dt class="col-5 text-muted mb-2">Perihal</dt>
                    <dd class="col-7 mb-2">{{ $suratMasuk->perihal }}</dd>

                    <dt class="col-5 text-muted mb-2">Pengirim</dt>
                    <dd class="col-7 mb-2">{{ $suratMasuk->pengirim }}</dd>

                    <dt class="col-5 text-muted mb-2">Tanggal Surat</dt>
                    <dd class="col-7 mb-2">{{ $suratMasuk->tanggal_surat->translatedFormat('d F Y') }}</dd>

                    <dt class="col-5 text-muted mb-2">Tanggal Diterima</dt>
                    <dd class="col-7 mb-2">{{ $suratMasuk->tanggal_diterima->translatedFormat('d F Y') }}</dd>

                    <dt class="col-5 text-muted mb-2">Jenis Surat</dt>
                    <dd class="col-7 mb-2">{{ $suratMasuk->jenis_surat }}</dd>

                    <dt class="col-5 text-muted mb-2">Sifat Surat</dt>
                    <dd class="col-7 mb-2">
                        <span class="badge {{ $suratMasuk->sifat_badge_class }}">{{ $suratMasuk->sifat_surat }}</span>
                    </dd>

                    <dt class="col-5 text-muted mb-2">Nama Berkas</dt>
                    <dd class="col-7 mb-2 text-break">{{ $suratMasuk->download_filename }}</dd>

                    <dt class="col-5 text-muted mb-2">Keterangan</dt>
                    <dd class="col-7 mb-2">{{ $suratMasuk->keterangan ?: '-' }}</dd>

                    <dt class="col-5 text-muted mb-0">Diinput Oleh</dt>
                    <dd class="col-7 mb-0">{{ $suratMasuk->user->name ?? '-' }}</dd>
                </dl>

                <div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('surat-masuk.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                    <a href="{{ route('surat-masuk.edit', $suratMasuk) }}" class="btn btn-outline-warning btn-sm">
                        <i class="bi bi-pencil-square me-1"></i>Edit
                    </a>
                    <a href="{{ route('surat-masuk.download', $suratMasuk) }}" class="btn btn-success btn-sm">
                        <i class="bi bi-download me-1"></i>Unduh Dokumen
                    </a>
                    <button type="button"
                        class="btn btn-outline-danger btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#deleteConfirmModal"
                        data-delete-url="{{ route('surat-masuk.destroy', $suratMasuk) }}"
                        data-delete-name="{{ $suratMasuk->nomor_surat }} - {{ $suratMasuk->perihal }}">
                        <i class="bi bi-trash3 me-1"></i>Hapus
                    </button>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-7">
            <x-document-preview
                :surat="$suratMasuk"
                previewRoute="surat-masuk.preview"
                downloadRoute="surat-masuk.download" />
        </div>
    </div>
@endsection
