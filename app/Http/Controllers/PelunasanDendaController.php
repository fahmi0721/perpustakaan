<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PelunasanDendaService;
use App\Services\PinjamanService;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
class PelunasanDendaController extends Controller
{
    public function index(Request $request)
    {
        if($request->ajax()){
            $data = PelunasanDendaService::get_all_data();
            
            return  Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('nis', function($row){
                    return $row->pinjaman->siswa->nis;
                })
                ->addColumn('judul', function($row){
                    return $row->pinjaman->buku->judul;
                })
                ->addColumn('kode_buku', function($row){
                    return $row->pinjaman->buku->kode_buku;
                })
                ->addColumn('isbn', function($row){
                    return $row->pinjaman->buku->isbn;
                })
                ->addColumn('tgl_bayar', function($row){
                    return Carbon::parse($row->created_at)->format("d M Y");
                })
                ->addColumn('tiket', function($row){
                    return $row->pinjaman->no_tiket;
                })
                ->addColumn('siswa', function($row){
                    return $row->pinjaman->siswa->nama ?? '-';
                })
                ->editColumn('nominal_denda', function($row){
                    return "Rp. ".number_format($row->nominal_denda,0,',','.') ?? "Rp. 0";
                })
                ->editColumn('jumlah_denda', function($row){
                    return "Rp. ".number_format($row->jumlah_denda,0,',','.') ?? "Rp. 0";
                })
                ->addColumn('aksi', function ($row) {
                    $html = '<div class="btn-group btn-group-sm">';
                            $html .= '<button title="Hapus Data" data-bs-toggle="tooltip" class="btn btn-sm btn-danger btn-delete" onclick="hapusData('.$row->id.')"><i class="fa fa-trash"></i></button>';
                    $html .= "</div>";
                return $html;
                
            })
            ->rawColumns(['aksi'])
            
            ->make(true);
        }else{
            return view("page.pelunasan_denda.index");
        }
    }
    public function siswa(Request $request)
    {
        if($request->ajax()){
            $data = PelunasanDendaService::get_all_data()
                    ->whereHas('pinjaman.siswa', function ($query) {
                        $query->where('id', Auth::user()->data_id);
                    });
            
            return  Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('nis', function($row){
                    return $row->pinjaman->siswa->nis;
                })
                ->addColumn('judul', function($row){
                    return $row->pinjaman->buku->judul;
                })
                ->addColumn('kode_buku', function($row){
                    return $row->pinjaman->buku->kode_buku;
                })
                ->addColumn('isbn', function($row){
                    return $row->pinjaman->buku->isbn;
                })
                ->addColumn('tgl_bayar', function($row){
                    return Carbon::parse($row->created_at)->format("d M Y");
                })
                ->addColumn('tiket', function($row){
                    return $row->pinjaman->no_tiket;
                })
                ->addColumn('siswa', function($row){
                    return $row->pinjaman->siswa->nama ?? '-';
                })
                ->editColumn('nominal_denda', function($row){
                    return "Rp. ".number_format($row->nominal_denda,0,',','.') ?? "Rp. 0";
                })
                ->editColumn('jumlah_denda', function($row){
                    return "Rp. ".number_format($row->jumlah_denda,0,',','.') ?? "Rp. 0";
                })
            ->make(true);
        }else{
            return view("page.pelunasan_denda.siswa");
        }
    }


    public function store(Request $request)
    {
        try {
            PelunasanDendaService::Validasi($request);
            $result = PelunasanDendaService::Save($request);
            PinjamanService::UpdatePengembalian($request);
            return response()->json([
                'status' => 'success',
                'messages' => 'Data Pelunasan Denda berhasil dibayar.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'messages' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $result = PelunasanDendaService::Delete($id);
            return response()->json([
                'status' => 'success',
                'messages' => 'Data berhasil dihapus dalam daftar pelunasan denda.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'messages' => $e->getMessage()
            ], 500);
        }
    }


    

}
