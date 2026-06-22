<?php

namespace App\Services;

use App\Models\Pengaturan;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Exception;
use Validator;

class PenggaturanService
{
    
    public static function getPengaturan()
    {
        try {
            $data = Pengaturan::first();
            return $data;
        } catch (QueryException $e) {
            return response()->json([
                'pesan' => 'Terjadi kesalahan database.',
                'error' => $e->getMessage() // Menampilkan detail error
            ], 500);
        }
    }

    public static function Validasi($request){
        // Validasi custom
        $request->merge([
            'max_day_pinjam'   => preg_replace('/[^0-9]/', '', $request->max_day_pinjam),
            'max_count_pinjam' => preg_replace('/[^0-9]/', '', $request->max_count_pinjam),
            'nominal_denda'    => preg_replace('/[^0-9]/', '', $request->nominal_denda),
            'max_day_denda'    => preg_replace('/[^0-9]/', '', $request->max_day_denda),
        ]);
        $request->validate([
            'nama_sistem'  => 'required|string|max:255',
            'nama_sekolah'  => 'required|string|max:255',
            'max_day_pinjam' => 'required|integer|max_digits:11',
            'max_count_pinjam' => 'required|integer|max_digits:11',
            'nominal_denda' => 'required|integer|max_digits:11',
            'max_day_denda' => 'required|integer|max_digits:11'

          
        ], [
            'nama_sistem.required'  => 'Nama Sistem wajib diisi.',
            'nama_sistem.max'       => 'Nama Sistem terlalu panjang, maksimal 255 karakter.',
            'nama_sekolah.required'  => 'Nama Sekolah wajib diisi.',
            'nama_sekolah.max'       => 'Nama Sekolah terlalu panjang, maksimal 255 karakter.',
            'max_day_pinjam.required'  => 'Maksimal Hari Pinjaman wajib diisi.',
            'max_day_pinjam.max'       => 'Maksimal Hari Pinjaman terlalu panjang, maksimal 11 karakter.',
            'max_day_pinjam.integer'       => 'Maksimal Hari Pinjaman hanya dapat diisi dengan angka.',
            'max_count_pinjam.required'  => 'Maksimal Jumlah Pinjaman wajib diisi.',
            'max_count_pinjam.max'       => 'Maksimal Jumlah Pinjaman terlalu panjang, maksimal 11 karakter.',
            'max_count_pinjam.integer'       => 'Maksimal Jumlah Pinjaman hanya dapat diisi dengan angka.',
            'nominal_denda.required'  => 'Nominal Denda Pinjaman wajib diisi.',
            'nominal_denda.max'       => 'Nominal Denda Pinjaman terlalu panjang, maksimal 11 karakter.',
            'nominal_denda.integer'       => 'Nominal Denda Pinjaman hanya dapat diisi dengan angka.',
            'max_day_denda.required'  => 'Maksimal hari Denda Pinjaman wajib diisi.',
            'max_day_denda.max'       => 'Maksimal hari Denda Pinjaman terlalu panjang, maksimal 11 karakter.',
            'max_day_denda.integer'       => 'Maksimal hari Denda Pinjaman hanya dapat diisi dengan angka.'
        ]);
    }

    public static function Save($request)
    {
        return DB::transaction(function () use ($request) {
            $data = array(
                "nama_sistem" => $request->nama_sistem,
                "nama_sekolah" => $request->nama_sekolah,
                "max_day_pinjam" => preg_replace('/[^0-9]/', '', $request->max_day_pinjam),
                "max_count_pinjam" => preg_replace('/[^0-9]/', '', $request->max_count_pinjam),
                "nominal_denda" => preg_replace('/[^0-9]/', '', $request->nominal_denda),
                "max_day_denda" => preg_replace('/[^0-9]/', '', $request->max_day_denda),
            );
            if(Pengaturan::findOrFail(1)->update($data)){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }



    
}
