<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;
    protected $table = 'siswa';
    protected $fillable = [
        'nis',
        'nama',
        'jk',
        'alamat',
        'kelas_group_id',
    ];
    
    public function kelas_group()
    {
        return $this->belongsTo(KelasGroup::class, 'kelas_group_id', 'id');
    }


    public static function get_all_data()
    {
        return self::with([
            'kelas_group',
            'kelas_group.kelas',
            'kelas_group.pegawai',
        ]);
    }
    
    
}
