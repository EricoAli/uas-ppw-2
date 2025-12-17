<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PekerjaanController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('index');

Route::controller(PekerjaanController::class)->group(function () {
    Route::get('/pekerjaan', 'index')->name('pekerjaan.index');
    Route::get('/pekerjaan/tambah', 'add')->name('pekerjaan.add');
    Route::post('/pekerjaan/simpan', 'store')->name('pekerjaan.store');
    Route::get('/pekerjaan/edit/{id}', 'edit')->name('pekerjaan.edit');
    Route::post('/pekerjaan/update', 'update')->name('pekerjaan.update');
    Route::delete('/pekerjaan/hapus/{id}', 'destroy')->name('pekerjaan.destroy');
});

Route::controller(PegawaiController::class)->group(function () {
    Route::get('/pegawai', 'index')->name('pegawai.index');
    Route::get('/pegawai/tambah', 'add')->name('pegawai.add');
    Route::post('/pegawai/simpan', 'store')->name('pegawai.store');
    Route::get('/pegawai/edit/{id}', 'edit')->name('pegawai.edit');
    Route::post('/pegawai/update', 'update')->name('pegawai.update');
    Route::delete('/pegawai/hapus/{id}', 'destroy')->name('pegawai.destroy');
});