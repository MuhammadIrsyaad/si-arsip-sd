<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PengumpulanDokumenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $allowedFormats = config('arsip.allowed_mimes', ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png']);

        return [
            'nama_pengumpulan' => ['required', 'string', 'max:200'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_akhir' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'target_mode' => ['required', Rule::in(['semua', 'tertentu'])],
            'guru_ids' => ['required_if:target_mode,tertentu', 'array'],
            'guru_ids.*' => ['integer', Rule::exists('guru', 'id')],

            'persyaratan' => ['required', 'array', 'min:1'],
            'persyaratan.*.id' => ['nullable', 'integer'],
            'persyaratan.*.nama_dokumen' => ['required', 'string', 'max:200'],
            'persyaratan.*.deskripsi' => ['nullable', 'string', 'max:1000'],
            'persyaratan.*.wajib' => ['required', 'boolean'],
            'persyaratan.*.formats' => ['required', 'array', 'min:1'],
            'persyaratan.*.formats.*' => ['string', Rule::in($allowedFormats)],
            'persyaratan.*.maksimal_ukuran' => ['required', 'integer', 'min:100', 'max:20480'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_pengumpulan.required' => 'Nama pengumpulan wajib diisi.',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_akhir.required' => 'Batas akhir pengumpulan wajib diisi.',
            'tanggal_akhir.after_or_equal' => 'Batas akhir harus sama atau setelah tanggal mulai.',
            'guru_ids.required_if' => 'Pilih minimal satu guru target apabila memilih guru tertentu.',
            'persyaratan.required' => 'Minimal harus terdapat 1 persyaratan dokumen.',
            'persyaratan.min' => 'Minimal harus terdapat 1 persyaratan dokumen.',
            'persyaratan.*.nama_dokumen.required' => 'Nama dokumen pada setiap persyaratan wajib diisi.',
            'persyaratan.*.formats.required' => 'Pilih minimal 1 format file yang diperbolehkan.',
            'persyaratan.*.formats.min' => 'Pilih minimal 1 format file yang diperbolehkan.',
            'persyaratan.*.maksimal_ukuran.required' => 'Batas ukuran file wajib dipilih.',
        ];
    }
}
