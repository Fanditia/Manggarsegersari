<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreOutputPekerjaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'tanggal'       => 'required|date|before_or_equal:today',
            'pekerja_id'    => 'required|exists:pekerja,id',
            'hasil_kg'      => 'required|numeric|gt:0|max:99999',
            'catatan_batch' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal.required'    => 'Tanggal kerja wajib diisi.',
            'tanggal.before_or_equal' => 'Tanggal kerja tidak boleh di masa depan.',
            'pekerja_id.required' => 'Nama pekerja wajib dipilih.',
            'pekerja_id.exists'   => 'Pekerja tidak ditemukan.',
            'hasil_kg.required'   => 'Output harian wajib diisi.',
            'hasil_kg.gt'         => 'Output harus lebih dari 0.',
            'hasil_kg.numeric'    => 'Output harus berupa angka.',
            'catatan_batch.max'   => 'Catatan maksimal 255 karakter.',
        ];
    }
}
