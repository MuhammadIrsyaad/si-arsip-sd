@extends('layouts.app')

@section('title', 'Tambah Surat Masuk - Sistem Informasi Arsip Surat Sekolah')
@section('page-title', 'Tambah Surat Masuk')
@section('page-subtitle', 'Catat surat masuk baru dan unggah dokumennya')

@section('content')
    <div class="card-panel p-4">
        <form method="POST" action="{{ route('surat-masuk.store') }}" enctype="multipart/form-data">
            @csrf
            @include('surat_masuk._form')

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('surat-masuk.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>Simpan Surat Masuk
                </button>
            </div>
        </form>
    </div>
@endsection
