<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\KelasGroupService;
use App\Services\SiswaService;
use Yajra\DataTables\Facades\DataTables;
class SiswaController extends Controller
{
    public function index(Request $request)
    {
        if($request->ajax()){
            
            $data = SiswaService::get_all_data();
            return  Datatables::of($data)
                ->addIndexColumn()
                ->editColumn('jk', function ($row){
                    return $row->jk == 'L' ? 'Laki-Laki' : ($row->jk == 'P' ? 'Perempuan' : '-');
                })
                ->addColumn('kelas_group', function ($row) {
                    return $row->kelas_group->kelas->nama . ".".$row->kelas_group->nama ?? '-';
                })
                ->addColumn('aksi', function ($row) {
                    $html = '<div class="btn-group btn-group-sm">';
                        $url = route('siswa.edit')."?id=".$row->id;
                        $html .= '<a title="Update Data" data-bs-toggle="tooltip" class="btn btn-sm btn-primary btn-edit" href="'.$url.'"><i class="fa fa-edit"></i></a>';
                        $url = route('siswa.edit')."?id=".$row->id;
                        $html .= '<button title="Hapus Data" data-bs-toggle="tooltip" class="btn btn-sm btn-danger btn-delete" onclick="hapusData('.$row->id.')"><i class="fa fa-trash"></i></button>';
                    $html .= "</div>";
                return $html;
                
            })
            ->rawColumns(['aksi'])
            
            ->make(true);
        }else{
            return view("page.siswa.index");
        }
    }

    public function create()
    {
        return view("page.siswa.tambah");
    }

    public function list_kelas_group(Request $request)
    {
        $search = $request->q;
        $data = KelasGroupService::get_all_data()
                ->when($search, function ($query) use ($search) {
                    $query->where('nama', 'like', '%' . $search . '%');
                })
                ->limit(20)
                ->get()
                ->map(function ($row) {
                    return [
                        'id' => $row->id,
                        'text' => ($row->kelas->nama ?? '-'). "." .
                                $row->nama,
                    ];
                });
        return response()->json($data);
    }

   

    public function store(Request $request)
    {
        try {
            SiswaService::Validasi($request);
            $result = SiswaService::Save($request);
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
            SiswaService::Validasi($request);
            $result = SiswaService::Update($request);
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
        $data = SiswaService::get_data_by_id($id);
        return view("page.siswa.edit",compact('data','id'));
    }

    public function destroy($id)
    {
        try {
            $result = SiswaService::Delete($id);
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
