<?php

namespace App\Services;

use App\Models\Pinjaman;
use App\Models\Buku;
use App\Models\Pengaturan;
use App\Models\DendaPinjaman;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Exception;
use Validator;
use Carbon\Carbon;

class PinjamanService
{
    public static function get_all_data(){
        $data = Pinjaman::get_all_data()
            ->orderByRaw("CASE WHEN status = 'draft' THEN 0 ELSE 1 END")
            ->orderBy('created_at', 'desc');
        return $data;
    }

    public static function get_data_siswa(){
        $user = Auth::user();
        $data = Pinjaman::get_all_data()->where("siswa_id",$user->data_id);
        return $data;
    }

    public static function get_data_by_id($id){
        $data = Pinjaman::findOrFail($id);
        return $data;
    }

    public static function Validasi($request){
       
        $request->validate([
            'siswa_id'  => 'required',
            'buku_id'  => 'required',
            'tgl_akhir'  => 'required',
        ], [
            'siswa_id.required'  => 'Data Siswa tidak ditemukam.',
            'buku_id.required'  => 'Data buku tidak ditemukam.',
            'tgl_akhir.required'  => 'Tanggal Pengembalian wajib diisi.',
        ]);
        self::validsi_stok($request->buku_id);
        self::validsi_pengaturan_pinjaman($request);
    }

    public static function ValidasiPengembalian($request){
        $request->validate([
            'tgl_kembali'  => 'required',
        ], [
            'tgl_kembali.required'  => 'Tanggal Kembali wajib diisi.',
        ]);
        self::validasi_denda_pengembalian($request->id);
    }

    public static function validasi_denda_pengembalian($pinjaman_id){
        $cek = DendaPinjaman::where("pinjaman_id",$pinjaman_id)->where("status_denda","Denda Berjalan")->count();
        if($cek > 0) { throw new Exception("Buku pinjaman ini dalam masa denda, silahkan bayar dendanya agar buku ini dapat dikembalikan."); }
        return true;
    }

    private static function validsi_pengaturan_pinjaman($request){
        $pengaturan = Pengaturan::first();
        $max_day = $pengaturan->max_day_pinjam;
        $max_jumlah = $pengaturan->max_count_pinjam;
        $jumlahDipinjam = Pinjaman::where("siswa_id",$request->siswa_id)
                    ->where('status', 'open')
                    ->count();
        if($max_jumlah <= $jumlahDipinjam){
            throw new Exception("Jumlah buku yang dipinjam melebihi batas yang telah ditentukan, anda tidak dapat meminjam buku lagi");
        }
        $tgl_awal = date("Y-m-d");
        $durasi = self::get_durasi($tgl_awal,$request->tgl_akhir);
        if($max_day < $durasi){
            throw new Exception("Jumlah hari pinjaman melebihi ketentuan yang ada, jumlah maksimal hari pinjaman adalah : ".$max_day." hari");
        }
    }

    private static function validsi_stok($buku_id){
        $buku = Buku::findOrFail($buku_id);
        $jumlahStok = $buku->jumlah_stok;
        $jumlahDipinjam = Pinjaman::where('buku_id', $buku_id)
            ->where('status', 'open')
            ->count();
        $stokTersedia = $jumlahStok - $jumlahDipinjam;
        if ($stokTersedia <= 0) {
            throw new Exception("Stok buku tidak tersedia");
        }
        return true;
    }

    private static function get_durasi($tgl_awal,$tgl_akhir){
        $tglAwal = Carbon::parse($tgl_awal);
        $tglAkhir = Carbon::parse($tgl_akhir);

        $durasi = $tglAwal->diffInDays($tglAkhir);
        return $durasi;
    }

    private static function generateNoTiket()
    {
        $tanggal = Carbon::now()->format('Ymd');

        $lastPinjaman = Pinjaman::whereDate('created_at', Carbon::today())
            ->orderBy('id', 'desc')
            ->first();

        if ($lastPinjaman) {
            $lastNumber = (int) substr($lastPinjaman->no_tiket, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return 'PJM-' . $tanggal . '-' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }
    
    public static function UpdatePengembalian($request){
        return DB::transaction(function () use ($request) {
            $data_pinjam = self::get_data_by_id($request->id);
            $durasi = self::get_durasi($data_pinjam->tgl_awal,$request->tgl_kembali);
            $data = array(
                "tgl_kembali" => $request->tgl_kembali,
                "durasi_pinjam" => $durasi,
                "status" => "close",
                "updated_at" => Carbon::now(),
            );
            if(Pinjaman::findOrFail($request->id)->update($data)){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    public static function Save($request)
    {
        
        return DB::transaction(function () use ($request) {
            $tgl_awal = date("Y-m-d");
            $durasi = self::get_durasi($tgl_awal,$request->tgl_akhir);
            $tiket = self::generateNoTiket();
            $data = array(
                "no_tiket" => $tiket,
                "siswa_id" => $request->siswa_id,
                "buku_id" => $request->buku_id,
                "tgl_awal" => $tgl_awal,
                "tgl_akhir" => $request->tgl_akhir,
                "durasi_pinjam" => $durasi,
                "status" => "draft",
            );
            if(Pinjaman::create($data)){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    public static function Update($request)
    {
        return DB::transaction(function () use ($request) {

            $data = array(
                "siswa_id" => $request->siswa_id,
                "buku_id" => $request->buku_id,
                "tgl_akhir" => $request->tgl_akhir,
                "updated" => Carbon::now()
            );
            if(Pinjaman::findOrFail($request->id)->update($data)){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    public static function Delete($id)
    {
        return DB::transaction(function () use ($id) {
            if(Pinjaman::findOrFail($id)->delete()){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    public static function Approved($id){
        return DB::transaction(function () use ($id) {

            $data = array(
                "status" => "open",
                "updated_at" => Carbon::now(),
            );
            if(Pinjaman::findOrFail($id)->update($data)){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    public static function UnApproved($id){
        return DB::transaction(function () use ($id) {

            $data = array(
                "status" => "draft",
                "updated_at" => Carbon::now(),
            );
            if(Pinjaman::findOrFail($id)->update($data)){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    
}
