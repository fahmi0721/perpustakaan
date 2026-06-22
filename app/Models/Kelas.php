<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;
    protected $table = 'kelas';
    protected $fillable = [
                            'nama'
                        ];
    
    public function kelasGroup()
    {
        return $this->hasMany(KelasGroup::class, 'kelas_id', 'id');
    }

    public function buku()
    {
        return $this->hasMany(buku::class, 'kelas_id', 'id');
    }
}
