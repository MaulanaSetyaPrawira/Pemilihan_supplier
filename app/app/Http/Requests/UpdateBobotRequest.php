<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBobotRequest extends FormRequest
{
    public function authorize(): bool
    {
        return ($this->user()?->isAdmin() || $this->user()?->isPemilik()) ?? false;
    }

    public function rules(): array
    {
        return [
            'skor' => ['required', 'array', 'min:1'],
            'skor.*' => ['required', 'integer', 'between:1,5'],
        ];
    }

    public function messages(): array
    {
        return [
            'skor.required' => 'Skor kepentingan kriteria wajib diisi.',
            'skor.*.required' => 'Setiap kriteria wajib memiliki skor kepentingan.',
            'skor.*.integer' => 'Skor kepentingan harus berupa bilangan bulat.',
            'skor.*.between' => 'Skor kepentingan harus berada pada skala 1 sampai 5.',
        ];
    }
}
