<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PelunasanDenda extends Model
{
    use HasFactory;
    protected $table = 'pelunasan_denda';
    protected $fillable = [
                            'pinjaman_id',
                            'count_day',
                            'nominal_denda',
                            'jumlah_denda'
                           
                        ];
    
    
    public function pinjaman()
    {
        return $this->belongsTo(Pinjaman::class, 'pinjaman_id', 'id');
    }


    public static function get_all_data()
    {
        return self::with([
            'pinjaman',
            'pinjaman.siswa',
            'pinjaman.buku',
        ]);
    }
}
