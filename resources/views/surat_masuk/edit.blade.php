@extends('layouts.app')

@section('title', 'Edit Surat Masuk - Sistem Informasi Arsip Surat Sekolah')
@section('page-title', 'Edit Surat Masuk')
@section('page-subtitle', 'Perbarui data atau dokumen surat masuk')

@section('content')
    <div class="card-panel p-4">
        <form method="POST" action="{{ route('surat-masuk.update', $suratMasuk) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('surat_masuk._form')

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('surat-masuk.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
