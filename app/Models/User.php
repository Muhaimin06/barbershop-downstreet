<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'role_id',
        'name',
        'email',
        'username',
        'password',
        'avatar',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Relasi dengan Role
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    // Relasi dengan Barber
    public function barber(): HasOne
    {
        return $this->hasOne(Barber::class);
    }

    // Relasi dengan Activity Log
    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    // Relasi dengan Transaction Correction
    public function transactionCorrections(): HasMany
    {
        return $this->hasMany(
            TransactionCorrection::class,
            'corrected_by_user_id'
        );
    }

    // Relasi dengan transaksi yang dibuat pengguna
    public function createdTransactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'user_id');
    }

    // Relasi dengan transaksi yang dikonfirmasi pengguna
    public function confirmedTransactions(): HasMany
    {
        return $this->hasMany(
            Transaction::class,
            'payment_confirmed_by_user_id'
        );
    }

    // Memeriksa role pengguna
    public function hasRole(string ...$roles): bool
    {
        $currentRole = $this->role?->name;

        return $currentRole !== null
            && in_array($currentRole, $roles, true);
    }

    // Memeriksa hak akses admin
    public function hasAdminPermission(string $permission): bool
    {
        if ($this->hasRole('owner')) {
            return true;
        }

        if ($this->hasRole('admin')) {
            $permissions = $this->role?->permissions ?? [];

            return in_array($permission, $permissions, true);
        }

        return false;
    }
}
