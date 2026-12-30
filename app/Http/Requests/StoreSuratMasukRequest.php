<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class StoreSuratMasukRequest extends BaseSuratRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return array_merge($this->sharedRules(true), [
            'pengirim' => ['required', 'string', 'max:150'],
            'tanggal_diterima' => ['required', 'date'],
            'status' => ['required', 'string', Rule::in(config('arsip.status_surat_masuk'))],
        ]);
    }
}
