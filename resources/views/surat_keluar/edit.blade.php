@extends('layouts.app')

@section('title', 'Edit Surat Keluar - Sistem Informasi Arsip Surat Sekolah')
@section('page-title', 'Edit Surat Keluar')
@section('page-subtitle', 'Perbarui data atau dokumen surat keluar')

@section('content')
    <div class="card-panel p-4">
        <form method="POST" action="{{ route('surat-keluar.update', $suratKeluar) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('surat_keluar._form')

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('surat-keluar.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
