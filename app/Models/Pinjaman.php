<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pinjaman extends Model
{
    use HasFactory;
    protected $table = 'Pinjaman';
    protected $fillable = [
                            'no_tiket',
                            'siswa_id',
                            'buku_id',
                            'tgl_awal',
                            'tgl_akhir',
                            'tgl_kembali',
                            'durasi_pinjam',
                            'status'
                        ];
    
    
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id', 'id');
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'buku_id', 'id');
    }

    public function denda()
    {
        return $this->belongsTo(DendaPinjaman::class, 'id', 'pinjaman_id');
    }

    public static function get_all_data()
    {
        return self::with([
            'siswa',
            'buku',
            'denda',
        ]);
    }
}
