@extends('layouts.app')
@section('title','Data Pinjaman Ku')
@section('breadcrumb')
<div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
    <!--begin::Row-->
    <div class="row">
        <div class="col-sm-6"><h5 class="mb-2">Data Pinjaman Ku</h5></div>
        <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Data Pinjaman Ku</li>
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
                    <h5 class="mb-0">Data Pinjaman Ku</h5>
                   
                </div>
                <div class="card-body">
                    <table id="tb_data" class="table table-bordered table-striped dt-responsive nowrap" style="width:100%">
                        <thead>
                            <tr>
                                <th width='5%'>No</th>
                                <th>Status</th>
                                <th>Cover Buku</th>
                                <th>Nomor Tiket</th>
                                <th>Judul Buku</th>
                                <th>Tanggal Pinjaman</th>
                                <th>Tanggal Batas Pinjaman</th>
                                <th>Durasi Pinjaman</th>
                                <th>Tanggal Pengembalian</th>
                                <th>Status Denda</th>
                                <th>Total Denda</th>
                                <th width='5%'>Aksi</th>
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
        text: "Data peminjaman ini akan di batalklan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, batalkan!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "{{ route('pinjaman-siswa.delete', ':id') }}".replace(':id', id),
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    _method: "DELETE"
                },
                success: function(response) {
                    Swal.fire(
                        'Deleted!',
                        response.messages,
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
        ajax: "{{ route('pinjaman-siswa') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', searchable:false,orderable:false},
            { data: 'status', name: 'status' },
            { data: 'cover', name: 'cover',searchable:false,orderable:false },
            { data: 'no_tiket', name: 'no_tiket' },
            { data: 'judul', name: 'judul' },
            { data: 'tgl_awal', name: 'tgl_awal' },
            { data: 'tgl_akhir', name: 'tgl_akhir' },
            { data: 'durasi_pinjam', name: 'durasi_pinjam' },
            { data: 'tgl_kembali', name: 'tgl_kembali' },
            { data: 'status_denda', name: 'status_denda',searchable:false,orderable:false },
            { data: 'total_denda', name: 'total_denda', searchable:false,orderable:false },
            { data: 'aksi', name: 'aksi', orderable: false, searchable: false },
        ]
    });
    // Init tooltip setiap setelah table redraw
    $('#tb_data').on('draw.dt', function () {
        $('[data-bs-toggle="tooltip"]').tooltip();
    });

    // Init pertama kali
    $('[data-bs-toggle="tooltip"]').tooltip();
}
</script>
@endsection

