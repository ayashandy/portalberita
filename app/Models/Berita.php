<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    use HasFactory;

    protected $table = 'berita';

    protected $primaryKey = 'id_berita';

    protected $fillable = [
        'judul_berita',
        'sub_judul_berita',
        'isi_berita',
        'gambar_berita',
        'kategori_berita',
        'jumlah_dilihat_berita',
        'id_pengguna',
    ];
}
