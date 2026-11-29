<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateGuruRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'no_induk' => 'required|string|max:255|unique:guru,no_induk,' . $this->route('guru')->id,
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:guru,username,' . $this->route('guru')->id,
            'password' => 'nullable|string|min:6',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'status' => 'required|in:PNS,Honorer,Kontrak',
            'telepon' => 'required|string|max:20',
            'alamat' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }
}
