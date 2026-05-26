<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');

            $table->foreignId('buku_id')
                  ->constrained('bukus')
                  ->onDelete('cascade');

            $table->foreignId('petugas_id')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null');

            // Data peminjam
            $table->string('nama');
            $table->string('email');
            $table->string('telepon')->nullable();

            // Peminjaman
            $table->date('tgl_pinjam');
            $table->integer('durasi')->default(7);

            $table->date('tgl_kembali_jadwal');
            $table->date('tgl_kembali_aktual')->nullable();

            // Pembayaran / metode
            $table->string('metode')->nullable();
            $table->string('no_referensi')->nullable();

            // Status
            $table->enum('status', [
                'dipinjam',
                'dikembalikan',
                'terlambat'
            ])->default('dipinjam');

            // Tambahan
            $table->string('kondisi')->nullable();

            $table->boolean('blocked')->default(false);
            $table->text('block_reason')->nullable();

            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('peminjaman');
    }
};