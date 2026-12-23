<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function shifts(): HasMany
    {
        return $this->hasMany(BarberShift::class);
    }

    public function hasOperationalHistory(): bool
    {
        return $this->transactions()->exists() || $this->shifts()->exists();
    }

    public function deactivate(): void
    {
        DB::transaction(function () {
            $this->update(['is_active' => false]);

            if ($this->user) {
                $this->user->update(['is_active' => false]);
            }
        });
    }
}