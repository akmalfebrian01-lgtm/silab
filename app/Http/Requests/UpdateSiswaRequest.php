<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSiswaRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'nis' => ['required', 'string', 'max:255', 'unique:siswas,nis,' . $this->siswa->id],
            'nama' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:siswas,username,' . $this->siswa->id],
            'password' => ['nullable', 'string', 'min:6'],
            'gender' => ['required', 'in:Laki-laki,Perempuan'],
            // Kelas lama yang belum ada di Data Kelas boleh dipertahankan
            'kelas' => ['required', 'string', $this->kelas === $this->siswa->kelas ? 'max:255' : 'exists:kelas,nama_kelas'],
            'telepon' => ['required', 'string', 'max:20'],
            'foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ];
    }
}
