<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBarberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasRole('owner');
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:120'],
            'barber_code' => ['required', 'string', 'max:30', 'unique:barbers,barber_code'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'joined_date' => ['nullable', 'date'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'Nama lengkap kapster wajib diisi.',
            'full_name.max' => 'Nama lengkap kapster maksimal 120 karakter.',
            'barber_code.required' => 'Kode kapster wajib diisi.',
            'barber_code.max' => 'Kode kapster maksimal 30 karakter.',
            'barber_code.unique' => 'Kode kapster sudah digunakan.',
            'username.required' => 'Username akun kapster wajib diisi.',
            'username.max' => 'Username maksimal 50 karakter.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_).',
            'username.unique' => 'Username sudah terdaftar.',
            'email.required' => 'Email akun kapster wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 120 karakter.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'phone.max' => 'Nomor telepon maksimal 30 karakter.',
            'address.max' => 'Alamat maksimal 500 karakter.',
            'joined_date.date' => 'Format tanggal bergabung tidak valid.',
            'is_active.boolean' => 'Status aktif tidak valid.',
        ];
    }
}