<?php

namespace App\Services;

use App\Models\Rak;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Exception;
use Validator;

class RakService
{
    public static function get_all_data(){
        $data = Rak::query();
        return $data;
    }

    public static function get_data_by_id($id){
        $data = Rak::findOrFail($id);
        return $data;
    }

    public static function Validasi($request){
       
        $request->validate([
            'kode'  => 'required|string|max:255',
            'nama'  => 'required|string|max:255',
        ], [
            'kode.required'  => 'Kode Rak wajib diisi.',
            'kode.max'       => 'Kode Rak terlalu panjang, maksimal 255 karakter.',
            'nama.required'  => 'Nama Rak wajib diisi.',
            'nama.max'       => 'Nama Rak terlalu panjang, maksimal 255 karakter.',
        ]);
    }

    public static function Save($request)
    {
        return DB::transaction(function () use ($request) {
            $data = array(
                "kode" => $request->kode,
                "nama" => $request->nama,
            );
            if(Rak::create($data)){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    public static function Update($request)
    {
        return DB::transaction(function () use ($request) {

            $data = array(
                "kode" => $request->kode,
                "nama" => $request->nama,
            );
            if(Rak::findOrFail($request->id)->update($data)){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    public static function Delete($id)
    {
        return DB::transaction(function () use ($id) {
            if(Rak::findOrFail($id)->delete()){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    
}
