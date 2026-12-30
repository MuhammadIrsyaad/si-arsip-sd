@php
    $isEdit = isset($pengumpulan);
    $selectedTargetMode = old('target_mode', $pengumpulan->target_mode ?? 'semua');
    $selectedGuruIds = old('guru_ids', $isEdit ? $pengumpulan->targetGuru->pluck('id')->all() : []);

    $oldPersyaratan = old('persyaratan');
    if (is_array($oldPersyaratan)) {
        $persyaratanItems = $oldPersyaratan;
    } elseif ($isEdit && $pengumpulan->persyaratan->isNotEmpty()) {
        $persyaratanItems = $pengumpulan->persyaratan->map(fn ($p) => [
            'id' => $p->id,
            'nama_dokumen' => $p->nama_dokumen,
            'deskripsi' => $p->deskripsi,
            'wajib' => $p->wajib ? '1' : '0',
            'formats' => $p->allowed_extensions,
            'maksimal_ukuran' => $p->maksimal_ukuran,
        ])->values()->all();
    } else {
        $persyaratanItems = [
            [
                'id' => '',
                'nama_dokumen' => '',
                'deskripsi' => '',
                'wajib' => '1',
                'formats' => ['pdf', 'jpg', 'jpeg', 'png'],
                'maksimal_ukuran' => 2048,
            ],
        ];
    }

    $sizeOptions = [
        1024 => '1 MB',
        2048 => '2 MB',
        5120 => '5 MB',
        10240 => '10 MB',
    ];
@endphp

