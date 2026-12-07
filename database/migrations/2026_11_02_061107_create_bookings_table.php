<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->foreignId('schedule_id')->constrained()->onDelete('cascade');
    $table->integer('seat_booked');
    $table->decimal('total_price', 12, 2);
    $table->string('status')->default('pending');
    $table->string('payment_method')->nullable(); // Contoh: 'bca_va', 'mandiri_va', 'dana', 'gopay'
    $table->string('payment_code')->nullable();   // Menyimpan Nomor VA atau Token Pembayaran
    $table->string('status')->default('pending'); // 'pending', 'paid', 'cancelled'
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
