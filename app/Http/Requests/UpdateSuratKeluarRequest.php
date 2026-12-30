<?php

namespace App\Http\Requests;

class UpdateSuratKeluarRequest extends BaseSuratRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return array_merge($this->sharedRules(false), [
            'tujuan' => ['required', 'string', 'max:150'],
        ]);
    }
}
