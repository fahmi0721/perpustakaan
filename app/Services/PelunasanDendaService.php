<?php

namespace App\Services;

use App\Models\PelunasanDenda;
use App\Services\PinjamanService;
// use App\Models\Pengaturan;
// use App\Models\DendaPinjaman;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Exception;
use Validator;
use Carbon\Carbon;

class PelunasanDendaService
{
    public static function get_all_data(){
        $data = PelunasanDenda::get_all_data();
        return $data;
    }

    public static function Validasi($request){
       
        $request->validate([
            'id'  => 'required',
            'tgl_kembali'  => 'required',
        ], [
            'id.required'  => 'Data Pinjaman tidak ditemukam.',
            'tgl_kembali.required'  => 'Tanggal Pengembalian tidak ditemukan.',
        ]);
        
    }

    private static function get_durasi($tgl_awal,$tgl_akhir){
        $tglAwal = Carbon::parse($tgl_awal);
        $tglAkhir = Carbon::parse($tgl_akhir);

        $durasi = $tglAwal->diffInDays($tglAkhir);
        return $durasi;
    }
    
    

    public static function Save($request)
    {
        
        return DB::transaction(function () use ($request) {
            $data_pinjaman = PinjamanService::get_data_by_id($request->id);
            $count_day = self::get_durasi($data_pinjaman->tgl_akhir,$request->tgl_kembali);
            $data = array(
                "pinjaman_id" => $request->id,
                "count_day" => $count_day,
                "nominal_denda" => $data_pinjaman->denda->nominal_denda,
                "jumlah_denda" => $data_pinjaman->denda->total_denda,
            );
            if(PelunasanDenda::create($data)){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    public static function Delete($id)
    {
        return DB::transaction(function () use ($id) {
            if(PelunasanDenda::findOrFail($id)->delete()){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    
}
