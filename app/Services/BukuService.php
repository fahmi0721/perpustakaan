<?php

namespace App\Services;

use App\Models\Buku;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Exception;
use Validator;

class BukuService
{
    public static function get_all_data(){
        $data = Buku::get_all_data();
        return $data;
    }

    public static function get_data_by_id($id){
        $data = Buku::findOrFail($id);
        return $data;
    }

    public static function Validasi($request){
        $validates = [
            'kode'  => 'required',
            'isbn'  => 'required',
            'judul'  => 'required',
            'penulis'  => 'required',
            'penerbit'  => 'required',
            'tahun_terbit'  => 'required|digits:4|integer|min:1900|max:' . date('Y'),
            'kategori_id'  => 'required',
            'rak_id'  => 'required',
            'deskripsi'  => 'required',
            'stok'  => 'required',
        ];
       $messages = [
            'kode.required'  => 'Kode / No Inventaris wajib diisi.',
            'isbn.required'  => 'ISBN wajib diisi.',
            'judul.required'  => 'Judul wajib diisi.',
            'penulis.required'  => 'Penulis wajib diisi.',
            'tahun_terbit.required'  => 'Tahun Terbit wajib diisi.',
            'tahun_terbit.digits'  => 'Tahun Terbit wajib disi dengan 4 digit.',
            'tahun_terbit.integer    '  => 'Tahun Terbit wajib disi dengan angka.',
            'tahun_terbit.min    '  => 'Tahun Terbit diisi minimal 1900',
            'tahun_terbit.min    '  => 'Tahun Terbit diisi maksimal '.date("Y"),
            'kategori_id.required'  => 'Kategori wajib dipilih.',
            'rak_id.required'  => 'Rak wajib dipilih.',
            'deskripsi.required'  => 'Deskripsi wajib dipilih.',
            'stok.required'  => 'Stok wajib disi.',

        ];
        if ($request->hasFile('cover') && $request->file('cover')->isValid()) {
            $validates += ["cover" => 'image|mimes:jpeg,png,jpg|max:2048'];
            $messages += ['cover.image' => "Cover harus berupa gambar."];
            $messages += ['cover.mimes' => "Cover harus berupa jpeg/png/jpg."];
            $messages += ['cover.max' => "Ukuran Cover terlalu besar, maksimal 2 mb."];
        }
        $request->validate($validates,$messages);
    }

    public static function Save($request)
    {
        return DB::transaction(function () use ($request) {
            $data = array(
                "kode" => $request->kode,
                "isbn" => $request->isbn,
                "judul" => $request->judul,
                "penulis" => $request->penulis,
                "penerbit" => $request->penerbit,
                "tahun_terbit" => $request->tahun_terbit, 
                "kategori_id" => $request->kategori_id, 
                "mapel_id" => $request->mapel_id,
                "kelas_id" => $request->kelas_id,
                "rak_id" => $request->rak_id,
                "jumlah_stok" => $request->stok,
                "deskripsi" => $request->deskripsi,
            );
            $cover = $request->file('cover');
            if ($request->hasFile('cover') && $request->file('cover')->isValid()) {
                $path = public_path('uploads/images/');
                $covername = uniqid() . '.' . $cover->getClientOriginalExtension();
                $cover->move($path,$covername);
                $data += ['cover' => $covername];
            }
            if(Buku::create($data)){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    public static function Update($request)
    {
        return DB::transaction(function () use ($request) {

            $data = array(
                "kode" => $request->kode,
                "isbn" => $request->isbn,
                "judul" => $request->judul,
                "penulis" => $request->penulis,
                "penerbit" => $request->penerbit,
                "tahun_terbit" => $request->tahun_terbit, 
                "kategori_id" => $request->kategori_id, 
                "mapel_id" => $request->mapel_id,
                "kelas_id" => $request->kelas_id,
                "rak_id" => $request->rak_id,
                "jumlah_stok" => $request->stok,
                "deskripsi" => $request->deskripsi,
            );
            $cover = $request->file('cover');
            if ($request->hasFile('cover') && $request->file('cover')->isValid()) {
                $path = public_path('uploads/images/');
                $covername = uniqid() . '.' . $cover->getClientOriginalExtension();
                $cover->move($path,$covername);
                $data += ['cover' => $covername];
            }
            if(Buku::findOrFail($request->id)->update($data)){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    public static function Delete($id)
    {
        return DB::transaction(function () use ($id) {
            if(Buku::findOrFail($id)->delete()){
                return true;                
            }
            throw new Exception("Terjadi kesalahan sistem");
        });
    }

    
}
