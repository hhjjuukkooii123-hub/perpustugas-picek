<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('notifikasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('type')->nullable();              // peminjaman, pengembalian, dll
            $table->string('title')->nullable();
            $table->text('message')->nullable();
            $table->json('data')->nullable();                // JSON untuk data tambahan
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();                            // created_at, updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('notifikasis');
    }
};