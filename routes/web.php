<?php

use App\Models\Pegawai;

Route::get('/pegawai', function () {
    return Pegawai::all();
});