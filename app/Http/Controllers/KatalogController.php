<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\KelasService;
use App\Services\KategoriBukuService;
use App\Services\MataPelajaranService;
use App\Services\RakService;
use App\Services\BukuService;
use Yajra\DataTables\Facades\DataTables;
class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $data = BukuService::get_all_data()->get();
        return response()->json($data);
            
    }

    

    

}
