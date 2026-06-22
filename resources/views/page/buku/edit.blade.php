@extends('layouts.app')
@section('title','Update Data Buku')
@section('breadcrumb')
<div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
    <!--begin::Row-->
    <div class="row">
        <div class="col-sm-6"><h5 class="mb-2">Update Data Buku</h5></div>
        <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('buku') }}">Buku</a></li>
            <li class="breadcrumb-item active" aria-current="page">Update</li>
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
        <div class="col-8">
            <div class="card card-success card-outline mb-4">
                <div class="card-header"><div class="card-title">Update Data Buku</div></div>
                <!--end::Header-->
                <!--begin::Form-->
                <form action='javascript:void(0)'  id="form_data">
                    @csrf
                    @method("put")
                    <input type="hidden" value="{{ $id }}" id='id' name='id'>
                    <!--begin::Body-->
                    <div class="card-body">
                        <div class="row mb-3">
                            <label for="kode" class="col-sm-3 col-form-label">Kode / Nomor Inventaris <b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <input type="text" class='form-control' value="{{ $data->kode }}" name='kode' id='kode' placeholder='Kode / Nomor Inventaris'>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="isbn" class="col-sm-3 col-form-label">ISBN <b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <input type="text" class='form-control' value="{{ $data->isbn }}" name='isbn' id='isbn' placeholder='ISBN'>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="judul" class="col-sm-3 col-form-label">Judul <b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <input type="text" class='form-control' value="{{ $data->judul }}" name='judul' id='judul' placeholder='Judul'>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="penulis" class="col-sm-3 col-form-label">Penulis <b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <input type="text" class='form-control' value="{{ $data->penulis }}" name='penulis' id='penulis' placeholder='Penulis'>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="penerbit" class="col-sm-3 col-form-label">Penerbit <b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <input type="text" class='form-control' value="{{ $data->penerbit }}" name='penerbit' id='penerbit' placeholder='Penerbit'>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="tahun_terbit" class="col-sm-3 col-form-label">Tahun Terbit <b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <input type="text" class='form-control' value="{{ $data->tahun_terbit }}" name='tahun_terbit' id='tahun_terbit' placeholder='Tahun Terbit'>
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
                            <label for="rak_id" class="col-sm-3 col-form-label">RAK</label>
                            <div class="col-sm-9">
                                <select name="rak_id" id="rak_id" class='form-control rak_id'>
                                    <option value="">Pilih Rak</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="deskripsi" class="col-sm-3 col-form-label">Deskripsi <b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <textarea name="deskripsi" id="deskripsi" class="form-control" placeholder="Deskripsi">{{ $data->deskripsi }}</textarea>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="stok" class="col-sm-3 col-form-label">Stok <b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <input type="text" class='form-control' value="{{ $data->jumlah_stok }}" name='stok' id='stok' placeholder='Stok'>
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
                      <a href="{{ route('buku') }}"  class="btn btn-danger btn-flat btn-sm"><i class="fa fa-mail-reply"></i> Kembali</a>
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
    @if(!empty($data->kelas))
        var option = new Option("{{ $data->kelas->nama }}", {{ $data->kelas->id }}, true, true);
        $(".kelas_id").append(option).trigger('change');    
    @endif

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
    @if(!empty($data->mapel))
        var option = new Option("{{ $data->mapel->nama }}", {{ $data->mapel->id }}, true, true);
        $(".mapel_id").append(option).trigger('change');    
    @endif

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
    @if(!empty($data->kategori))
        var option = new Option("{{ $data->kategori->nama }}", {{ $data->kategori->id }}, true, true);
        $(".kategori_id").append(option).trigger('change');    
    @endif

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
    @if(!empty($data->rak))
        var option = new Option("{{ $data->rak->nama }}", {{ $data->rak->id }}, true, true);
        $(".rak_id").append(option).trigger('change');    
    @endif
    
    proses_data = function(){
        let iData =  new FormData($("#form_data")[0]);
        var id = $("#id").val();
        $.ajax({
            type    : "POST",
            url     : "{{ route('buku.update', ':id') }}".replace(':id', id),
            data    : iData,
            processData: false,
            contentType: false,
            cache   : false,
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
                    title = "Updated!";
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
                error_message(e,'Server Error!');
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

