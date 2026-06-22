<?php

namespace App\Services;

use App\Models\MataPelajaran;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Exception;
use Validator;

class MataPelajaranService
{
    public static function get_all_data(){
        $data = MataPelajaran::query();
        return $data;
    }

    public static function get_data_by_id($id){
        $data = MataPelajaran::findOrFail($id);
        return $data;
    }

    public static function Validasi($request){
       
        $request->validate([
            'nama'  => 'required|string|max:255',
        ], [
            'nama.required'  => 'Nama Mata Pelajaran wajib diisi.',
            'nama.max'       => 'Nama Mata Pelajaran terlalu panjang, maksimal 255 karakter.',
        ]);
    }

    public static function Save($request)
    {
        return DB::transaction(function () use ($request) {
            $data = array(
                "nama" => $request->nama,
            );
            if(MataPelajaran::create($data)){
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
            if(MataPelajaran::findOrFail($request->id)->update($data)){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    public static function Delete($id)
    {
        return DB::transaction(function () use ($id) {
            if(MataPelajaran::findOrFail($id)->delete()){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    
}
