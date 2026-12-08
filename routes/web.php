<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\MarginController;
use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\KartuStokController;


Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard.index');
});

// ROUTE BARANG
Route::get('/barang', [BarangController::class, 'index']);
Route::get('/barang/tambah', [BarangController::class, 'create']);
Route::post('/barang/simpan', [BarangController::class, 'store']);
Route::get('/barang/ubah/{id}', [BarangController::class, 'edit']);
Route::put('/barang/update/{id}', [BarangController::class, 'update']);
Route::delete('/barang/hapus/{id}', [BarangController::class, 'destroy']);

// ROUTE SATUAN
Route::get('/satuan', [SatuanController::class, 'index']);
Route::get('/satuan/tambah', [SatuanController::class, 'create']);
Route::post('/satuan/simpan', [SatuanController::class, 'store']);
Route::get('/satuan/ubah/{id}', [SatuanController::class, 'edit']);
Route::put('/satuan/update/{id}', [SatuanController::class, 'update']);
Route::delete('/satuan/hapus/{id}', [SatuanController::class, 'destroy']);

// ROUTE VENDOR
Route::get('/vendor', [VendorController::class, 'index']);
Route::get('/vendor/tambah', [VendorController::class, 'create']);
Route::post('/vendor/simpan', [VendorController::class, 'store']);
Route::get('/vendor/ubah/{id}', [VendorController::class, 'edit']);
Route::put('/vendor/update/{id}', [VendorController::class, 'update']);
Route::delete('/vendor/hapus/{id}', [VendorController::class, 'destroy']);

// ROUTE USER
Route::get('/user', [UserController::class, 'index']);
Route::get('/user/tambah', [UserController::class, 'create']);
Route::post('/user/simpan', [UserController::class, 'store']);
Route::get('/user/ubah/{id}', [UserController::class, 'edit']);
Route::put('/user/update/{id}', [UserController::class, 'update']);
Route::delete('/user/hapus/{id}', [UserController::class, 'destroy']);

// ROUTE ROLE
Route::get('/role', [RoleController::class, 'index']);
Route::get('/role/tambah', [RoleController::class, 'create']);
Route::post('/role/simpan', [RoleController::class, 'store']);
Route::get('/role/ubah/{id}', [RoleController::class, 'edit']);
Route::put('/role/update/{id}', [RoleController::class, 'update']);
Route::delete('/role/hapus/{id}', [RoleController::class, 'destroy']);

// ROUTE MARGIN PENJUALAN
Route::get('/margin', [MarginController::class, 'index']);
Route::get('/margin/tambah', [MarginController::class, 'create']);
Route::post('/margin/simpan', [MarginController::class, 'store']);
Route::get('/margin/ubah/{id}', [MarginController::class, 'edit']);
Route::put('/margin/update/{id}', [MarginController::class, 'update']);
Route::delete('/margin/hapus/{id}', [MarginController::class, 'destroy']);

// ROUTE PENGADAAN
Route::get('/pengadaan', [PengadaanController::class, 'index']);
Route::get('/pengadaan/tambah', [PengadaanController::class, 'create']);
Route::post('/pengadaan/simpan', [PengadaanController::class, 'store']);
Route::get('/pengadaan/detail/{id}', [PengadaanController::class, 'show']);
Route::put('/pengadaan/persetujuan/{id}', [PengadaanController::class, 'persetujuan']);

// ROUTE DETAIL PENGADAAN
Route::get('/pengadaan/{id}/detail/tambah', [PengadaanController::class, 'createDetail']);
Route::post('/pengadaan/{id}/detail/simpan', [PengadaanController::class, 'storeDetail']);
Route::get('/pengadaan/{id}/detail/ubah/{iddetail}', [PengadaanController::class, 'editDetail']);
Route::put('/pengadaan/{id}/detail/update/{iddetail}', [PengadaanController::class, 'updateDetail']);
Route::delete('/pengadaan/{id}/detail/hapus/{iddetail}', [PengadaanController::class, 'destroyDetail']);

// ROUTE Penerimaan
Route::get('/penerimaan',
    [PenerimaanController::class, 'index']);
Route::get('/penerimaan/tambah',
    [PenerimaanController::class, 'create']);
Route::get('/penerimaan/konfirmasi',
    [PenerimaanController::class, 'konfirmasi']);
Route::post('/penerimaan/simpan',
    [PenerimaanController::class, 'store']);

// penjualaan
Route::get('/penjualan', [PenjualanController::class, 'index']);
Route::get('/penjualan/tambah', [PenjualanController::class, 'create']);
Route::post('/penjualan/simpan', [PenjualanController::class, 'store']);
Route::get('/penjualan/nota/{id}', [PenjualanController::class, 'nota']);

// kartu stcok
Route::get('/kartu-stok', [KartuStokController::class, 'index']);
