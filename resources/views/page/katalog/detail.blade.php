@extends('layouts.app')
@section('title','Detail Buku')
@section('breadcrumb')
<div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
    <!--begin::Row-->
    <div class="row">
        <div class="col-sm-6"><h5 class="mb-2">Detail Buku</h5></div>
        <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Detail Buku</li>
        </ol>
        </div>
    </div>
    <!--end::Row-->
    </div>
    <!--end::Container-->
</div>
@endsection
@section('content')
<div class="container py-5">

    <div class="mb-4">
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">
            ← Kembali ke Katalog
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="row g-0">

            {{-- Cover Buku --}}
            <div class="col-md-4 bg-light">
                @if (!empty($buku->cover))
                    <img src="/uploads/images/{{ $buku->cover }}"
                         alt="{{ $buku->judul }}"
                         class="img-fluid w-100 h-100"
                         style="object-fit: cover; min-height: 420px;">
                @else
                    <img src="/uploads/default_book.jpg"
                         alt="{{ $buku->judul }}"
                         class="img-fluid w-100 h-100"
                         style="object-fit: cover; min-height: 420px;">
                @endif
            </div>

            {{-- Informasi Buku --}}
            <div class="col-md-8">
                <div class="card-body p-4 p-md-5">

                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h3 class="fw-bold mb-2">
                                {{ $buku->judul }}
                            </h3>

                            <p class="text-muted mb-0">
                                Kode Buku: 
                                <span class="fw-semibold text-dark">
                                    {{ $buku->kode ?? '-' }}
                                </span>
                            </p>
                        </div>

                        @if ($buku->stok_buku->status_stok === "Tersedia")
                            <span class="badge bg-success rounded-pill px-3 py-2">
                                Tersedia
                            </span>
                        @else
                            <span class="badge bg-danger rounded-pill px-3 py-2">
                                Tidak Tersedia
                            </span>
                        @endif
                    </div>

                    <hr>

                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block">ISBN</small>
                            <div class="fw-semibold">
                                {{ $buku->isbn ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block">Penulis</small>
                            <div class="fw-semibold">
                                {{ $buku->penulis ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block">Penerbit</small>
                            <div class="fw-semibold">
                                {{ $buku->penerbit ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block">Tahun Terbit</small>
                            <div class="fw-semibold">
                                {{ $buku->tahun_terbit ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block">Jumlah Stok</small>
                            <div class="fw-semibold">
                                {{ $buku->jumlah_stok ?? 0 }}
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block">Stok Tersedia</small>
                            <div class="fw-semibold">
                                {{ $buku->stok_buku->stok_tersedia ?? 0 }}
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block">Kategori</small>
                            <div class="fw-semibold">
                                {{ $buku->kategori->nama ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block">Rak / Lokasi</small>
                            <div class="fw-semibold">
                                {{ $buku->rak->nama ?? '-' }}
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-bold">Deskripsi Buku</h6>
                        <p class="text-muted mb-0">
                            {{ $buku->deskripsi ?? 'Deskripsi buku belum tersedia.' }}
                        </p>
                    </div>

                    <div class="d-flex gap-2 flex-wrap">
                        @if ($buku->stok_buku->status_stok === "Tersedia")
                            <a href="javascript:void(0)"
                                data-bs-toggle="modal"
                                data-bs-target="#modalPinjamBuku"
                                class="btn btn-primary px-4">
                                Pinjam Buku
                            </a>
                        @else
                            <button class="btn btn-secondary px-4" disabled>
                                Buku Tidak Tersedia
                            </button>
                        @endif

                        <a href="{{ route('dashboard') }}" class="btn btn-outline-primary px-4">
                            Lihat Buku Lainnya
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>

</div>

<div class="modal fade" id="modalPinjamBuku" tabindex="-1" aria-labelledby="modalPinjamBukuLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">

            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalPinjamBukuLabel">
                    Konfirmasi Pinjam Buku
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="#" method="POST" id="form_data">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="buku_id" id='buku_id' value="{{ $buku->id }}">
                    <input type="hidden" name="siswa_id" id='siswa_id' value="{{ $siswa_id }}">

                    <div class="mb-3">
                        <label class="form-label">Judul Buku</label>
                        <input type="text"
                               class="form-control"
                               value="{{ $buku->judul }}"
                               readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kode Buku</label>
                        <input type="text"
                               class="form-control"
                               value="{{ $buku->kode ?? '-' }}"
                               readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">ISBN</label>
                        <input type="text"
                               class="form-control"
                               value="{{ $buku->isbn ?? '-' }}"
                               readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stok Tersedia</label>
                        <input type="text"
                               class="form-control"
                               value="{{ $buku->stok_tersedia ?? $buku->jumlah_stok }}"
                               readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Pengembalian</label>
                        <input type="text"
                               class="form-control"
                               name='tgl_akhir'
                               id="tgl_akhir"
                               placeholder='Tanggal Pengembalian'
                               >
                    </div>

                    <div class="alert alert-warning mb-0">
                        Apakah Anda yakin ingin meminjam buku ini?
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-outline-secondary"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button id="btn-submit" type="submit" class="btn btn-primary">
                        Ajukan Pinjaman
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
@section('js')
<script>
$(document).ready(function() {
    flatpickr("#tgl_akhir", {
        altInput: true,
        altFormat: "d F Y",
        dateFormat: "Y-m-d",
        allowInput: false,
        locale: "id",
        minDate: "today",
        defaultDate: "today"
    });
});



proses_data = function(){
    let iData = new FormData(document.getElementById("form_data"));
    $.ajax({
        type    : "POST",
        url     : "{{ route('pinjaman.save') }}",
        data    : iData,
        cache   : false,
        processData: false,
        contentType: false,
        beforeSend  : function (){
            $("#btn-submit").html("<i class='fa fa-spinner fa-spin'></i>  Ajukan Pinjaman..")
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
                $("#btn-submit").html("Ajukan Pinjaman")
                $("#btn-submit").prop("disabled",false);
                setTimeout(() => {
                    window.location.href = "{{ route('pinjaman-siswa') }}";
                }, 2000);
                
            }
        },
        error: function(e){
            console.log(e)
            $("#btn-submit").html("Ajukan Pinjaman")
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

