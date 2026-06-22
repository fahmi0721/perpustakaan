@extends('layouts.app')
@section('title','Data Peminjaman Buku')
@section('breadcrumb')
<div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
    <!--begin::Row-->
    <div class="row">
        <div class="col-sm-6"><h5 class="mb-2">Data Peminjaman Buku</h5></div>
        <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Data Peminjaman Buku</li>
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
                    <h5 class="mb-0">Data Peminjaman Buku</h5>
                    @if(auth()->user()->level == "admin")
                    <a href="{{ route('kelas.create') }}" class="btn btn-success btn-sm ms-auto">
                        <i class="fas fa-plus-square"></i> Create New
                    </a>
                    @endif
                </div>
                <div class="card-body">
                    <table id="tb_data" class="table table-bordered table-striped dt-responsive nowrap" style="width:100%">
                        <thead>
                            <tr>
                                <th width='5%'>No</th>
                                <th>Cover Buku</th>
                                <th>Nomor Tiket</th>
                                <th>Nama Siswa</th>
                                <th>Judul Buku</th>
                                <th>Tanggal Pinjaman</th>
                                <th>Tanggal Batas Pinjaman</th>
                                <th>Durasi Pinjaman</th>
                                <th>Tanggal Pengembalian</th>
                                <th>Status</th>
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

$(document).on('click', '.btn-bayar-denda', function () {
    let id = $(this).data('pinjaman_id');
    let no_tiket = $(this).data('no_tiket');
    let nominal_denda = $(this).data('nominal_denda');
    let jumlah_denda = $(this).data('jumlah_denda');

    Swal.fire({
        title: 'Pembayaran Denda Pinjaman',
        html: `
            <div class="text-start">
                <label class="form-label">No Tiket</label>
                <input type="text" class="form-control input-data mb-3" value="${no_tiket}" disabled>

                <label class="form-label">Jumlah Denda</label>
                <input type="text" class="form-control input-data mb-3" value="${jumlah_denda}" disabled>

                <label class="form-label">Tanggal Kembali</label>
                <input type="text" id="tgl_kembali" disabled name='tgl_kembali' value="{{ date('d M Y') }}" class="form-control input-data">
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Proses Bayar Denda',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#198754',
        cancelButtonColor: '#6c757d',
        didOpen: () => {
            flatpickr("#tgl_kembali", {
                altInput: true,
                altFormat: "d F Y",
                dateFormat: "Y-m-d",
                allowInput: false,
                locale: "id",
                defaultDate: "today"
            });
        },
        preConfirm: () => {
            const tglKembali = document.getElementById('tgl_kembali').value;

            if (!tglKembali) {
                Swal.showValidationMessage('Tanggal kembali wajib diisi');
                return false;
            }

            return tglKembali;
        }
    }).then((result) => {
        if (result.isConfirmed) {
            let tglKembali = result.value;

            $.ajax({
                url: "{{ route('denda.pinjaman.save') }}",   
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    tgl_kembali: tglKembali,
                    id: id,
                },
                beforeSend: function () {
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Mohon tunggu sebentar',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                },
                success: function (response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: response.messages,
                        timer: 2000,
                        showConfirmButton: false
                    });

                    $('#tb_data').DataTable().ajax.reload(null, false);
                },
                error: function (xhr) {
                    let message = 'Terjadi kesalahan saat memproses pengembalian.';

                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }

                    if (xhr.responseJSON && xhr.responseJSON.messages) {
                        message = xhr.responseJSON.messages;
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: message
                    });
                }
            });
        }
    });
});


$(document).on('click', '.btn-kembali', function () {
    let id = $(this).data('id');
    let noTiket = $(this).data('no_tiket');

    Swal.fire({
        title: 'Pengembalian Buku',
        html: `
            <div class="text-start">
                <label class="form-label">No Tiket</label>
                <input type="text" class="form-control mb-3" value="${noTiket}" readonly>

                <label class="form-label">Tanggal Kembali</label>
                <input type="text" id="tgl_kembali" name='tgl_kembali' class="form-control">
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Proses Pengembalian',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#198754',
        cancelButtonColor: '#6c757d',
        didOpen: () => {
            flatpickr("#tgl_kembali", {
                altInput: true,
                altFormat: "d F Y",
                dateFormat: "Y-m-d",
                allowInput: false,
                locale: "id",
                defaultDate: "today"
            });
        },
        preConfirm: () => {
            const tglKembali = document.getElementById('tgl_kembali').value;

            if (!tglKembali) {
                Swal.showValidationMessage('Tanggal kembali wajib diisi');
                return false;
            }

            return tglKembali;
        }
    }).then((result) => {
        if (result.isConfirmed) {
            let tglKembali = result.value;

            $.ajax({
                url: "{{ route('pinjaman-admin.pengembalian',"+id+") }}",   
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    tgl_kembali: tglKembali,
                    id: id
                },
                beforeSend: function () {
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Mohon tunggu sebentar',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                },
                success: function (response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    });

                    $('#tb_data').DataTable().ajax.reload(null, false);
                },
                error: function (xhr) {
                    let message = 'Terjadi kesalahan saat memproses pengembalian.';

                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }

                    if (xhr.responseJSON && xhr.responseJSON.messages) {
                        message = xhr.responseJSON.messages;
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: message
                    });
                }
            });
        }
    });
});

function approveData(id) {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: "Data peminjaman akan disetujui!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Setujui!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "{{ route('pinjaman-admin.approve', ':id') }}".replace(':id', id),
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    _method: "POST"
                },
                success: function(response) {
                    Swal.fire(
                        'Approved!',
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
                        'Terjadi kesalahan saat mengapprove data.',
                        'error'
                    );
                }
            });
        }
    });
}

function unapproveData(id) {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: "Data peminjaman approvalnya akan dibatalkan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Batalkan!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "{{ route('pinjaman-admin.unapprove', ':id') }}".replace(':id', id),
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    _method: "POST"
                },
                success: function(response) {
                    Swal.fire(
                        'Approved!',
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
                        'Terjadi kesalahan saat membatalkan approval data.',
                        'error'
                    );
                }
            });
        }
    });
}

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
                url: "{{ route('pinjaman-admin.delete', ':id') }}".replace(':id', id),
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
        ajax: "{{ route('pinjaman-admin') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', searchable:false,orderable:false},
            { data: 'cover', name: 'cover',searchable:false,orderable:false },
            { data: 'no_tiket', name: 'no_tiket' },
            { data: 'siswa', name: 'siswa' },
            { data: 'judul', name: 'judul' },
            { data: 'tgl_awal', name: 'tgl_awal' },
            { data: 'tgl_akhir', name: 'tgl_akhir' },
            { data: 'durasi_pinjam', name: 'durasi_pinjam' },
            { data: 'tgl_kembali', name: 'tgl_kembali' },
            { data: 'status', name: 'status' },
            @if(auth()->user()->level == "admin")
            { data: 'aksi', name: 'aksi', orderable: false, searchable: false },
            @endif
        ],
       
    });

}

</script>
@endsection

