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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pemesan', 100);
            $table->string('no_hp', 20);
            $table->foreignId('catalog_id')->nullable()->constrained('catalogs')->onDelete('set null');
            $table->text('pesanan')->nullable();
            $table->text('request')->nullable();
            $table->text('ucapan')->nullable();
            $table->date('tanggal_pengambilan');
            $table->time('waktu_pengambilan')->nullable();
            $table->enum('metode_pengambilan', ['COD', 'Self Pickup', 'Gojek', 'Grab'])->default('COD');
            $table->string('nama_penerima', 100)->nullable();
            $table->string('no_hp_penerima', 20)->nullable();
            $table->text('alamat_gosend')->nullable();
            $table->time('jam_gosend')->nullable();
            $table->enum('status', ['pending', 'confirmed', 'processing', 'ready', 'completed', 'cancelled'])->default('pending');
            $table->float('total_harga', 12, 2)->nullable();
            $table->text('catatan_admin')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
