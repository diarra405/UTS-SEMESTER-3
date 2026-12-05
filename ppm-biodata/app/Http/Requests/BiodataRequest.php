<?php

namespace App\Http\Requests;

use App\Models\Biodata;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BiodataRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses sudah dijaga middleware auth
    }

    public function rules(): array
    {
        return [
            'nim'           => ['required', 'string', 'max:20', Rule::unique('biodatas', 'nim')->ignore($this->route('biodata'))],
            'nama_lengkap'  => ['required', 'string', 'max:100'],
            'program_studi' => ['required', Rule::in(array_keys(Biodata::PRODI))],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tanggal_lahir' => ['required', 'date', 'before:today'],
            'no_hp'         => ['required', 'regex:/^[0-9]+$/', 'min:9', 'max:15'],
            'alamat'        => ['required', 'string'],
            'foto'          => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'], // maks 2MB
        ];
    }

    public function messages(): array
    {
        return [
            'required'             => ':attribute wajib diisi.',
            'nim.unique'           => 'NIM sudah terdaftar.',
            'nim.max'              => 'NIM maksimal :max karakter.',
            'nama_lengkap.max'     => 'Nama lengkap maksimal :max karakter.',
            'in'                   => ':attribute tidak valid.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'no_hp.regex'          => 'Nomor HP hanya boleh berisi angka.',
            'no_hp.min'            => 'Nomor HP minimal :min digit.',
            'no_hp.max'            => 'Nomor HP maksimal :max digit.',
            'foto.mimes'           => 'Foto harus berformat jpg, jpeg, atau png.',
            'foto.max'             => 'Ukuran foto maksimal 2 MB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nim' => 'NIM', 'nama_lengkap' => 'Nama lengkap', 'program_studi' => 'Program studi',
            'jenis_kelamin' => 'Jenis kelamin', 'tanggal_lahir' => 'Tanggal lahir',
            'no_hp' => 'Nomor HP', 'alamat' => 'Alamat', 'foto' => 'Foto profil',
        ];
    }
}
