@extends('layouts.app')
@section('title','Buku')
@section('breadcrumb')
<div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
    <!--begin::Row-->
    <div class="row">
        <div class="col-sm-6"><h5 class="mb-2">Buku</h5></div>
        <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Buku</li>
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
                    <h5 class="mb-0">Data Buku</h5>
                    @if(auth()->user()->level == "admin")
                    <a href="{{ route('buku.create') }}" class="btn btn-success btn-sm ms-auto">
                        <i class="fas fa-plus-square"></i> Create New
                    </a>
                    @endif
                </div>
                <div class="card-body">
                    <table id="tb_data" class="table table-bordered table-striped dt-responsive nowrap" style="width:100%">
                        <thead>
                            <tr>
                                <th width='5%'>No</th>
                                <th>Cover</th>
                                <th>Kode / <br>No Inventaris</th>
                                <th>ISBN</th>
                                <th>Judul</th>
                                <th>Penulis</th>
                                <th>Penerbit</th>
                                <th>Tahun Terbit</th>
                                <th>Kategori</th>
                                <th>Mata pelajaran</th>
                                <th>Kelas</th>
                                <th>Rak</th>
                                <th>Deskripsi</th>
                                <th>Jumlah Stok</th>
                                <th>Jumlah Dipinjam</th>
                                <th>Stok Tersedia</th>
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
                url: "{{ route('buku.delete', ':id') }}".replace(':id', id),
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
        ajax: "{{ route('buku') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', searchable:false,orderable:false},
            { data: 'cover', name: 'cover' },
            { data: 'kode', name: 'kode' },
            { data: 'isbn', name: 'isbn' },
            { data: 'judul', name: 'judul' },
            { data: 'penulis', name: 'penulis' },
            { data: 'penerbit', name: 'penerbit' },
            { data: 'tahun_terbit', name: 'tahun_terbit' },
            { data: 'kategori', name: 'kategori' },
            { data: 'mapel', name: 'mapel' },
            { data: 'kelas', name: 'kelas' },
            { data: 'rak', name: 'rak' },
            { data: 'deskripsi', name: 'deskripsi' },
            { data: 'jumlah_stok', name: 'jumlah_stok' },
            { data: 'jumlah_dipinjam', name: 'jumlah_dipinjam',searchable:false,orderable:false },
            { data: 'stok_tersedia', name: 'stok_tersedia',searchable:false,orderable:false },
            @if(auth()->user()->level == "admin")
            { data: 'aksi', name: 'aksi', orderable: false, searchable: false },
            @endif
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

