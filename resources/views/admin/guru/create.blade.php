@extends('layouts.app')

@section('title', 'Tambah Akun Guru - SDN Kencana Indah 02')
@section('page-title', 'Tambah Akun Guru')
@section('page-subtitle', 'Buat akun baru untuk guru agar dapat masuk dan mengunggah dokumen')

@section('content')
    <div class="card-panel p-4">
        <form method="POST" action="{{ route('admin.guru.store') }}">
            @csrf
            @include('admin.guru._form')

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('admin.guru.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>Simpan Akun Guru
                </button>
            </div>
        </form>
    </div>
@endsection
