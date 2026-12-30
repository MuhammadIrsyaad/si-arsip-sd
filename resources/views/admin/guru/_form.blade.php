@php
    $isEdit = isset($guru);
@endphp

<div class="row g-3">
    <div class="col-12 col-md-6">
        <label for="nama" class="form-label fw-semibold small">Nama Lengkap <span class="text-danger">*</span></label>
        <input type="text" name="nama" id="nama" value="{{ old('nama', $guru->nama ?? '') }}" class="form-control @error('nama') is-invalid @enderror" placeholder="Contoh: Siti Aminah, S.Pd." required>
        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="nip" class="form-label fw-semibold small">NIP <span class="text-muted">(Opsional)</span></label>
        <input type="text" name="nip" id="nip" value="{{ old('nip', $guru->nip ?? '') }}" class="form-control @error('nip') is-invalid @enderror" placeholder="Nomor Induk Pegawai">
        @error('nip')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="email" class="form-label fw-semibold small">Email Login <span class="text-danger">*</span></label>
        <input type="email" name="email" id="email" value="{{ old('email', $guru->user->email ?? '') }}" class="form-control @error('email') is-invalid @enderror" placeholder="nama@sekolah.sch.id" required>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-6">
        <label class="form-label fw-semibold small d-block">Status Akun</label>
        <div class="form-check form-switch mt-2">
            <input type="hidden" name="is_active" value="0">
            <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1"
                {{ old('is_active', $isEdit ? (int) $guru->user->is_active : 1) ? 'checked' : '' }}>
            <label class="form-check-label small" for="is_active">Akun Aktif (dapat login dan mengumpulkan dokumen)</label>
        </div>
    </div>

    <div class="col-12 col-md-6">
        <label for="password" class="form-label fw-semibold small">
            Kata Sandi {!! $isEdit ? '<span class="text-muted">(Kosongkan jika tidak diubah)</span>' : '<span class="text-danger">*</span>' !!}
        </label>
        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter" {{ $isEdit ? '' : 'required' }}>
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="password_confirmation" class="form-label fw-semibold small">
            Konfirmasi Kata Sandi {!! $isEdit ? '' : '<span class="text-danger">*</span>' !!}
        </label>
        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Ulangi kata sandi" {{ $isEdit ? '' : 'required' }}>
    </div>
</div>
