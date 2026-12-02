<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shifts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->dateTime('waktu_buka');
            $table->dateTime('waktu_tutup')->nullable();
            $table->unsignedBigInteger('modal_awal')->default(0);
            $table->unsignedBigInteger('total_penjualan_tunai')->default(0);
            $table->unsignedBigInteger('total_penjualan_nontunai')->default(0);
            $table->unsignedBigInteger('kas_seharusnya')->default(0);
            $table->unsignedBigInteger('kas_aktual')->nullable();
            $table->bigInteger('selisih')->default(0);
            $table->enum('status', ['buka', 'tutup'])->default('buka');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shifts');
    }
};
