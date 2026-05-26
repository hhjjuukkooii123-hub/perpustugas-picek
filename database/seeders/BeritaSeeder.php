<?php

namespace Database\Seeders;

use App\Models\Berita;
use Illuminate\Database\Seeder;

class BeritaSeeder extends Seeder
{
    public function run()
    {
       Berita::create([
    'judul' => 'Anak Papua Sambut Buku Subsidi',
    'deskripsi_singkat' => 'Program subsidi buku menyentuh daerah terpencil di Papua.',
    'isi' => 'Isi lengkap berita... (bisa panjang)',
    'gambar' => null,
    'tanggal_publikasi' => '2026-04-10',
    'sumber' => 'https://www.contoh.com/berita1',
]);
// ... lainnya
       Berita::create([
    'judul' => 'Anak Papua Sambut Buku Subsidi',
    'deskripsi_singkat' => 'Program subsidi buku menyentuh daerah terpencil di Papua.',
    'isi' => 'Isi lengkap berita... (bisa panjang)',
    'gambar' => null,
    'tanggal_publikasi' => '2026-04-10',
    'sumber' => 'https://www.contoh.com/berita1',
]);
// ... lainnya
      Berita::create([
    'judul' => 'Anak Papua Sambut Buku Subsidi',
    'deskripsi_singkat' => 'Program subsidi buku menyentuh daerah terpencil di Papua.',
    'isi' => 'Isi lengkap berita... (bisa panjang)',
    'gambar' => null,
    'tanggal_publikasi' => '2026-04-10',
    'sumber' => 'https://www.kompas.id/artikel/pembaca-buku-digital-meningkat-siapa-saja-merekahttps://www.kompas.id/artikel/pembaca-buku-digital-meningkat-siapa-saja-mereka',
]);
// ... lainnya
    }
}