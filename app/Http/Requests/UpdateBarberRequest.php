<?php

namespace App\Http\Requests;

use App\Models\Barber;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBarberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasRole('owner');
    }

    public function rules(): array
    {
        $barber = $this->route('barber');
        $barberId = $barber instanceof Barber ? $barber->id : $barber;
        $userId = $barber instanceof Barber ? $barber->user_id : null;

        return [
            'full_name' => ['required', 'string', 'max:120'],
            'barber_code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('barbers', 'barber_code')->ignore($barberId),
            ],
            'username' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('users', 'username')->ignore($userId),
            ],
            'email' => [
                'required',
                'email',
                'max:120',
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'password' => ['nullable', 'string', 'min:8'],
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
            'barber_code.unique' => 'Kode kapster sudah digunakan kapster lain.',
            'username.required' => 'Username akun kapster wajib diisi.',
            'username.max' => 'Username maksimal 50 karakter.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_).',
            'username.unique' => 'Username sudah digunakan pengguna lain.',
            'email.required' => 'Email akun kapster wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 120 karakter.',
            'email.unique' => 'Email sudah digunakan pengguna lain.',
            'password.min' => 'Password minimal 8 karakter.',
            'phone.max' => 'Nomor telepon maksimal 30 karakter.',
            'address.max' => 'Alamat maksimal 500 karakter.',
            'joined_date.date' => 'Format tanggal bergabung tidak valid.',
            'is_active.boolean' => 'Status aktif tidak valid.',
        ];
    }
}