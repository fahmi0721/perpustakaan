@extends('layouts.app')
@section('title','Denda Pinjaman')
@section('breadcrumb')
<div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
    <!--begin::Row-->
    <div class="row">
        <div class="col-sm-6"><h5 class="mb-2">Denda Pinjaman</h5></div>
        <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Denda Pinjaman</li>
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
        <div class="col-12">
            <div class="card card-success card-outline mb-4">
                <div class="card-header d-flex  align-items-center">
                    <h5 class="mb-0">Data Denda Pinjaman</h5>
                </div>
                <div class="card-body">
                    <table id="tb_data" class="table table-bordered table-striped dt-responsive nowrap" style="width:100%">
                        <thead>
                            <tr>
                                <th width='5%'>No</th>
                                <th>NIS</th>
                                <th>Nama Siswa</th>
                                <th>No Tiket Pinjaman</th>
                                <th>Kode Buku</th>
                                <th>ISBN</th>
                                <th>Judul Buku</th>
                                <th>Jumlah Hari Denda</th>
                                <th>Nominal Denda / Hari</th>
                                <th>Total Denda</th>
                                <th>Tanggal Bayar</th>
                                @if(auth()->user()->level == "admin")
                                <th width='5%'>Aksi</th>
                                @endif
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>  
        </div>
    </div>    
</div>
@endsection
@section('js')
<script>
$(document).ready(function() {
    load_data();
});
function hapusData(id) {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: "Data ini akan dihapus secara permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "{{ route('denda-pinjaman.delete', ':id') }}".replace(':id', id),
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    _method: "DELETE"
                },
                success: function(response) {
                    Swal.fire(
                        'Deleted!',
                        'Data berhasil dihapus.',
                        'success'
                    );
                    // Reload DataTable
                    $('#tb_data').DataTable().ajax.reload();
                },
                error: function(err) {
                    console.log(err);
                    Swal.fire(
                        'Gagal!',
                        'Terjadi kesalahan saat menghapus data.',
                        'error'
                    );
                }
            });
        }
    });
}
load_data = function(){
    $('#tb_data').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: "{{ route('denda-pinjaman') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', searchable:false,orderable:false},
            { data: 'nis', name: 'nis',searchable:false,orderable:false },
            { data: 'siswa', name: 'siswa',searchable:false,orderable:false },
            { data: 'tiket', name: 'tiket',searchable:false,orderable:false },
            { data: 'kode_buku', name: 'kode_buku',searchable:false,orderable:false },
            { data: 'isbn', name: 'isbn',searchable:false,orderable:false },
            { data: 'judul', name: 'judul',searchable:false,orderable:false },
            { data: 'count_day', name: 'count_day'},
            { data: 'nominal_denda', name: 'nominal_denda'},
            { data: 'jumlah_denda', name: 'jumlah_denda'},
            { data: 'tgl_bayar', name: 'tgl_bayar'},
            @if(auth()->user()->level == "admin")
            { data: 'aksi', name: 'aksi', orderable: false, searchable: false },
            @endif
        ]
    });
   
}
</script>
@endsection

