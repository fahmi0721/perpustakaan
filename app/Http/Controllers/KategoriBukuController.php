<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\KategoriBukuService;
use Yajra\DataTables\Facades\DataTables;
class KategoriBukuController extends Controller
{
    public function index(Request $request)
    {
        if($request->ajax()){
            
            $data = KategoriBukuService::get_all_data();
            
                
            return  Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('aksi', function ($row) {
                    $html = '<div class="btn-group btn-group-sm">';
                        $url = route('kategori_buku.edit')."?id=".$row->id;
                        $html .= '<a title="Update Data" data-bs-toggle="tooltip" class="btn btn-sm btn-primary btn-edit" href="'.$url.'"><i class="fa fa-edit"></i></a>';
                        $url = route('kategori_buku.edit')."?id=".$row->id;
                        $html .= '<button title="Hapus Data" data-bs-toggle="tooltip" class="btn btn-sm btn-danger btn-delete" onclick="hapusData('.$row->id.')"><i class="fa fa-trash"></i></button>';
                    $html .= "</div>";
                return $html;
                
            })
            ->rawColumns(['aksi'])
            
            ->make(true);
        }else{
            return view("page.kategori_buku.index");
        }
    }

    public function create()
    {
        return view("page.kategori_buku.tambah");
    }

    public function store(Request $request)
    {
        try {
            KategoriBukuService::Validasi($request);
            $result = KategoriBukuService::Save($request);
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
            KategoriBukuService::Validasi($request);
            $result = KategoriBukuService::Update($request);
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
        $data = KategoriBukuService::get_data_by_id($id);
        return view("page.kategori_buku.edit",compact('data','id'));
    }

    public function destroy($id)
    {
        try {
            $result = KategoriBukuService::Delete($id);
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
