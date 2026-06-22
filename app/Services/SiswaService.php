<?php

namespace App\Services;

use App\Models\Siswa;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Exception;
use Validator;

class SiswaService
{
    public static function get_all_data(){
        $data = Siswa::get_all_data();
        return $data;
    }

    public static function get_data_by_id($id){
        $data = Siswa::findOrFail($id);
        return $data;
    }

    public static function Validasi($request){
       
        $request->validate([
            'nis'  => 'required',
            'nama'  => 'required|string|max:255',
            'jk'  => 'required',
            'alamat'  => 'required',
            'kelas_group_id'  => 'required',

        ], [
            'nis.required'  => 'Nis wajib diisi.',
            'nama.required'  => 'Nama Kelas wajib diisi.',
            'nama.max'       => 'Nama Kelas terlalu panjang, maksimal 255 karakter.',
            'jk.required'  => 'Jenis Kelamin wajib dipilih.',
            'alamat.required'  => 'Alamat wajib diisi.',
            'kelas_group_id.required'  => 'Kelas Group  wajib dipilih.',

        ]);
    }

    public static function Save($request)
    {
        return DB::transaction(function () use ($request) {
            $data = array(
                "nis" => $request->nis,
                "nama" => $request->nama,
                "jk" => $request->jk,
                "alamat" => $request->alamat,
                "kelas_group_id" => $request->kelas_group_id,
            );
            if(Siswa::create($data)){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    public static function Update($request)
    {
        return DB::transaction(function () use ($request) {

            $data = array(
                "nis" => $request->nis,
                "nama" => $request->nama,
                "jk" => $request->jk,
                "alamat" => $request->alamat,
                "kelas_group_id" => $request->kelas_group_id,
            );
            if(Siswa::findOrFail($request->id)->update($data)){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    public static function Delete($id)
    {
        return DB::transaction(function () use ($id) {
            if(Siswa::findOrFail($id)->delete()){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    
}
