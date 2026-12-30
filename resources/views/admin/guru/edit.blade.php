@extends('layouts.app')

@section('title', 'Edit Akun Guru - SDN Kencana Indah 02')
@section('page-title', 'Edit Akun Guru')
@section('page-subtitle', 'Perbarui informasi akun dan status keaktifan guru')

@section('content')
    <div class="card-panel p-4">
        <form method="POST" action="{{ route('admin.guru.update', $guru) }}">
            @csrf
            @method('PUT')
            @include('admin.guru._form')

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('admin.guru.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
