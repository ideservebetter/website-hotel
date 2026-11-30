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
    Schema::create('pembayarans', function (Blueprint $table) {
        $table->id();
        $table->foreignId('reservasi_id')->constrained('reservasis')->onDelete('cascade');
        $table->enum('status_pembayaran', ['belum_bayar', 'berhasil', 'gagal'])->default('belum_bayar');
        $table->date('tanggal_bayar')->nullable();
        $table->string('metode', 30);
        $table->decimal('total_tagihan', 12, 2);
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
