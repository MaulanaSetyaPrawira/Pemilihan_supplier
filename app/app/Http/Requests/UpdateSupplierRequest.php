<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSupplierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $supplier = $this->route('supplier');
        $supplierId = is_object($supplier) ? $supplier->id : $supplier;

        return [
            'kode_supplier' => ['required', 'string', 'max:10', Rule::unique('suppliers', 'kode_supplier')->ignore($supplierId)],
            'nama_supplier' => ['required', 'string', 'max:120'],
            'alamat' => ['required', 'string', 'max:255'],
            'no_telepon' => ['required', 'string', 'max:30'],
            'status' => ['required', 'in:aktif,nonaktif'],
            'jenis_ikan_ids' => ['required', 'array', 'min:1'],
            'jenis_ikan_ids.*' => ['integer', 'exists:jenis_ikans,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode_supplier.required' => 'Kode supplier wajib diisi.',
            'kode_supplier.max' => 'Kode supplier maksimal 10 karakter.',
            'kode_supplier.unique' => 'Kode supplier sudah dipakai.',
            'nama_supplier.required' => 'Nama supplier wajib diisi.',
            'alamat.required' => 'Alamat gudang wajib diisi.',
            'no_telepon.required' => 'Nomor telepon wajib diisi.',
            'status.required' => 'Status supplier wajib dipilih.',
            'status.in' => 'Status supplier harus aktif atau nonaktif.',
            'jenis_ikan_ids.required' => 'Pilih minimal satu jenis ikan yang disediakan.',
            'jenis_ikan_ids.min' => 'Pilih minimal satu jenis ikan yang disediakan.',
        ];
    }
}
