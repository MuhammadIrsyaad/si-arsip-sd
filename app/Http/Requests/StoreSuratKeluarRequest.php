<?php

namespace App\Http\Requests;

class StoreSuratKeluarRequest extends BaseSuratRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return array_merge($this->sharedRules(true), [
            'tujuan' => ['required', 'string', 'max:150'],
        ]);
    }
}
