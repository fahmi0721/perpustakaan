<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\KelasService;
use App\Services\KategoriBukuService;
use App\Services\MataPelajaranService;
use App\Services\RakService;
use App\Services\BukuService;
use Yajra\DataTables\Facades\DataTables;
class BukuController extends Controller
{
    public function index(Request $request)
    {
        if($request->ajax()){
            
            $data = BukuService::get_all_data();
            return  Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('kelas', function ($row) {
                    return $row->kelas->nama  ?? '-';
                })
                ->addColumn('mapel', function ($row) {
                    return $row->mapel->nama  ?? '-';
                })
                ->addColumn('kategori', function ($row) {
                    return $row->kategori->nama  ?? '-';
                })
                ->addColumn('rak', function ($row) {
                    return $row->rak->nama  ?? '-';
                })
                ->addColumn('jumlah_dipinjam', function ($row) {
                    return $row->stok_buku->jumlah_dipinjam  ?? 0;
                })
                ->addColumn('stok_tersedia', function ($row) {
                    return $row->stok_buku->stok_tersedia  ?? 0;
                })
                ->editColumn('cover', function($row){
                    $img = empty($row->cover) ? "/uploads/default_book.jpg" : "/uploads/images/".$row->cover;
                    return "<img class='img img-responsive' style='max-width:50px' src='".$img."'>";
                })
                ->addColumn('aksi', function ($row) {
                    $html = '<div class="btn-group btn-group-sm">';
                        $url = route('buku.edit')."?id=".$row->id;
                        $html .= '<a title="Update Data" data-bs-toggle="tooltip" class="btn btn-sm btn-primary btn-edit" href="'.$url.'"><i class="fa fa-edit"></i></a>';
                        $url = route('buku.edit')."?id=".$row->id;
                        $html .= '<button title="Hapus Data" data-bs-toggle="tooltip" class="btn btn-sm btn-danger btn-delete" onclick="hapusData('.$row->id.')"><i class="fa fa-trash"></i></button>';
                    $html .= "</div>";
                return $html;
                
            })
            ->rawColumns(['aksi','cover'])
            ->make(true);
        }else{
            return view("page.buku.index");
        }
    }

    public function create()
    {
        return view("page.buku.tambah");
    }

    public function list_kelas(Request $request)
    {
        $search = $request->q;
        $data = KelasService::get_all_data()
                ->when($search, function ($query) use ($search) {
                    $query->where('nama', 'like', '%' . $search . '%');
                })
                ->limit(20)
                ->get()
                ->map(function ($row) {
                    return [
                        'id' => $row->id,
                        'text' => $row->nama,
                    ];
                });
        return response()->json($data);
    }

    public function list_mapel(Request $request)
    {
        $search = $request->q;
        $data = MataPelajaranService::get_all_data()
                ->when($search, function ($query) use ($search) {
                    $query->where('nama', 'like', '%' . $search . '%');
                })
                ->limit(20)
                ->get()
                ->map(function ($row) {
                    return [
                        'id' => $row->id,
                        'text' => $row->nama,
                    ];
                });
        return response()->json($data);
    }

    public function list_kategori(Request $request)
    {
        $search = $request->q;
        $data = KategoriBukuService::get_all_data()
                ->when($search, function ($query) use ($search) {
                    $query->where('nama', 'like', '%' . $search . '%');
                })
                ->limit(20)
                ->get()
                ->map(function ($row) {
                    return [
                        'id' => $row->id,
                        'text' => $row->nama,
                    ];
                });
        return response()->json($data);
    }

    public function list_rak(Request $request)
    {
        $search = $request->q;
        $data = RakService::get_all_data()
                ->when($search, function ($query) use ($search) {
                    $query->where('nama', 'like', '%' . $search . '%');
                })
                ->limit(20)
                ->get()
                ->map(function ($row) {
                    return [
                        'id' => $row->id,
                        'text' => $row->nama,
                    ];
                });
        return response()->json($data);
    }

    public function store(Request $request)
    {
        try {
            BukuService::Validasi($request);
            $result = BukuService::Save($request);
            return response()->json([
                'status' => 'success',
                'messages' => 'Data berhasil disimpan.'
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
            BukuService::Validasi($request);
            $result = BukuService::Update($request);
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
        $data = BukuService::get_data_by_id($id);
        return view("page.buku.edit",compact('data','id'));
    }

    public function destroy($id)
    {
        try {
            $result = BukuService::Delete($id);
            return response()->json([
                'status' => 'success',
                'messages' => 'Data berhasil dihapus.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'messages' => $e->getMessage()
            ], 500);
        }
    }

    

}
