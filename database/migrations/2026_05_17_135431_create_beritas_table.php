<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('beritas', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('deskripsi_singkat');   // ringkasan pendek
            $table->longText('isi');              // konten lengkap (baru)
            $table->string('gambar')->nullable();
            $table->date('tanggal_publikasi');
            $table->string('sumber')->nullable(); // link sumber (baru)
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('beritas');
    }
};