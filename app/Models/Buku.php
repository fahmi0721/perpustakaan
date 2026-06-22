<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;
    protected $table = 'buku';
    protected $fillable = [
        'kode',
        'isbn',
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'kategori_id',
        'mapel_id',
        'kelas_id',
        'rak_id',
        'jumlah_stok',
        'deskripsi',
        'cover'
    ];
    
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id', 'id');
    }

    public function mapel()
    {
        return $this->belongsTo(MataPelajaran::class, 'mapel_id', 'id');
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriBuku::class, 'kategori_id', 'id');
    }
    public function stok_buku()
    {
        return $this->belongsTo(StokBuku::class, 'id', 'id');
    }

    public function rak()
    {
        return $this->belongsTo(Rak::class, 'rak_id', 'id');
    }


     public static function get_all_data()
    {
        return self::with([
            'kelas',
            'mapel',
            'kategori',
            'rak',
            'stok_buku',
        ]);
    }
    
    
}
