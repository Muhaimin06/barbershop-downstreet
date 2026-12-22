<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    protected $fillable = [
        'transaction_code',
        'customer_id',
        'customer_name_snapshot',
        'customer_phone',
        'barber_id',
        'haircut_model_id',
        'user_id',
        'subtotal',
        'discount',
        'total',
        'payment_method',
        'payment_amount',
        'change_amount',
        'status',
        'payment_confirmed_by_user_id',
        'payment_confirmed_at',
        'notes',
        'transacted_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'discount' => 'decimal:2',
            'total' => 'decimal:2',
            'payment_amount' => 'decimal:2',
            'change_amount' => 'decimal:2',
            'transacted_at' => 'datetime',
            'payment_confirmed_at' => 'datetime',
        ];
    }

    // Relasi ke Barber
    public function barber(): BelongsTo
    {
        return $this->belongsTo(Barber::class);
    }

    // Relasi ke User yang membuat transaksi
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Customer
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    // Relasi ke Detail Transaksi
    public function details(): HasMany
    {
        return $this->hasMany(TransactionDetail::class);
    }

    // Relasi ke Koreksi Transaksi
    public function corrections(): HasMany
    {
        return $this->hasMany(TransactionCorrection::class);
    }

    // Relasi ke Model Potongan Rambut
    public function haircutModel(): BelongsTo
    {
        return $this->belongsTo(HaircutModel::class);
    }

    // Relasi ke User yang mengonfirmasi pembayaran
    public function paymentConfirmedBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'payment_confirmed_by_user_id'
        );
    }

    // Nama pelanggan untuk ditampilkan
    public function getCustomerDisplayNameAttribute(): string
    {
        return $this->customer_name_snapshot ?: 'Tanpa Nama';
    }
}
