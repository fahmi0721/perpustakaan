<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PinjamanService;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
class PinjamanController extends Controller
{
    public function index(Request $request)
    {
        if($request->ajax()){
            $data = PinjamanService::get_all_data();
            
            return  Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('cover', function($row){
                    $cover = empty($row->buku->cover) ? "<img class='img-responsive' style='max-width:80px' src='/uploads/default_book.jpg'>" : "<img class='img-responsive' style='max-width:80px' src='/uploads/images/".$row->buku->cover."'>";
                    return $cover;
                })
                ->editColumn("tgl_awal", function($row){
                     return $row->tgl_awal
                    ? Carbon::parse($row->tgl_awal)->translatedFormat('d F Y')
                    : '-';
                })
                ->editColumn("tgl_akhir", function($row){
                     return $row->tgl_akhir
                    ? Carbon::parse($row->tgl_akhir)->translatedFormat('d F Y')
                    : '-';
                })
                ->editColumn("tgl_kembali", function($row){
                     return $row->tgl_kembali
                    ? Carbon::parse($row->tgl_kembali)->translatedFormat('d F Y')
                    : '-';
                })
                ->addColumn('judul', function($row){
                    return $row->buku->judul;
                })
                ->addColumn('siswa', function($row){
                    return $row->siswa->nama ?? '-';
                })
                ->editColumn('status', function ($row) {
                    if ($row->status == 'draft') {
                        return '<span class="badge bg-secondary">Draft</span>';
                    }

                    if ($row->status == 'open') {
                        return '<span class="badge bg-danger">Open</span>';
                    }

                    if ($row->status == 'close') {
                        return '<span class="badge bg-success">Close</span>';
                    }

                    return '<span class="badge bg-light text-dark">-</span>';
                })
                ->addColumn('aksi', function ($row) {
                    $html = '<div class="btn-group btn-group-sm">';
                        if($row->status == "draft"){
                            $url = route('pinjaman-admin.edit')."?id=".$row->id;
                            $html .= '<a title="Update Data" data-bs-toggle="tooltip" class="btn btn-sm btn-primary btn-edit" href="'.$url.'"><i class="fa fa-edit"></i></a>';
                            $html .= '<button title="Hapus Data" data-bs-toggle="tooltip" class="btn btn-sm btn-danger btn-delete" onclick="hapusData('.$row->id.')"><i class="fa fa-trash"></i></button>';
                            $html .= '<button title="Approved Pinjaman" data-toggle="tooltip" class="btn btn-sm btn-success btn-approve" onclick="approveData('.$row->id.')"><i class="fa fa-check"></i></button>';
                        }
                        if ($row->status == 'open') {
                            if($row->denda->status_denda === "Belum Denda"){
                                $html .= '<button type="button" 
                                        class="btn btn-sm btn-success btn-kembali"
                                        data-id="'.$row->id.'"
                                        data-no_tiket="'.$row->no_tiket.'">
                                        Pengembalian
                                    </button> ';
                            
                                $html .= '<button type="button"
                                        title="Batalkan Approved"
                                        data-toggle="tooltip"
                                        class="btn btn-sm btn-danger btn-cancle-approve"
                                        onclick="unapproveData('.$row->id.')">
                                        <i class="fa fa-times"></i>
                                    </button>';
                            }

                            if($row->denda->status_denda === "Denda Berjalan"){
                                $html .= '<button type="button"
                                        title="Bayar Denda"
                                        data-toggle="tooltip"
                                        data-pinjaman_id="'.$row->id.'"
                                        data-no_tiket="'.$row->no_tiket.'"
                                        data-nominal_denda="'.$row->denda->nominal_denda.'"
                                        data-jumlah_denda="'.$row->denda->total_denda.'"
                                        class="btn btn-sm btn-success btn-bayar-denda"
                                        >
                                        <i class="fa fa-usd"></i>
                                    </button>';
                            }
                        }
                    $html .= "</div>";
                return $html;
                
            })
            ->setRowClass(function ($row) {
                if($row->status === "draft"){
                    return 'table-success';
                }

                if($row->status === "open" && $row->denda->status_denda === "Denda Berjalan"){
                    return 'table-danger';
                }
                return '';
            })
            ->rawColumns(['aksi','cover','status'])
            
            ->make(true);
        }else{
            return view("page.pinjaman.index");
        }
    }

