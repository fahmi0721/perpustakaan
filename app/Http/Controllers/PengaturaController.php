<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PenggaturanService;

class PengaturaController extends Controller
{
    
    public function index()
    {
        $data = PenggaturanService::getPengaturan();
        return view('page.pengaturan',compact('data'));
    }
    
    


    public function store(Request $request)
    {
        try {
            PenggaturanService::Validasi($request);
            $result = PenggaturanService::Save($request);
            return response()->json([
                'status' => 'success',
                'messages' => 'Pengaturan berhasil disimpan.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'messages' => $e->getMessage()
            ], 500);
        }
    }
}
