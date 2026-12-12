<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->string('expense_code', 30)->unique();
            $table->string('category', 80); // Operasional, Produk & Alat, Sewa & Utilitas, Gaji & Komisi, Lainnya
            $table->string('title', 150);
            $table->decimal('amount', 12, 2)->default(0);
            $table->date('expense_date');
            $table->string('payment_method', 30)->default('cash');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['expense_date', 'category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};