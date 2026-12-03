<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateKriteriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return ($this->user()?->isAdmin() || $this->user()?->isPemilik()) ?? false;
    }

    public function rules(): array
    {
        $kriteria = $this->route('kriteria');
        $id = is_object($kriteria) ? $kriteria->id : $kriteria;

        return [
            'kode_kriteria' => ['required', 'string', 'max:10', Rule::unique('kriterias', 'kode_kriteria')->ignore($id)],
            'nama_kriteria' => ['required', 'string', 'max:120'],
            'tipe' => ['required', 'in:benefit,cost'],
            'skor_kepentingan' => ['required', 'integer', 'between:1,5'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode_kriteria.required' => 'Kode kriteria wajib diisi.',
            'kode_kriteria.unique' => 'Kode kriteria sudah dipakai.',
            'nama_kriteria.required' => 'Nama kriteria wajib diisi.',
            'tipe.required' => 'Tipe kriteria wajib dipilih.',
            'skor_kepentingan.between' => 'Skor kepentingan harus 1 sampai 5.',
        ];
    }
}
