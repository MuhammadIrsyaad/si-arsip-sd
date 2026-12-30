<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateSuratMasukRequest extends BaseSuratRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return array_merge($this->sharedRules(false), [
            'pengirim' => ['required', 'string', 'max:150'],
            'tanggal_diterima' => ['required', 'date'],
            'status' => ['required', 'string', Rule::in(config('arsip.status_surat_masuk'))],
        ]);
    }
}
