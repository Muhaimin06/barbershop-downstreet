<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shop_settings', function (Blueprint $table) {
            $table->id();
            $table->string('shop_name', 120);
            $table->text('address');
            $table->string('phone', 40)->nullable();
            $table->year('open_year')->default(2024);
            $table->string('operating_hours', 100)->default('09.00–21.00 WITA');
            $table->string('shift_1_hours', 60)->default('Pagi – 17.00 WITA');
            $table->string('shift_2_hours', 60)->default('14.00 – 21.00 WITA');
            $table->text('operational_notes')->nullable();
            $table->string('logo_path')->nullable();
            $table->string('transaction_prefix', 20)->default('TRX');
            $table->boolean('allow_discount')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shop_settings');
    }
};