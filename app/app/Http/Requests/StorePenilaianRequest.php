<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePenilaianRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'jenis_ikan_id' => ['required', 'integer', 'exists:jenis_ikans,id'],
            'periode' => ['required', 'string', 'max:50'],
            'nilai' => ['required', 'array', 'min:1'],
            'nilai.*' => ['required', 'array'],
            'nilai.*.*' => ['required', 'integer', 'between:1,5'],
        ];
    }

    public function messages(): array
    {
        return [
            'jenis_ikan_id.required' => 'Jenis ikan wajib dipilih.',
            'jenis_ikan_id.exists' => 'Jenis ikan tidak ditemukan.',
            'periode.required' => 'Periode penilaian wajib diisi.',
            'nilai.required' => 'Nilai penilaian supplier wajib diisi.',
            'nilai.*.*.required' => 'Seluruh kolom kriteria untuk setiap supplier wajib diisi.',
            'nilai.*.*.integer' => 'Nilai penilaian harus berupa angka 1 sampai 5.',
            'nilai.*.*.between' => 'Nilai penilaian harus berada pada rentang 1 sampai 5.',
        ];
    }
}
