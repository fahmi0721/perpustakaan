<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\MataPelajaranService;
use Yajra\DataTables\Facades\DataTables;
class MataPelajaranController extends Controller
{
    public function index(Request $request)
    {
        if($request->ajax()){
            
            $data = MataPelajaranService::get_all_data();
            return  Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('aksi', function ($row) {
                    $html = '<div class="btn-group btn-group-sm">';
                        $url = route('mapel.edit')."?id=".$row->id;
                        $html .= '<a title="Update Data" data-bs-toggle="tooltip" class="btn btn-sm btn-primary btn-edit" href="'.$url.'"><i class="fa fa-edit"></i></a>';
                        $url = route('mapel.edit')."?id=".$row->id;
                        $html .= '<button title="Hapus Data" data-bs-toggle="tooltip" class="btn btn-sm btn-danger btn-delete" onclick="hapusData('.$row->id.')"><i class="fa fa-trash"></i></button>';
                    $html .= "</div>";
                return $html;
                
            })
            ->rawColumns(['aksi'])
            
            ->make(true);
        }else{
            return view("page.mapel.index");
        }
    }

    public function create()
    {
        return view("page.mapel.tambah");
    }

    public function store(Request $request)
    {
        try {
            MataPelajaranService::Validasi($request);
            $result = MataPelajaranService::Save($request);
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
            MataPelajaranService::Validasi($request);
            $result = MataPelajaranService::Update($request);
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
        $data = MataPelajaranService::get_data_by_id($id);
        return view("page.mapel.edit",compact('data','id'));
    }

    public function destroy($id)
    {
        try {
            $result = MataPelajaranService::Delete($id);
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
