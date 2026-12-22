<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barber extends Model
{
    protected $fillable = [
        'user_id',
        'barber_code',
        'full_name',
        'phone',
        'address',
        'photo',
        'joined_date',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'joined_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    // Relasi dengan User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi dengan Transaction
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    // Relasi dengan BarberShift
    public function shifts(): HasMany
    {
        return $this->hasMany(BarberShift::class);
    }
}
