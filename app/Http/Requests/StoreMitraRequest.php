<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreMitraRequest extends FormRequest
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
            'nama_perusahaan' => 'required|string|max:100',
            'kontak'   => 'nullable|string|max:50',
            'jenis'       => 'required|in:petani_nira,pengepul,buyer,supplier',
            'tipe'      => 'nullable|in:Ekspor,Lokal',
            'deskripsi' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',

        ];
    }
}
