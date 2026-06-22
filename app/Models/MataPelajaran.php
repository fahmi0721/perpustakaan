<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    use HasFactory;
    protected $table = 'mapel';
    protected $fillable = [
                            'nama'
                        ];
    
    
    public function buku()
    {
        return $this->hasMany(buku::class, 'mapel_id', 'id');
    }
}
