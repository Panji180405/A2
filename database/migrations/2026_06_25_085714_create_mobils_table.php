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
    Schema::create('mobils', function (Blueprint $table) {
        $table->id('id_mobil');          // Primary Key
        $table->string('nama_mobil', 100);
        $table->string('merek', 50);
        $table->string('plat_nomor', 20)->unique();
        $table->integer('harga_sewa');
        $table->enum('status', ['tersedia', 'disewa'])->default('tersedia');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mobils');
    }
};
