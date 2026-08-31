<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('queue_number')->unique();
            $table->string('customer_name');
            $table->string('phone')->nullable();
            $table->string('payment_method')->default('tunai');
            $table->decimal('total_price', 10, 2);
            $table->enum('status', ['Menunggu', 'Diproses', 'Siap Diambil', 'Selesai'])->default('Menunggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
