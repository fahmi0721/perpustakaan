<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KelasGroup extends Model
{
    use HasFactory;
    protected $table = 'kelas_group';
    protected $fillable = [
                            'kelas_id',
                            'pegawai_id',
                            'nama'
                        ];
    
    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'pegawai_id', 'id');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id', 'id');
    }

    public static function get_all_data()
    {
        return self::with(['pegawai', 'kelas']);
    }

    public function siswa()
    {
        return $this->hasMany(Siswa::class, 'kelas_group_id', 'id');
    }
    
    
}
