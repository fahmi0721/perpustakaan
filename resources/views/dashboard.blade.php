{{-- resources/views/dashboard/keuangan.blade.php --}}
@extends('layouts.app')

@section('title','Dashboard Keuangan')

@section('css')

@endsection

@section('content')
<div class="container-fluid">
    <div class="mb-3 align-items-center mt-4">
    <center><h4 class="mb-0">SISTEM INFORMASI MANAJEMEN PERPUSTAKAAN BERBASIS DIGITAL</h4> <h5>PADA SMPN 1 BATUATAS KABUPATEN BUTON SELATAN</h5>
    @if(auth()->user()->level == "siswa")
        @include('dashboard.siswa')
    @endif
</div>
@endsection

@section('js')
<script>

</script>
@endsection
