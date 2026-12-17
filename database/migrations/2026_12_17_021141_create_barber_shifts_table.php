<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barber_shifts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('barber_id')
                ->constrained('barbers')
                ->cascadeOnDelete();

            $table->string('shift_name', 50);
            $table->time('start_time');
            $table->time('end_time');
            $table->date('shift_date');

            $table->timestamps();

            $table->index(['barber_id', 'shift_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barber_shifts');
    }
};
