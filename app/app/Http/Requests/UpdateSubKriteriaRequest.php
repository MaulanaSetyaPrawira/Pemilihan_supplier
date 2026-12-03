<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSubKriteriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return ($this->user()?->isAdmin() || $this->user()?->isPemilik()) ?? false;
    }

    public function rules(): array
    {
        return [
            'keterangan' => ['required', 'array'],
            'keterangan.*' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'keterangan.*.required' => 'Keterangan skala sub-kriteria tidak boleh kosong.',
            'keterangan.*.max' => 'Keterangan maksimal 255 karakter.',
        ];
    }
}
