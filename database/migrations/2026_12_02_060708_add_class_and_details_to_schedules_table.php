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
        Schema::table('schedules', function (Blueprint $table) {
            $table->string('train_class')->default('Eksekutif'); // Eksekutif, Bisnis, Ekonomi
        $table->string('sub_class')->default('A'); // A, H, C, dll.
        $table->decimal('adult_price', 10, 2)->default(0);
        $table->decimal('infant_price', 10, 2)->default(0); // Tarif bayi (biasanya 0 atau kecil)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            //
        });
    }
};
