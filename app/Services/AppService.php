<?php

use App\Models\Pengaturan;

if (!function_exists('AppService')) {
    function getNamaAplikasi()
    {
        return Pengaturan::value("nama_sistem") ?? 'Aplikasi';
    }
}



?>