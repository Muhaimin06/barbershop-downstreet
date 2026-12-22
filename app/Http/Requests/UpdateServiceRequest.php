<?php

namespace App\Http\Requests;

use App\Models\Service;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasRole('owner');
    }

    public function rules(): array
    {
        $service = $this->route('service');
        $serviceId = $service instanceof Service ? $service->id : $service;
        $categoryId = $this->input('service_category_id');

        return [
            'service_category_id' => ['required', 'integer', 'exists:service_categories,id'],
            'name' => [
                'required',
                'string',
                'max:120',
                Rule::unique('services', 'name')
                    ->where(function ($query) use ($categoryId) {
                        if ($categoryId) {
                            $query->where('service_category_id', $categoryId);
                        }
                    })
                    ->ignore($serviceId),
            ],
            'description' => ['nullable', 'string', 'max:500'],
            'price' => ['required', 'numeric', 'min:0'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:240'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'service_category_id.required' => 'Kategori layanan wajib dipilih.',
            'service_category_id.integer' => 'Kategori layanan tidak valid.',
            'service_category_id.exists' => 'Kategori layanan yang dipilih tidak ditemukan.',
            'name.required' => 'Nama layanan wajib diisi.',
            'name.max' => 'Nama layanan maksimal 120 karakter.',
            'name.unique' => 'Nama layanan sudah digunakan oleh layanan lain pada kategori ini.',
            'description.max' => 'Deskripsi layanan maksimal 500 karakter.',
            'price.required' => 'Harga layanan wajib diisi.',
            'price.numeric' => 'Harga layanan harus berupa angka.',
            'price.min' => 'Harga layanan tidak boleh kurang dari 0.',
            'duration_minutes.required' => 'Durasi layanan wajib diisi.',
            'duration_minutes.integer' => 'Durasi layanan harus berupa angka bulat (menit).',
            'duration_minutes.min' => 'Durasi layanan minimal 1 menit.',
            'duration_minutes.max' => 'Durasi layanan maksimal 240 menit.',
            'is_active.boolean' => 'Status aktif layanan tidak valid.',
        ];
    }
}