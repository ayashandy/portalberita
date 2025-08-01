<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Berita;
use Illuminate\Support\Str;

class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = ['politics', 'fashion', 'sports', 'technology', 'business', 'health'];

        foreach ($kategori as $kategori_berita) {
            for ($i = 1; $i <= 5; $i++) {
                Berita::create([
                    'judul_berita' => "$kategori_berita Judul Berita $i",
                    'sub_judul_berita' => "$kategori_berita Subjudul $i",
                    'isi_berita' => "Ini adalah isi dari berita ke-$i pada kategori $kategori_berita. " . Str::random(100),
                    'gambar_berita' => 'logo.webp',
                    'kategori_berita' => $kategori_berita,
                    'jumlah_dilihat_berita' => rand(0, 100),
                    'id_pengguna' => 1,
                ]);
            }
        }
    }
}
