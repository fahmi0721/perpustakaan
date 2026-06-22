@extends('layouts.app')
@section('title','Create New Buku')
@section('breadcrumb')
<div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
    <!--begin::Row-->
    <div class="row">
        <div class="col-sm-6"><h5 class="mb-2">Create New Buku</h5></div>
        <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('buku') }}">Buku</a></li>
            <li class="breadcrumb-item active" aria-current="page">Create</li>
        </ol>
        </div>
    </div>
    <!--end::Row-->
    </div>
    <!--end::Container-->
</div>
@endsection
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-9">
            <div class="card card-success card-outline mb-4">
                <div class="card-header"><div class="card-title">Create New Buku</div></div>
                <!--end::Header-->
                <!--begin::Form-->
                <form action='javascript:void(0)' enctype="multipart/form-data" id="form_data">
                    @csrf
                    @method("post")
                    <!--begin::Body-->
                    <div class="card-body">
                        <div class="row mb-3">
                            <label for="kode" class="col-sm-3 col-form-label">Kode / Nomor Inventaris <b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <input type="text" class='form-control' name='kode' id='kode' placeholder='Kode / Nomor Inventaris'>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="isbn" class="col-sm-3 col-form-label">ISBN <b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <input type="text" class='form-control' name='isbn' id='isbn' placeholder='ISBN'>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="judul" class="col-sm-3 col-form-label">Judul <b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <input type="text" class='form-control' name='judul' id='judul' placeholder='Judul'>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="penulis" class="col-sm-3 col-form-label">Penulis <b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <input type="text" class='form-control' name='penulis' id='penulis' placeholder='Penulis'>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="penerbit" class="col-sm-3 col-form-label">Penerbit <b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <input type="text" class='form-control' name='penerbit' id='penerbit' placeholder='Penerbit'>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="tahun_terbit" class="col-sm-3 col-form-label">Tahun Terbit <b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <input type="text" class='form-control' name='tahun_terbit' id='tahun_terbit' placeholder='Tahun Terbit'>
                            </div>
                        </div>


                        <div class="row mb-3">
                            <label for="kategori_id" class="col-sm-3 col-form-label">Kategori <b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <select name="kategori_id" id="kategori_id" class='form-control kategori_id'>
                                    <option value="">Pilih Kategori</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="mapel_id" class="col-sm-3 col-form-label">Mata Pelajaran</label>
                            <div class="col-sm-9">
                                <select name="mapel_id" id="mapel_id" class='form-control mapel_id'>
                                    <option value="">Pilih Mata Pelajaran</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="kelas_id" class="col-sm-3 col-form-label">Kelas</label>
                            <div class="col-sm-9">
                                <select name="kelas_id" id="kelas_id" class='form-control kelas_id'>
                                    <option value="">Pilih Mata Pelajaran</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="rak_id" class="col-sm-3 col-form-label">RAK <b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <select name="rak_id" id="rak_id" class='form-control rak_id'>
                                    <option value="">Pilih Rak</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="deskripsi" class="col-sm-3 col-form-label">Deskripsi <b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <textarea type="text" class='form-control' name='deskripsi' id='deskripsi' placeholder='Deskripsi'></textarea>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="stok" class="col-sm-3 col-form-label">Stok <b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <input type="text" class='form-control' name='stok' id='stok' placeholder='Stok'>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="cover" class="col-sm-3 col-form-label">Cover</label>
                            <div class="col-sm-9">
                                <input type="file" class='form-control' name='cover' id='cover' placeholder='Cover'>
                            </div>
                        </div>

                    </div>
                    <!--end::Body-->
                    <!--begin::Footer-->
                    <div class="card-footer">
                      <a href="{{ route('buku') }}" class="btn btn-danger btn-flat btn-sm"><i class="fa fa-mail-reply"></i> Kembali</a>
                      <button type="submit" id="btn-submit" class="btn btn-success btn-flat btn-sm float-end"><i class="fa fa-save"></i> Simpan</button>
                  </div>
                    <!--end::Footer-->
                </form>
                <!--end::Form-->
            </div>  
        </div>
    </div>    
</div>
@endsection
@section('js')
<script>

    $('.kelas_id').select2({
        ajax: {
            url: '{{ route("buku.kelas") }}',
            dataType: 'json',
            delay: 250,
            processResults: function (data) {
                return {
                    results: data.map(function(q){
                        return {id: q.id, text:  q.text};
                    })
                };
            },
            cache: true
        },
        theme: 'bootstrap4',
        width: '100%',
        placeholder: "-- Pilih Kelas --",
        allowClear: true
    });

    $('.mapel_id').select2({
        ajax: {
            url: '{{ route("buku.mapel") }}',
            dataType: 'json',
            delay: 250,
            processResults: function (data) {
                return {
                    results: data.map(function(q){
                        return {id: q.id, text:  q.text};
                    })
                };
            },
            cache: true
        },
        theme: 'bootstrap4',
        width: '100%',
        placeholder: "-- Pilih Mata Pelajaran --",
        allowClear: true
    });

    $('.kategori_id').select2({
        ajax: {
            url: '{{ route("buku.kategori") }}',
            dataType: 'json',
            delay: 250,
            processResults: function (data) {
                return {
                    results: data.map(function(q){
                        return {id: q.id, text:  q.text};
                    })
                };
            },
            cache: true
        },
        theme: 'bootstrap4',
        width: '100%',
        placeholder: "-- Pilih Kategori --",
        allowClear: true
    });

    $('.rak_id').select2({
        ajax: {
            url: '{{ route("buku.rak") }}',
            dataType: 'json',
            delay: 250,
            processResults: function (data) {
                return {
                    results: data.map(function(q){
                        return {id: q.id, text:  q.text};
                    })
                };
            },
            cache: true
        },
        theme: 'bootstrap4',
        width: '100%',
        placeholder: "-- Pilih Rak --",
        allowClear: true
    });

    proses_data = function(){
        let iData = new FormData(document.getElementById("form_data"));
        $.ajax({
            type    : "POST",
            url     : "{{ route('buku.save') }}",
            data    : iData,
            cache   : false,
            processData: false,
            contentType: false,
            beforeSend  : function (){
                $("#btn-submit").html("<i class='fa fa-spinner fa-spin'></i>  Simpan..")
                $("#btn-submit").prop("disabled",true);
            },
            success: function(result){
                console.log(result)
                if(result.status == "success"){
                    position = "bottom-left";
                    icons = result.status;
                    pesan = result.messages;
                    title = "Saved!";
                    info(title,pesan,icons,position);
                    $("#btn-submit").html("<i class='fa fa-save'></i> Simpan")
                    $("#btn-submit").prop("disabled",false);
                    setTimeout(() => {
                        window.location.href = "{{ route('buku') }}";
                    }, 2000);
                    
                }
            },
            error: function(e){
                console.log(e)
                $("#btn-submit").html("<i class='fa fa-save'></i> Simpan")
                $("#btn-submit").prop("disabled",false);
                error_message(e,'Proses Data Error');
            }
        })
    }

    $(function() {
        $("#form_data").submit(function(e){
            e.preventDefault();
            proses_data();
        });
    });
</script>
@endsection

