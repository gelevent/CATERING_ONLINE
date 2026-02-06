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
        Schema::create('pemesanans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pelanggan')->constrained('pelanggans')->onDelete('cascade');
            $table->foreignId('id_jenis_pembayaran')->constrained('jenis_pembayarans')->onDelete('cascade');
            $table->foreignId('id_detail_jenis_pembayaran')->constrained('detail_jenis_pembayarans')->onDelete('cascade');
            $table->date('tanggal_pemesanan');
            $table->integer('total_harga');
            $table->enum('status_pembayaran', ['pending', 'paid', 'rejected'])->default('pending');
            $table->string('payment_proof')->nullable(); // Path file bukti transfer
            $table->text('catatan_pelanggan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemesanans');
    }
};