<div class="row g-3 mb-4">
    <div class="col-12 col-md-8">
        <label for="nama_pengumpulan" class="form-label fw-semibold small">Nama Pengumpulan <span class="text-danger">*</span></label>
        <input type="text" name="nama_pengumpulan" id="nama_pengumpulan" value="{{ old('nama_pengumpulan', $pengumpulan->nama_pengumpulan ?? '') }}" class="form-control @error('nama_pengumpulan') is-invalid @enderror" placeholder="Contoh: Pengumpulan Dokumen Administrasi Guru Tahun 2027" required>
        @error('nama_pengumpulan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-4">
        <label for="status" class="form-label fw-semibold small">Status Pengumpulan <span class="text-danger">*</span></label>
        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
            <option value="aktif" {{ old('status', $pengumpulan->status ?? 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="nonaktif" {{ old('status', $pengumpulan->status ?? 'aktif') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="deskripsi" class="form-label fw-semibold small">Deskripsi / Instruksi</label>
        <textarea name="deskripsi" id="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror" placeholder="Instruksi pengumpulan untuk guru">{{ old('deskripsi', $pengumpulan->deskripsi ?? '') }}</textarea>
        @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="tanggal_mulai" class="form-label fw-semibold small">Tanggal Mulai <span class="text-danger">*</span></label>
        <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="{{ old('tanggal_mulai', isset($pengumpulan) ? $pengumpulan->tanggal_mulai->format('Y-m-d') : date('Y-m-d')) }}" class="form-control @error('tanggal_mulai') is-invalid @enderror" required>
        @error('tanggal_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="tanggal_akhir" class="form-label fw-semibold small">Batas Akhir Pengumpulan <span class="text-danger">*</span></label>
        <input type="date" name="tanggal_akhir" id="tanggal_akhir" value="{{ old('tanggal_akhir', isset($pengumpulan) ? $pengumpulan->tanggal_akhir->format('Y-m-d') : date('Y-m-d', strtotime('+14 days'))) }}" class="form-control @error('tanggal_akhir') is-invalid @enderror" required>
        @error('tanggal_akhir')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

{{-- Target Guru --}}
<div class="border rounded-3 p-3 bg-light mb-4">
    <div class="fw-semibold small mb-2">Target Guru Pengumpul <span class="text-danger">*</span></div>
    <div class="d-flex flex-wrap gap-4 mb-2">
        <div class="form-check">
            <input class="form-check-input" type="radio" name="target_mode" id="targetSemua" value="semua" {{ $selectedTargetMode === 'semua' ? 'checked' : '' }}>
            <label class="form-check-label small fw-medium" for="targetSemua">Seluruh guru yang aktif</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="target_mode" id="targetTertentu" value="tertentu" {{ $selectedTargetMode === 'tertentu' ? 'checked' : '' }}>
            <label class="form-check-label small fw-medium" for="targetTertentu">Guru tertentu yang dipilih</label>
        </div>
    </div>

    <div id="guruPickerBox" class="mt-3 p-3 bg-white border rounded {{ $selectedTargetMode === 'tertentu' ? '' : 'd-none' }}">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="small fw-semibold text-muted">Pilih Guru Target:</span>
            <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" id="toggleSelectAllGuru">Pilih / Hapus Semua</button>
        </div>
        <div class="row g-2" style="max-height: 220px; overflow-y: auto;">
            @forelse ($guruAktif as $guru)
                <div class="col-12 col-md-6">
                    <div class="form-check">
                        <input class="form-check-input guru-checkbox" type="checkbox" name="guru_ids[]" value="{{ $guru->id }}" id="guru_{{ $guru->id }}"
                            {{ in_array($guru->id, $selectedGuruIds) ? 'checked' : '' }}>
                        <label class="form-check-label small" for="guru_{{ $guru->id }}">
                            {{ $guru->nama }}
                            @if ($guru->nip)
                                <span class="text-muted">({{ $guru->nip }})</span>
                            @endif
                        </label>
                    </div>
                </div>
            @empty
                <div class="col-12 small text-muted">Belum ada akun guru aktif.</div>
            @endforelse
        </div>
        @error('guru_ids')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
    </div>
</div>

{{-- Daftar Persyaratan Dinamis --}}
<div class="d-flex justify-content-between align-items-center mb-2">
    <div>
        <h2 class="h6 fw-bold mb-0">Daftar Persyaratan Dokumen <span class="text-danger">*</span></h2>
        <div class="small text-muted">Tambahkan, ubah, atau hapus dokumen yang harus dikumpulkan guru secara dinamis.</div>
    </div>
    <button type="button" class="btn btn-outline-primary btn-sm" id="addPersyaratanBtn">
        <i class="bi bi-plus-circle me-1"></i>Tambah Persyaratan
    </button>
</div>

<div id="persyaratanContainer" class="d-flex flex-column gap-3">
    @foreach ($persyaratanItems as $idx => $item)
        @php
            $itemFormats = $item['formats'] ?? ['pdf', 'jpg', 'jpeg', 'png'];
            $itemSize = (int) ($item['maksimal_ukuran'] ?? 2048);
        @endphp
        <div class="persyaratan-row border rounded-3 p-3 bg-white position-relative">
            <input type="hidden" name="persyaratan[{{ $idx }}][id]" value="{{ $item['id'] ?? '' }}">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge bg-primary-subtle text-primary persyaratan-number">Dokumen #{{ $loop->iteration }}</span>
                <button type="button" class="btn btn-outline-danger btn-sm remove-persyaratan-btn" title="Hapus Persyaratan">
                    <i class="bi bi-trash3"></i>
                </button>
            </div>
            <div class="row g-2">
                <div class="col-12 col-md-5">
                    <label class="form-label small fw-semibold mb-1">Nama Dokumen <span class="text-danger">*</span></label>
                    <input type="text" name="persyaratan[{{ $idx }}][nama_dokumen]" value="{{ $item['nama_dokumen'] ?? '' }}" class="form-control form-control-sm" placeholder="Contoh: Ijazah Pendidikan Terakhir" required>
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label small fw-semibold mb-1">Sifat</label>
                    <select name="persyaratan[{{ $idx }}][wajib]" class="form-select form-select-sm">
                        <option value="1" {{ ((string) ($item['wajib'] ?? '1')) === '1' ? 'selected' : '' }}>Wajib</option>
                        <option value="0" {{ ((string) ($item['wajib'] ?? '1')) === '0' ? 'selected' : '' }}>Opsional</option>
                    </select>
                </div>
                <div class="col-6 col-md-4">
                    <label class="form-label small fw-semibold mb-1">Maksimal Ukuran File</label>
                    <select name="persyaratan[{{ $idx }}][maksimal_ukuran]" class="form-select form-select-sm">
                        @foreach ($sizeOptions as $kb => $label)
                            <option value="{{ $kb }}" {{ $itemSize === $kb ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold mb-1">Deskripsi / Catatan</label>
                    <input type="text" name="persyaratan[{{ $idx }}][deskripsi]" value="{{ $item['deskripsi'] ?? '' }}" class="form-control form-control-sm" placeholder="Keterangan tambahan (opsional)">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold mb-1 d-block">Format File Diperbolehkan <span class="text-danger">*</span></label>
                    <div class="d-flex flex-wrap gap-3 pt-1">
                        @foreach ($allowedFormats as $fmt)
                            <div class="form-check form-check-inline m-0">
                                <input class="form-check-input" type="checkbox"
                                    name="persyaratan[{{ $idx }}][formats][]"
                                    value="{{ $fmt }}"
                                    id="fmt_{{ $idx }}_{{ $fmt }}"
                                    {{ in_array($fmt, $itemFormats, true) ? 'checked' : '' }}>
                                <label class="form-check-label small text-uppercase" for="fmt_{{ $idx }}_{{ $fmt }}">{{ $fmt }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<template id="persyaratanTemplate">
    <div class="persyaratan-row border rounded-3 p-3 bg-white position-relative">
        <input type="hidden" name="persyaratan[__INDEX__][id]" value="">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="badge bg-primary-subtle text-primary persyaratan-number">Dokumen</span>
            <button type="button" class="btn btn-outline-danger btn-sm remove-persyaratan-btn" title="Hapus Persyaratan">
                <i class="bi bi-trash3"></i>
            </button>
        </div>
        <div class="row g-2">
            <div class="col-12 col-md-5">
                <label class="form-label small fw-semibold mb-1">Nama Dokumen <span class="text-danger">*</span></label>
                <input type="text" name="persyaratan[__INDEX__][nama_dokumen]" class="form-control form-control-sm" placeholder="Contoh: Kartu Tanda Penduduk (KTP)" required>
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small fw-semibold mb-1">Sifat</label>
                <select name="persyaratan[__INDEX__][wajib]" class="form-select form-select-sm">
                    <option value="1" selected>Wajib</option>
                    <option value="0">Opsional</option>
                </select>
            </div>
            <div class="col-6 col-md-4">
                <label class="form-label small fw-semibold mb-1">Maksimal Ukuran File</label>
                <select name="persyaratan[__INDEX__][maksimal_ukuran]" class="form-select form-select-sm">
                    @foreach ($sizeOptions as $kb => $label)
                        <option value="{{ $kb }}" {{ $kb === 2048 ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label small fw-semibold mb-1">Deskripsi / Catatan</label>
                <input type="text" name="persyaratan[__INDEX__][deskripsi]" class="form-control form-control-sm" placeholder="Keterangan tambahan (opsional)">
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label small fw-semibold mb-1 d-block">Format File Diperbolehkan <span class="text-danger">*</span></label>
                <div class="d-flex flex-wrap gap-3 pt-1">
                    @foreach ($allowedFormats as $fmt)
                        <div class="form-check form-check-inline m-0">
                            <input class="form-check-input" type="checkbox"
                                name="persyaratan[__INDEX__][formats][]"
                                value="{{ $fmt }}"
                                id="fmt___INDEX___{{ $fmt }}"
                                {{ in_array($fmt, ['pdf', 'jpg', 'jpeg', 'png'], true) ? 'checked' : '' }}>
                            <label class="form-check-label small text-uppercase" for="fmt___INDEX___{{ $fmt }}">{{ $fmt }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</template>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const targetSemua = document.getElementById('targetSemua');
        const targetTertentu = document.getElementById('targetTertentu');
        const guruPickerBox = document.getElementById('guruPickerBox');
        const toggleSelectAllGuru = document.getElementById('toggleSelectAllGuru');

        function syncTargetBox() {
            if (!guruPickerBox) return;
            guruPickerBox.classList.toggle('d-none', !targetTertentu.checked);
        }

        if (targetSemua && targetTertentu) {
            targetSemua.addEventListener('change', syncTargetBox);
            targetTertentu.addEventListener('change', syncTargetBox);
        }

        if (toggleSelectAllGuru) {
            toggleSelectAllGuru.addEventListener('click', function () {
                const boxes = document.querySelectorAll('.guru-checkbox');
                const allChecked = Array.from(boxes).every(cb => cb.checked);
                boxes.forEach(cb => cb.checked = !allChecked);
            });
        }

        const container = document.getElementById('persyaratanContainer');
        const addBtn = document.getElementById('addPersyaratanBtn');
        const template = document.getElementById('persyaratanTemplate');
        let nextIndex = container ? container.querySelectorAll('.persyaratan-row').length : 0;

        function refreshNumbers() {
            const rows = container.querySelectorAll('.persyaratan-row');
            rows.forEach((row, i) => {
                const badge = row.querySelector('.persyaratan-number');
                if (badge) badge.textContent = `Dokumen #${i + 1}`;
                const removeBtn = row.querySelector('.remove-persyaratan-btn');
                if (removeBtn) removeBtn.disabled = rows.length <= 1;
            });
        }

        if (addBtn && container && template) {
            addBtn.addEventListener('click', function () {
                const html = template.innerHTML.replaceAll('__INDEX__', String(nextIndex++));
                container.insertAdjacentHTML('beforeend', html);
                refreshNumbers();
            });

            container.addEventListener('click', function (e) {
                const removeBtn = e.target.closest('.remove-persyaratan-btn');
                if (!removeBtn) return;
                if (container.querySelectorAll('.persyaratan-row').length <= 1) return;
                removeBtn.closest('.persyaratan-row').remove();
                refreshNumbers();
            });

            refreshNumbers();
        }
    });
</script>
@endpush
