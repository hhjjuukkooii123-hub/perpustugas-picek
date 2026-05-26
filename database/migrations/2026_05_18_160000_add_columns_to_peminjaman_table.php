<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            // Nomor referensi unik untuk bukti peminjaman
            $table->string('no_referensi')->unique()->nullable()->after('id');
            // Status approval: pending = menunggu petugas, approved = disetujui, rejected = ditolak
            $table->enum('status_approval', ['pending', 'approved', 'rejected'])->default('pending')->after('status');
            // Durasi dalam hari (7 atau 14)
            $table->unsignedTinyInteger('durasi')->default(7)->after('tgl_kembali_jadwal');
        });

        // Tambah kolom stok ke bukus jika belum ada
        if (!Schema::hasColumn('bukus', 'stok')) {
            Schema::table('bukus', function (Blueprint $table) {
                $table->unsignedInteger('stok')->default(1)->after('is_baru');
            });
        }
    }

    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->dropColumn(['no_referensi', 'status_approval', 'durasi']);
        });

        if (Schema::hasColumn('bukus', 'stok')) {
            Schema::table('bukus', function (Blueprint $table) {
                $table->dropColumn('stok');
            });
        }
    }
};