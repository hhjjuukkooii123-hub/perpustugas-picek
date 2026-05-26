<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BukuUlasanSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. INSERT KATEGORI ──────────────────────────────────────
        DB::table('kategoris')->insert([
            ['nama' => 'Sastra',    'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Novel',     'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Psikologi', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // ── 2. INSERT BUKU ──────────────────────────────────────────
        $buku = [
            [
                'judul'             => 'Animal Farm',
                'genre'             => 'Fiksi',
                'kategori'          => 'Sastra',
                'cover'             => null,
                'deskripsi_singkat' => 'Satir politik tentang revolusi yang berujung tirani.',
                'tagline'           => 'All animals are equal.',
                'isi'               => 'Novel pendek karya George Orwell yang menggambarkan revolusi para binatang di sebuah peternakan.',
                'penulis'           => 'George Orwell',
                'penerbit'          => 'Secker and Warburg',
                'tanggal_terbit'    => '1945-08-17',
                'slug'              => 'animal-farm',
                'is_baru'           => 0,
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            [
                'judul'             => 'Bumi',
                'genre'             => 'Fantasi',
                'kategori'          => 'Novel',
                'cover'             => null,
                'deskripsi_singkat' => 'Petualangan Raib, Seli, dan Ali di dunia paralel.',
                'tagline'           => 'Dunia lain ada di bawah kakimu.',
                'isi'               => 'Seri Bumi karya Tere Liye mengisahkan tiga remaja yang menemukan kemampuan luar biasa.',
                'penulis'           => 'Tere Liye',
                'penerbit'          => 'Gramedia Pustaka Utama',
                'tanggal_terbit'    => '2014-11-01',
                'slug'              => 'bumi',
                'is_baru'           => 0,
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            [
                'judul'             => 'Thinking, Fast and Slow',
                'genre'             => 'Non-Fiksi',
                'kategori'          => 'Psikologi',
                'cover'             => null,
                'deskripsi_singkat' => 'Cara kerja otak dan bias kognitif dalam pengambilan keputusan.',
                'tagline'           => 'Dua sistem berpikir yang mengendalikan hidupmu.',
                'isi'               => 'Daniel Kahneman menjelaskan dua sistem berpikir manusia: cepat dan lambat.',
                'penulis'           => 'Daniel Kahneman',
                'penerbit'          => 'Farrar, Straus and Giroux',
                'tanggal_terbit'    => '2011-10-25',
                'slug'              => 'thinking-fast-and-slow',
                'is_baru'           => 0,
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
        ];

        DB::table('bukus')->insert($buku);

        $bukuIds = DB::table('bukus')->orderBy('id')->pluck('id');

        // ── 3. INSERT ULASAN ────────────────────────────────────────
        DB::table('ulasan')->insert([
            [
                'user_id'    => 4,
                'buku_id'    => $bukuIds[0],
                'rating'     => 4,
                'komentar'   => 'Sebuah satir politik yang mengupas bagaimana kekuasaan bisa merusak idealisme revolusi.',
                'status'     => 'approved',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id'    => 4,
                'buku_id'    => $bukuIds[1],
                'rating'     => 5,
                'komentar'   => 'Petualangan seru menembus dimensi dunia paralel bersama Raib, Seli, dan Ali.',
                'status'     => 'approved',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id'    => 4,
                'buku_id'    => $bukuIds[2],
                'rating'     => 4,
                'komentar'   => 'Panduan memahami cara kerja otak dan menghindari bias kognitif dalam pengambilan keputusan.',
                'status'     => 'approved',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}