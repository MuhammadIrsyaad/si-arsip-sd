@php
    $isEdit = isset($suratMasuk);
@endphp

<div class="row g-3">
    <div class="col-12 col-md-6">
        <label for="nomor_surat" class="form-label fw-semibold small">Nomor Surat <span class="text-danger">*</span></label>
        <input type="text" name="nomor_surat" id="nomor_surat" value="{{ old('nomor_surat', $suratMasuk->nomor_surat ?? '') }}" class="form-control @error('nomor_surat') is-invalid @enderror" placeholder="Contoh: 421.2/104/DISDIK/2026" required>
        @error('nomor_surat')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="pengirim" class="form-label fw-semibold small">Pengirim / Instansi <span class="text-danger">*</span></label>
        <input type="text" name="pengirim" id="pengirim" value="{{ old('pengirim', $suratMasuk->pengirim ?? '') }}" class="form-control @error('pengirim') is-invalid @enderror" placeholder="Contoh: Dinas Pendidikan Kabupaten" required>
        @error('pengirim')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="perihal" class="form-label fw-semibold small">Perihal <span class="text-danger">*</span></label>
        <input type="text" name="perihal" id="perihal" value="{{ old('perihal', $suratMasuk->perihal ?? '') }}" class="form-control @error('perihal') is-invalid @enderror" placeholder="Ringkasan isi atau perihal surat" required>
        @error('perihal')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="tanggal_surat" class="form-label fw-semibold small">Tanggal Surat <span class="text-danger">*</span></label>
        <input type="date" name="tanggal_surat" id="tanggal_surat" value="{{ old('tanggal_surat', isset($suratMasuk) ? $suratMasuk->tanggal_surat->format('Y-m-d') : '') }}" class="form-control @error('tanggal_surat') is-invalid @enderror" required>
        @error('tanggal_surat')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="tanggal_diterima" class="form-label fw-semibold small">Tanggal Diterima Sekolah <span class="text-danger">*</span></label>
        <input type="date" name="tanggal_diterima" id="tanggal_diterima" value="{{ old('tanggal_diterima', isset($suratMasuk) ? $suratMasuk->tanggal_diterima->format('Y-m-d') : date('Y-m-d')) }}" class="form-control @error('tanggal_diterima') is-invalid @enderror" required>
        @error('tanggal_diterima')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-4">
        <label for="jenis_surat" class="form-label fw-semibold small">Jenis Surat <span class="text-danger">*</span></label>
        <select name="jenis_surat" id="jenis_surat" class="form-select @error('jenis_surat') is-invalid @enderror" required>
            <option value="">-- Pilih Jenis Surat --</option>
            @foreach ($jenisSuratList as $jenis)
                <option value="{{ $jenis }}" {{ old('jenis_surat', $suratMasuk->jenis_surat ?? '') === $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
            @endforeach
        </select>
        @error('jenis_surat')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-4">
        <label for="sifat_surat" class="form-label fw-semibold small">Sifat Surat <span class="text-danger">*</span></label>
        <select name="sifat_surat" id="sifat_surat" class="form-select @error('sifat_surat') is-invalid @enderror" required>
            @foreach ($sifatSuratList as $sifat)
                <option value="{{ $sifat }}" {{ old('sifat_surat', $suratMasuk->sifat_surat ?? 'Biasa') === $sifat ? 'selected' : '' }}>{{ $sifat }}</option>
            @endforeach
        </select>
        @error('sifat_surat')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-4">
        <label for="status" class="form-label fw-semibold small">Status Penanganan <span class="text-danger">*</span></label>
        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
            @foreach ($statusList as $status)
                <option value="{{ $status }}" {{ old('status', $suratMasuk->status ?? 'Diterima') === $status ? 'selected' : '' }}>{{ $status }}</option>
            @endforeach
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="keterangan" class="form-label fw-semibold small">Keterangan Tambahan</label>
        <textarea name="keterangan" id="keterangan" rows="3" class="form-control @error('keterangan') is-invalid @enderror" placeholder="Catatan tambahan (opsional)">{{ old('keterangan', $suratMasuk->keterangan ?? '') }}</textarea>
        @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="file_surat" class="form-label fw-semibold small">
            Dokumen Surat {!! $isEdit ? '' : '<span class="text-danger">*</span>' !!}
        </label>
        <input type="file" name="file_surat" id="file_surat" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="form-control @error('file_surat') is-invalid @enderror" {{ $isEdit ? '' : 'required' }}>
        <div class="form-text">
            Format yang diizinkan: PDF, DOC, DOCX, JPG, JPEG, PNG. Ukuran maksimal 5 MB.
            @if ($isEdit && $suratMasuk->file_surat)
                <br>File saat ini: <strong>{{ $suratMasuk->download_filename }}</strong> (kosongkan jika tidak ingin mengganti).
            @endif
        </div>
        @error('file_surat')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
