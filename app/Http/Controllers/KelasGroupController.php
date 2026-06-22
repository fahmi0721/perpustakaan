<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\KelasGroupService;
use App\Services\KelasService;
use App\Services\PegawaiService;
use Yajra\DataTables\Facades\DataTables;
class KelasGroupController extends Controller
{
    public function index(Request $request)
    {
        if($request->ajax()){
            
            $data = KelasGroupService::get_all_data();
            return  Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('kelas', function ($row) {
                    return $row->kelas->nama ?? '-';
                })
                ->addColumn('wali_kelas', function ($row) {
                    return $row->pegawai->nama ?? '-';
                })
                ->addColumn('aksi', function ($row) {
                    $html = '<div class="btn-group btn-group-sm">';
                        $url = route('kelas_group.edit')."?id=".$row->id;
                        $html .= '<a title="Update Data" data-bs-toggle="tooltip" class="btn btn-sm btn-primary btn-edit" href="'.$url.'"><i class="fa fa-edit"></i></a>';
                        $url = route('kelas_group.edit')."?id=".$row->id;
                        $html .= '<button title="Hapus Data" data-bs-toggle="tooltip" class="btn btn-sm btn-danger btn-delete" onclick="hapusData('.$row->id.')"><i class="fa fa-trash"></i></button>';
                    $html .= "</div>";
                return $html;
                
            })
            ->rawColumns(['aksi'])
            
            ->make(true);
        }else{
            return view("page.kelas_group.index");
        }
    }

    public function create()
    {
        return view("page.kelas_group.tambah");
    }

    public function list_kelas(Request $request)
    {
        $search = $request->q;
        $data = KelasService::get_all_data()
                ->when($search, function ($query) use ($search) {
                    $query->where('nama', 'like', '%' . $search . '%');
                })
                ->select('id', 'nama')
                ->limit(20)
                ->get();
        return response()->json($data);
    }

    public function list_pegawai(Request $request)
    {
        $search = $request->q;
        $data = PegawaiService::get_all_data()
                ->when($search, function ($query) use ($search) {
                    $query->where('nama', 'like', '%' . $search . '%');
                })
                ->select('id', 'nama')
                ->limit(20)
                ->get();
        return response()->json($data);
    }

    public function store(Request $request)
    {
        try {
            KelasGroupService::Validasi($request);
            $result = KelasGroupService::Save($request);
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
            KelasGroupService::Validasi($request);
            $result = KelasGroupService::Update($request);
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
        $data = KelasGroupService::get_data_by_id($id);
        return view("page.kelas_group.edit",compact('data','id'));
    }

    public function destroy($id)
    {
        try {
            $result = KelasGroupService::Delete($id);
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
