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
    Schema::create('penyewans', function (Blueprint $table) {
        $table->id('id_penyewan');
        $table->foreignId('id_pelanggan')->nullable()->constrained('pelanggans', 'id_pelanggan')->onDelete('set null');
        $table->foreignId('id_mobil')->nullable()->constrained('mobils', 'id_mobil')->onDelete('set null');
        $table->date('tanggal_sewa');
        $table->date('tanggal_kembali');
        $table->integer('total_harga');
        $table->enum('status_transaksi', ['proses', 'selesai'])->default('proses');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penyewans');
    }
};
