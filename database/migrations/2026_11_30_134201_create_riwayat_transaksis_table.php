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
    Schema::create('riwayat_transaksis', function (Blueprint $table) {
        $table->id();
        $table->foreignId('pembayaran_id')->constrained('pembayarans')->onDelete('cascade');
        $table->decimal('total_tagihan', 12, 2);
        $table->date('tanggal_cetak');
        $table->boolean('status_trans')->default(true);
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_transaksis');
    }
};
