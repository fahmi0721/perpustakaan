@extends('layouts.app')
@section('title','Update Data Siswa')
@section('breadcrumb')
<div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
    <!--begin::Row-->
    <div class="row">
        <div class="col-sm-6"><h5 class="mb-2">Update Data Siswa</h5></div>
        <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('siswa') }}">Siswa</a></li>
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
                <div class="card-header"><div class="card-title">Update Data Siswa</div></div>
                <!--end::Header-->
                <!--begin::Form-->
                <form action='javascript:void(0)'  id="form_data">
                    @csrf
                    @method("put")
                    <input type="hidden" value="{{ $id }}" id='id' name='id'>
                    <!--begin::Body-->
                    <div class="card-body">
                        <div class="row mb-3">
                            <label for="nis" class="col-sm-3 col-form-label">NIS <b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <input type="text" value="{{ $data->nis }}" class='form-control' name='nis' id='nis' placeholder='NIS'>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="nama" class="col-sm-3 col-form-label">Nama <b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <input type="text" value="{{ $data->nama }}" class='form-control' name='nama' id='nama' placeholder='Nama'>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="jk" class="col-sm-3 col-form-label">Jenis Kelamin <b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <input type="radio"  id="jk" name="jk" value='L' @if($data->jk == "L") checked @endif /> Laki- Laki <br>
                                <input type="radio"  id="jk" name="jk" value='P' @if($data->jk == "P") checked @endif /> Perempuan
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="alamat" class="col-sm-3 col-form-label">Alamat <b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <input type="text" class='form-control' value="{{ $data->alamat }}" name='alamat' id='alamat' placeholder='Alamat'>
                            </div>
                        </div>


                        <div class="row mb-3">
                            <label for="kelas_group_id" class="col-sm-3 col-form-label">Kelas Group<b class='text-danger'>*</b></label>
                            <div class="col-sm-9">
                                <select name="kelas_group_id" id="kelas_group_id" class='form-control kelas_group_id'>
                                    <option value="">Pilih Kelas Group</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <!--end::Body-->
                    <!--begin::Footer-->
                    <div class="card-footer">
                      <a href="{{ route('siswa') }}"  class="btn btn-danger btn-flat btn-sm"><i class="fa fa-mail-reply"></i> Kembali</a>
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
    $('.kelas_group_id').select2({
        ajax: {
            url: '{{ route("siswa.kelas_group") }}',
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
    @if(!empty($data->kelas_group))
        var option = new Option("{{ $data->kelas_group->kelas->nama }}.{{ $data->kelas_group->nama }}", {{ $data->kelas_group->id }}, true, true);
        $(".kelas_group_id").append(option).trigger('change');    
    @endif

   
    proses_data = function(){
        let iData = $("#form_data").serialize();
        var id = $("#id").val();
        $.ajax({
            type    : "POST",
            url     : "{{ route('siswa.update', ':id') }}".replace(':id', id),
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
                        window.location.href = "{{ route('siswa') }}";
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

