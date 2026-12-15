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
    Schema::create('pelanggans', function (Blueprint $table) {
        $table->id('id_pelanggan');          // Primary Key
        $table->string('nik', 20)->unique(); // Nomor Induk Kependudukan
        $table->string('nama_pelanggan', 100);
        $table->string('alamat', 255);
        $table->string('no_telepon', 20);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelanggans');
    }
};
