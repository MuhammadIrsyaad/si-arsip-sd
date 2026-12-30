@extends('layouts.app')

@section('title', 'Tambah Surat Keluar - Sistem Informasi Arsip Surat Sekolah')
@section('page-title', 'Tambah Surat Keluar')
@section('page-subtitle', 'Catat surat keluar dan unggah dokumen surat jadi')

@section('content')
    <div class="card-panel p-4">
        <form method="POST" action="{{ route('surat-keluar.store') }}" enctype="multipart/form-data">
            @csrf
            @include('surat_keluar._form')

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('surat-keluar.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>Simpan Surat Keluar
                </button>
            </div>
        </form>
    </div>
@endsection
