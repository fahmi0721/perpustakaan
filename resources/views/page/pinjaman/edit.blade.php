@extends('layouts.app')
@section('title','Update Data Pinjaman')
@section('breadcrumb')
<div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
    <!--begin::Row-->
    <div class="row">
        <div class="col-sm-6"><h5 class="mb-2">Update Data Pinjaman</h5></div>
        <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('pinjaman-admin') }}">Data Pinjaman</a></li>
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
        <div class="col-10">
            <div class="card card-success card-outline mb-4">
                <div class="card-header"><div class="card-title">Update Data Pinjaman</div></div>
                <!--end::Header-->
                <!--begin::Form-->
                <form action='javascript:void(0)'  id="form_data">
                    @csrf
                    @method("put")
                    <input type="hidden" value="{{ $id }}" id='id' name='id'>
                    <input type="hidden" value="{{ $data->siswa->id }}" id='siswa_id' name='siswa_id'>
                    <input type="hidden" value="{{ $data->buku->id }}" id='buku_id' name='buku_id'>
                    <!--begin::Body-->
                    <div class="card-body">
                        <div class="row mb-3">
                            <label for="nis" class="col-sm-3 col-form-label">NIS <b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <input type="text" value="{{ $data->siswa->nis }}" disabled class="form-control"  placeholder="NIS" />
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="siswa" class="col-sm-3 col-form-label">Nama Siswa <b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <input type="text" value="{{ $data->siswa->nama }}" disabled class="form-control"  placeholder="Nama Siswa" />
                            </div>
                        </div>
                        <hr>
                        <div class="row mb-3">
                            <label for="kode" class="col-sm-3 col-form-label">Kode Buku <b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <input type="text" value="{{ $data->buku->kode }}" disabled class="form-control"  placeholder="Kode Buku" />
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="isbn" class="col-sm-3 col-form-label">ISBN <b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <input type="text" value="{{ $data->buku->isbn }}" disabled class="form-control"  placeholder="ISBN" />
                            </div>
                        </div>
                        <hr>
                        <div class="row mb-3">
                            <label for="tgl_awal" class="col-sm-3 col-form-label">Tanggal Awal Pinjaman <b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <input type="text" value="{{ Carbon\Carbon::parse($data->tgl_awal)->format('d M Y') }}" disabled class="form-control"  placeholder="Tanggal Awal Pinjaman" />
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="tgl_akhir" class="col-sm-3 col-form-label">Tanggal Pengembalian <b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <input type="text" name="tgl_akhir" value="{{ $data->tgl_akhir }}" id="tgl_akhir" class="form-control"  placeholder="Tanggal Akan Dikembalikan" />
                            </div>
                        </div>
                    </div>
                    <!--end::Body-->
                    <!--begin::Footer-->
                    <div class="card-footer">
                      <a href="{{ route('pinjaman-admin') }}"  class="btn btn-danger btn-flat btn-sm"><i class="fa fa-mail-reply"></i> Kembali</a>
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
    flatpickr("#tgl_akhir", {
        altInput: true,
        altFormat: "d F Y",
        dateFormat: "Y-m-d",
        allowInput: false,
        locale: "id",
        minDate: "{{ \Carbon\Carbon::parse($data->tgl_awal)->format('Y-m-d') }}",
    });
    proses_data = function(){
        let iData = $("#form_data").serialize();
        var id = $("#id").val();
        $.ajax({
            type    : "POST",
            url     : "{{ route('pinjaman-admin.update', ':id') }}".replace(':id', id),
            data    : iData,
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
                        window.location.href = "{{ route('pinjaman-admin') }}";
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

