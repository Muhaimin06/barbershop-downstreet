<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopSetting extends Model
{
    protected $fillable = [
        'shop_name',
        'address',
        'phone',
        'open_year',
        'operating_hours',
        'shift_1_hours',
        'shift_2_hours',
        'operational_notes',
        'logo_path',
        'transaction_prefix',
        'allow_discount',
    ];

    protected function casts(): array
    {
        return [
            'open_year' => 'integer',
            'allow_discount' => 'boolean',
        ];
    }
}