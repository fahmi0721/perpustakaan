<?php

namespace App\Services;

use App\Models\KategoriBuku;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Exception;
use Validator;

class KategoriBukuService
{
    public static function get_all_data(){
        $data = KategoriBuku::query();
        return $data;
    }

    public static function get_data_by_id($id){
        $data = KategoriBuku::findOrFail($id);
        return $data;
    }

    public static function Validasi($request){
       
        $request->validate([
            'nama'  => 'required|string|max:255',
        ], [
            'nama.required'  => 'Nama Kategori wajib diisi.',
            'nama.max'       => 'Nama Kategori terlalu panjang, maksimal 255 karakter.',
        ]);
    }

    public static function Save($request)
    {
        return DB::transaction(function () use ($request) {
            $data = array(
                "nama" => $request->nama,
            );
            if(KategoriBuku::create($data)){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    public static function Update($request)
    {
        return DB::transaction(function () use ($request) {

            $data = array(
                "nama" => $request->nama,
            );
            if(KategoriBuku::findOrFail($request->id)->update($data)){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    public static function Delete($id)
    {
        return DB::transaction(function () use ($id) {
            if(KategoriBuku::findOrFail($id)->delete()){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    
}