    public function siswa(Request $request)
    {
        if($request->ajax()){
            $data = PinjamanService::get_data_siswa();
            return  Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('cover', function($row){
                    $cover = empty($row->buku->cover) ? "<img class='img-responsive' style='max-width:80px' src='/uploads/default_book.jpg'>" : "<img class='img-responsive' style='max-width:80px' src='/uploads/images/".$row->buku->cover."'>";
                    return $cover;
                })
                ->addColumn('status_denda', function($row){
                    if ($row->denda->status_denda == 'Belum Denda') {
                        return '<span class="badge bg-secondary">Belum Denda</span>';
                    }

                    if ($row->denda->status_denda == 'Denda Berjalan') {
                        return '<span class="badge bg-danger">Denda Berjalan</span>';
                    }

                    return '<span class="badge bg-light text-dark">-</span>';
                })
                ->addColumn('total_denda', function($row){
                    return $row->denda->total_denda
                    ? "Rp. " . number_format($row->denda->total_denda,0,',','.')
                    : "Rp. 0";
                })
                ->editColumn("tgl_awal", function($row){
                     return $row->tgl_awal
                    ? Carbon::parse($row->tgl_awal)->translatedFormat('d F Y')
                    : '-';
                })
                ->editColumn("tgl_akhir", function($row){
                     return $row->tgl_akhir
                    ? Carbon::parse($row->tgl_akhir)->translatedFormat('d F Y')
                    : '-';
                })
                ->editColumn("tgl_kembali", function($row){
                     return $row->tgl_kembali
                    ? Carbon::parse($row->tgl_kembali)->translatedFormat('d F Y')
                    : '-';
                })
                ->addColumn('judul', function($row){
                    return $row->buku->judul;
                })
                ->editColumn('status', function ($row) {
                    if ($row->status == 'draft') {
                        return '<span class="badge bg-secondary">Draft</span>';
                    }

                    if ($row->status == 'open' && $row->denda->status_denda === "Belum Denda") {
                        return '<span class="badge bg-warning">Open</span>';
                    }

                    if ($row->status == 'open' && $row->denda->status_denda === "Denda Berjalan") {
                        return '<span class="badge bg-danger">Open</span>';
                    }

                    if ($row->status == 'close') {
                        return '<span class="badge bg-success">Close</span>';
                    }

                    return '<span class="badge bg-light text-dark">-</span>';
                })
                ->addColumn('aksi', function ($row) {
                    if($row->status == "draft"){
                        $html = '<div class="btn-group btn-group-sm">';
                            $html .= '<button title="Batalakn Pinjaman" data-bs-toggle="tooltip" class="btn btn-sm btn-danger btn-delete" onclick="hapusData('.$row->id.')"><i class="fa fa-times"></i></button>';
                        $html .= "</div>";
                    }else{
                        $html = "no action";
                    }
                return $html;
                
            })
            ->setRowClass(function ($row) {
                return $row->denda->status_denda === "Denda Berjalan" ? 'table-danger' : '';
            })
            ->rawColumns(['aksi','cover','status','status_denda'])
            
            ->make(true);
        }else{
            return view("page.pinjaman-siswa.index");
        }
    }

    public function pengembalian(Request $request)
    {
        try {
            PinjamanService::ValidasiPengembalian($request);
            $result = PinjamanService::UpdatePengembalian($request);
            return response()->json([
                'status' => 'success',
                'messages' => 'Data pengembalian pinjaman berhasil diajukan.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'messages' => $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            PinjamanService::Validasi($request);
            $result = PinjamanService::Save($request);
            return response()->json([
                'status' => 'success',
                'messages' => 'Data pinjaman berhasil diajukan.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'messages' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request)
    {
        try {
            PinjamanService::Validasi($request);
            $result = PinjamanService::Update($request);
            return response()->json([
                'status' => 'success',
                'messages' => 'Data berhasil diupdate.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'messages' => $e->getMessage()
            ], 500);
        }
    }

    public function edit(Request $request)
    {
        $id = $request->id;
        $data = PinjamanService::get_data_by_id($id);
        return view("page.pinjaman.edit",compact('data','id'));
    }

    public function destroy($id)
    {
        try {
            $result = PinjamanService::Delete($id);
            return response()->json([
                'status' => 'success',
                'messages' => 'Data berhasil dihapus dalam daftar pinjaman.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'messages' => $e->getMessage()
            ], 500);
        }
    }

    public function approve($id)
    {
        try {
            $result = PinjamanService::Approved($id);
            return response()->json([
                'status' => 'success',
                'messages' => 'Data berhasil diapprove.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'messages' => $e->getMessage()
            ], 500);
        }
    }

    public function unapprove($id)
    {
        try {
            $result = PinjamanService::UnApproved($id);
            return response()->json([
                'status' => 'success',
                'messages' => 'Aproval berhasil dibatalkan.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'messages' => $e->getMessage()
            ], 500);
        }
    }

    

}
