<?php

namespace App\Policies;

use App\Models\Transaction;
use App\Models\User;

class TransactionPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if (! $user->is_active) {
            return false;
        }

        if ($user->hasRole('owner') || $user->hasRole('admin')) {
            return true;
        }

        return null;
    }

    /**
     * Riwayat semua transaksi hanya untuk owner/admin; kapster memakai transaksi miliknya.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole('owner') || $user->hasRole('admin');
    }

    /**
     * Kapster hanya boleh melihat detail/struk transaksi miliknya sendiri.
     */
    public function view(User $user, Transaction $transaction): bool
    {
        return $this->ownsTransaction($user, $transaction);
    }

    /**
     * Kapster, owner, dan admin yang aktif boleh membuat transaksi baru.
     */
    public function create(User $user): bool
    {
        return $user->hasRole('kapster')
            || $user->hasRole('owner')
            || $user->hasRole('admin');
    }

    /**
     * Ubah data transaksi hanya untuk owner/admin (ditangani di before()).
     */
    public function update(User $user, Transaction $transaction): bool
    {
        return false;
    }

    /**
     * Hapus transaksi hanya untuk owner/admin (ditangani di before()).
     */
    public function delete(User $user, Transaction $transaction): bool
    {
        return false;
    }

    public function restore(User $user, Transaction $transaction): bool
    {
        return false;
    }

    public function forceDelete(User $user, Transaction $transaction): bool
    {
        return false;
    }

    /**
     * Sesuaikan kolom relasi jika tabel transactions memakai user_id atau barber_id.
     */
    private function ownsTransaction(User $user, Transaction $transaction): bool
    {
        if (isset($transaction->user_id) && (int) $transaction->user_id === (int) $user->id) {
            return true;
        }

        if (isset($transaction->barber_id) && isset($user->barber_id) && (int) $transaction->barber_id === (int) $user->barber_id) {
            return true;
        }

        return false;
    }
}