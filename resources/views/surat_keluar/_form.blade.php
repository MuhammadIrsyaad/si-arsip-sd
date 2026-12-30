@php
    $isEdit = isset($suratKeluar);
@endphp

<div class="row g-3">
    <div class="col-12 col-md-6">
        <label for="nomor_surat" class="form-label fw-semibold small">Nomor Surat <span class="text-danger">*</span></label>
        <input type="text" name="nomor_surat" id="nomor_surat" value="{{ old('nomor_surat', $suratKeluar->nomor_surat ?? '') }}" class="form-control @error('nomor_surat') is-invalid @enderror" placeholder="Contoh: 421.2/018/SDN-01/2026" required>
        @error('nomor_surat')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="tujuan" class="form-label fw-semibold small">Tujuan / Penerima <span class="text-danger">*</span></label>
        <input type="text" name="tujuan" id="tujuan" value="{{ old('tujuan', $suratKeluar->tujuan ?? '') }}" class="form-control @error('tujuan') is-invalid @enderror" placeholder="Contoh: Wali Murid Kelas VI" required>
        @error('tujuan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="perihal" class="form-label fw-semibold small">Perihal <span class="text-danger">*</span></label>
        <input type="text" name="perihal" id="perihal" value="{{ old('perihal', $suratKeluar->perihal ?? '') }}" class="form-control @error('perihal') is-invalid @enderror" placeholder="Ringkasan isi atau perihal surat" required>
        @error('perihal')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-4">
        <label for="tanggal_surat" class="form-label fw-semibold small">Tanggal Surat <span class="text-danger">*</span></label>
        <input type="date" name="tanggal_surat" id="tanggal_surat" value="{{ old('tanggal_surat', isset($suratKeluar) ? $suratKeluar->tanggal_surat->format('Y-m-d') : date('Y-m-d')) }}" class="form-control @error('tanggal_surat') is-invalid @enderror" required>
        @error('tanggal_surat')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-4">
        <label for="jenis_surat" class="form-label fw-semibold small">Jenis Surat <span class="text-danger">*</span></label>
        <select name="jenis_surat" id="jenis_surat" class="form-select @error('jenis_surat') is-invalid @enderror" required>
            <option value="">-- Pilih Jenis Surat --</option>
            @foreach ($jenisSuratList as $jenis)
                <option value="{{ $jenis }}" {{ old('jenis_surat', $suratKeluar->jenis_surat ?? '') === $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
            @endforeach
        </select>
        @error('jenis_surat')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-4">
        <label for="sifat_surat" class="form-label fw-semibold small">Sifat Surat <span class="text-danger">*</span></label>
        <select name="sifat_surat" id="sifat_surat" class="form-select @error('sifat_surat') is-invalid @enderror" required>
            @foreach ($sifatSuratList as $sifat)
                <option value="{{ $sifat }}" {{ old('sifat_surat', $suratKeluar->sifat_surat ?? 'Biasa') === $sifat ? 'selected' : '' }}>{{ $sifat }}</option>
            @endforeach
        </select>
        @error('sifat_surat')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="keterangan" class="form-label fw-semibold small">Keterangan Tambahan</label>
        <textarea name="keterangan" id="keterangan" rows="3" class="form-control @error('keterangan') is-invalid @enderror" placeholder="Catatan tambahan (opsional)">{{ old('keterangan', $suratKeluar->keterangan ?? '') }}</textarea>
        @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="file_surat" class="form-label fw-semibold small">
            Dokumen Surat Jadi {!! $isEdit ? '' : '<span class="text-danger">*</span>' !!}
        </label>
        <input type="file" name="file_surat" id="file_surat" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="form-control @error('file_surat') is-invalid @enderror" {{ $isEdit ? '' : 'required' }}>
        <div class="form-text">
            Unggah dokumen surat yang sudah dibuat (PDF, DOC, DOCX, JPG, JPEG, PNG). Maksimal 5 MB.
            @if ($isEdit && $suratKeluar->file_surat)
                <br>File saat ini: <strong>{{ $suratKeluar->download_filename }}</strong> (kosongkan jika tidak ingin mengganti).
            @endif
        </div>
        @error('file_surat')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
