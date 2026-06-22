<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\BukuService;
// use Illuminate\Support\Facades\DB;
// use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $buku = BukuService::get_all_data()
            ->limit(12)
            ->get();
        return view('dashboard',compact("buku"));
    }

    public function load(Request $request)
    {
        $offset = $request->offset ?? 0;

        $buku = BukuService::get_all_data()
            ->skip($offset)
            ->take(12)
            ->get();

        return view('dashboard._item', compact('buku'))->render();
    }

    public function show($id){
        $buku =  BukuService::get_all_data()->findOrFail($id);
        $siswa_id = auth()->user()->data_id;
        return view('page.katalog.detail', compact('buku','siswa_id'));
    }
}
