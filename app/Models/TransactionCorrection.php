<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionCorrection extends Model
{
    protected $fillable = [
        'transaction_id',
        'corrected_by_user_id',
        'reason',
        'old_total',
        'new_total',
    ];

    protected function casts(): array
    {
        return [
            'old_total' => 'decimal:2',
            'new_total' => 'decimal:2',
        ];
    }

    // Relasi dengan Transaction
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    // Relasi dengan User yang melakukan koreksi
    public function correctedBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'corrected_by_user_id'
        );
    }
}
