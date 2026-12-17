<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BarberShift extends Model
{
    protected $fillable = [
        'barber_id',
        'shift_name',
        'start_time',
        'end_time',
        'shift_date',
    ];

    protected function casts(): array
    {
        return [
            'shift_date' => 'date',
        ];
    }

    // Relasi dengan Barber
    public function barber(): BelongsTo
    {
        return $this->belongsTo(Barber::class);
    }
}
