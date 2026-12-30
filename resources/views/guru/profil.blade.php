@extends('layouts.app')

@section('title', 'Profil Guru - SDN Kencana Indah 02')
@section('page-title', 'Profil Saya')
@section('page-subtitle', 'Kelola informasi akun dan kata sandi Anda')

@section('content')
    <div class="row">
        <div class="col-12 col-lg-8">
            <div class="card-panel p-4">
                <form method="POST" action="{{ route('guru.profil.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="nama" class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama" id="nama" value="{{ old('nama', $guru->nama) }}" class="form-control @error('nama') is-invalid @enderror" required>
                            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="nip" class="form-label small fw-semibold">NIP</label>
                            <input type="text" id="nip" value="{{ $guru->nip ?: '-' }}" class="form-control bg-light" readonly>
                            <div class="form-text">Perubahan NIP dilakukan oleh admin sekolah.</div>
                        </div>

                        <div class="col-12">
                            <label for="email" class="form-label small fw-semibold">Email Login <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="password" class="form-label small fw-semibold">Kata Sandi Baru <span class="text-muted">(Opsional)</span></label>
                            <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Kosongkan jika tidak diubah">
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="password_confirmation" class="form-label small fw-semibold">Konfirmasi Kata Sandi Baru</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Ulangi kata sandi baru">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Simpan Profil
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
