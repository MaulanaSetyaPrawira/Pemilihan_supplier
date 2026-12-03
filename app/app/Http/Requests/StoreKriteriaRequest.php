<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreKriteriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return ($this->user()?->isAdmin() || $this->user()?->isPemilik()) ?? false;
    }

    public function rules(): array
    {
        return [
            'kode_kriteria' => ['required', 'string', 'max:10', 'unique:kriterias,kode_kriteria'],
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
            'tipe.in' => 'Tipe kriteria harus benefit atau cost.',
            'skor_kepentingan.required' => 'Skor kepentingan wajib diisi.',
            'skor_kepentingan.between' => 'Skor kepentingan harus 1 sampai 5.',
        ];
    }
}
