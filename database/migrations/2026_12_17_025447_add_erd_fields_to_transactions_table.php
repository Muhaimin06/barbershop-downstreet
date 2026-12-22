<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->foreignId('haircut_model_id')
                ->nullable()
                ->after('barber_id')
                ->constrained('haircut_models')
                ->nullOnDelete();

            $table->string('customer_phone', 30)
                ->nullable()
                ->after('customer_name_snapshot');

            $table->foreignId('payment_confirmed_by_user_id')
                ->nullable()
                ->after('user_id')
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('payment_confirmed_at')
                ->nullable()
                ->after('payment_confirmed_by_user_id');
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['haircut_model_id']);
            $table->dropForeign(['payment_confirmed_by_user_id']);

            $table->dropColumn([
                'haircut_model_id',
                'customer_phone',
                'payment_confirmed_by_user_id',
                'payment_confirmed_at',
            ]);
        });
    }
};
