<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    use HasFactory;
    protected $table = 'pengaturan';
    protected $fillable = [
                            'nama_sistem',
                            'nama_sekolah',
                            'max_day_pinjam',
                            'max_count_pinjam',
                            'max_day_denda',
                            'nominal_denda',
                        ];
    
    
}
