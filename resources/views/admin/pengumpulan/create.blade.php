@extends('layouts.app')

@section('title', 'Buat Pengumpulan Dokumen - SDN Kencana Indah 02')
@section('page-title', 'Buat Pengumpulan Dokumen')
@section('page-subtitle', 'Tentukan periode, target guru, dan daftar persyaratan dokumen')

@section('content')
    <div class="card-panel p-4">
        <form method="POST" action="{{ route('admin.pengumpulan.store') }}">
            @csrf
            @include('admin.pengumpulan._form')

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('admin.pengumpulan.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>Simpan Pengumpulan
                </button>
            </div>
        </form>
    </div>
@endsection
