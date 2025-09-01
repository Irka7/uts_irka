<?php

use App\Http\Controllers\PengajuanBarangController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::resource('pengajuan_barang', PengajuanBarangController::class);

Route::get('export/pengajuan', [PengajuanBarangController::class, 'exportData'])->name('export-pengajuan');
Route::post('import/pengajuan', [PengajuanBarangController::class, 'importData'])->name('import-pengajuan');
Route::get('/pdf', [PengajuanBarangController::class, 'exportPDF']);
