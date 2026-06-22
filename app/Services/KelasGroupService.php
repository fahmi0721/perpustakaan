<?php

namespace App\Services;

use App\Models\KelasGroup;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Exception;
use Validator;

class KelasGroupService
{
    public static function get_all_data(){
        $data = KelasGroup::get_all_data();
        return $data;
    }

    public static function get_data_by_id($id){
        $data = KelasGroup::findOrFail($id);
        return $data;
    }

    public static function Validasi($request){
       
        $request->validate([
            'kelas_id'  => 'required',
            'pegawai_id'  => 'required',
            'nama'  => 'required|string|max:255',
        ], [
            'kelas_id.required'  => 'Kelas wajib dipilih.',
            'pegawai_id.required'  => 'Wali Kelas wajib dipilih.',
            'nama.required'  => 'Nama Kelas wajib diisi.',
            'nama.max'       => 'Nama Kelas terlalu panjang, maksimal 255 karakter.',
        ]);
    }

    public static function Save($request)
    {
        return DB::transaction(function () use ($request) {
            $data = array(
                "kelas_id" => $request->kelas_id,
                "pegawai_id" => $request->pegawai_id,
                "nama" => $request->nama,
            );
            if(KelasGroup::create($data)){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    public static function Update($request)
    {
        return DB::transaction(function () use ($request) {

            $data = array(
                "kelas_id" => $request->kelas_id,
                "pegawai_id" => $request->pegawai_id,
                "nama" => $request->nama,
            );
            if(KelasGroup::findOrFail($request->id)->update($data)){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    public static function Delete($id)
    {
        return DB::transaction(function () use ($id) {
            if(KelasGroup::findOrFail($id)->delete()){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    
}
