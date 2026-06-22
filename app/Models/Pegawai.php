<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    use HasFactory;
    protected $table = 'pegawai';
    protected $fillable = [
                            'nip',
                            'nama',
                            'jk',
                            'alamat',
                            'jabatan',
                        ];
    
    public function kelasGroup()
    {
        return $this->hasMany(KelasGroup::class, 'pegawai_id', 'id');
    }
    
}
