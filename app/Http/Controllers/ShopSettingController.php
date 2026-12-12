<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\ShopSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ShopSettingController extends Controller
{
    public function edit(): View
    {
        $setting = ShopSetting::first();

        return view('settings.edit', [
            'setting' => $setting,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'shop_name' => ['required', 'string', 'max:150'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'operational_hours' => ['nullable', 'string', 'max:120'],
            'transaction_prefix' => ['required', 'string', 'max:15', 'alpha_num'],
            'allow_discount' => ['nullable', 'boolean'],
            'receipt_footer' => ['nullable', 'string', 'max:500'],
        ], [
            'shop_name.required' => 'Nama barbershop wajib diisi.',
            'transaction_prefix.required' => 'Prefix kode transaksi wajib diisi.',
            'transaction_prefix.alpha_num' => 'Prefix transaksi hanya boleh berisi huruf dan angka.',
        ]);

        $prefix = strtoupper(trim($validated['transaction_prefix'])) ?: 'TRX';
        $allowDiscount = $request->boolean('allow_discount', false);

        DB::transaction(function () use ($validated, $prefix, $allowDiscount, $request) {
            $setting = ShopSetting::first();

            $payload = [
                'shop_name' => trim($validated['shop_name']),
                'address' => isset($validated['address']) ? trim($validated['address']) : null,
                'phone' => isset($validated['phone']) ? trim($validated['phone']) : null,
                'operational_hours' => isset($validated['operational_hours']) ? trim($validated['operational_hours']) : null,
                'transaction_prefix' => $prefix,
                'allow_discount' => $allowDiscount,
                'receipt_footer' => isset($validated['receipt_footer']) ? trim($validated['receipt_footer']) : null,
            ];

            if ($setting) {
                $setting->update($payload);
            } else {
                $setting = ShopSetting::create($payload);
            }

            ActivityLog::record(
                'shop_setting.updated',
                "Pengaturan barbershop ({$setting->shop_name}, prefix: {$prefix}) diperbarui.",
                $setting,
                $request->user()?->id,
                $request->ip()
            );
        });

        return redirect()
            ->route('settings.edit')
            ->with('success', 'Pengaturan barbershop berhasil disimpan.');
    }
}