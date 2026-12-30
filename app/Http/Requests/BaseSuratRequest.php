<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Aturan dan pesan validasi bersama untuk input arsip surat.
 */
abstract class BaseSuratRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    protected function sharedRules(bool $fileRequired): array
    {
        $mimes = implode(',', (array) config('arsip.allowed_mimes'));
        $maxSize = (int) config('arsip.max_file_size_kb', 5120);

        $fileRules = [
            $fileRequired ? 'required' : 'nullable',
            'file',
            "mimes:{$mimes}",
            "max:{$maxSize}",
        ];

        return [
            'nomor_surat' => ['required', 'string', 'max:100'],
            'perihal' => ['required', 'string', 'max:255'],
            'tanggal_surat' => ['required', 'date'],
            'jenis_surat' => ['required', 'string', Rule::in(config('arsip.jenis_surat'))],
            'sifat_surat' => ['required', 'string', Rule::in(config('arsip.sifat_surat'))],
            'keterangan' => ['nullable', 'string', 'max:2000'],
            'file_surat' => $fileRules,
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $maxMb = (int) round(((int) config('arsip.max_file_size_kb', 5120)) / 1024);

        return [
            'nomor_surat.required' => 'Nomor surat wajib diisi.',
            'nomor_surat.max' => 'Nomor surat maksimal 100 karakter.',
            'perihal.required' => 'Perihal surat wajib diisi.',
            'perihal.max' => 'Perihal surat maksimal 255 karakter.',
            'pengirim.required' => 'Pengirim surat wajib diisi.',
            'pengirim.max' => 'Pengirim maksimal 150 karakter.',
            'tujuan.required' => 'Tujuan surat wajib diisi.',
            'tujuan.max' => 'Tujuan maksimal 150 karakter.',
            'tanggal_surat.required' => 'Tanggal surat wajib diisi.',
            'tanggal_surat.date' => 'Format tanggal surat tidak valid.',
            'tanggal_diterima.required' => 'Tanggal diterima wajib diisi.',
            'tanggal_diterima.date' => 'Format tanggal diterima tidak valid.',
            'jenis_surat.required' => 'Jenis surat wajib dipilih.',
            'jenis_surat.in' => 'Jenis surat yang dipilih tidak valid.',
            'sifat_surat.required' => 'Sifat surat wajib dipilih.',
            'sifat_surat.in' => 'Sifat surat harus Biasa, Penting, atau Rahasia.',
            'status.required' => 'Status penanganan surat wajib dipilih.',
            'status.in' => 'Status penanganan surat tidak valid.',
            'file_surat.required' => 'Dokumen surat wajib diunggah.',
            'file_surat.file' => 'Dokumen surat tidak valid.',
            'file_surat.mimes' => 'Format file harus PDF, DOC, DOCX, JPG, JPEG, atau PNG.',
            'file_surat.max' => "Ukuran file maksimal {$maxMb} MB.",
        ];
    }
}
