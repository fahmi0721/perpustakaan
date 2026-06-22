<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DendaPinjaman extends Model
{
    use HasFactory;
    protected $table = 'view_denda_pinjaman';
    protected $fillable = [
                            'pinjaman_id',
                            'no_tiket',
                            'tgl_awal',
                            'tgl_akhir',
                            'jumlah_hari_denda',
                            'nominal_denda',
                            'total_denda',
                            'status_denda'
                        ];
    
    
    
}
