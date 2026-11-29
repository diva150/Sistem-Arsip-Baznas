<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ArsipFileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TableExcelController;
use App\Http\Controllers\BatchDeleteController;

// Admin Controllers
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Admin\BerandaController;
use App\Http\Controllers\Bidang1\PelaporanPengumpulanController;
use App\Http\Controllers\Bidang2\ArsipSpjController;

// Bidang 1 Controllers
use App\Http\Controllers\Bidang1\PenerimaanController;
use App\Http\Controllers\Bidang1\InfakController;
use App\Http\Controllers\Bidang1\OpdController;
use App\Http\Controllers\Bidang1\ZakatFitrahController;
use App\Http\Controllers\Bidang1\MuzakiController;
use App\Http\Controllers\Bidang1\KonfirmasiMuzakiController;
use App\Http\Controllers\Bidang1\PerencanaanController;

// Bidang 2 Controllers
use App\Http\Controllers\Bidang2\ArsipPendistribusianController;
use App\Http\Controllers\Bidang2\ArsipPendayagunaanController;
use App\Http\Controllers\Bidang2\ArsipDataMasterController;
use App\Http\Controllers\Bidang2\BerkasProgramDayagunaController;

// Bidang 3 Controllers
use App\Http\Controllers\Bidang3\RkatController;
use App\Http\Controllers\Bidang3\AsnafController;
use App\Http\Controllers\Bidang3\ProgramController;
use App\Http\Controllers\Bidang3\InfakTerikatController;
use App\Http\Controllers\Bidang3\AmilController;
use App\Http\Controllers\Bidang3\LaporanController;

// Bidang 4 Controllers
use App\Http\Controllers\Bidang4\SuratMasukController;
use App\Http\Controllers\Bidang4\SuratKeluarController;
use App\Http\Controllers\Bidang4\DisposisiController;
use App\Http\Controllers\Bidang4\DokumenAdministrasiController;

/*
|--------------------------------------------------------------------------
| Web Routes - SIAPZ BAZNAS Kota Gorontalo
|--------------------------------------------------------------------------
*/

// Redirect Root directly to Login Page
Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/login/quick-login', [AuthController::class, 'quickLogin'])->name('login.quick');
Route::post('/login/forget-device', [AuthController::class, 'forgetDevice'])->name('login.forget-device');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected Routes
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('arsip-file/{path}', [ArsipFileController::class, 'show'])->where('path', '.*')->name('arsip.file');
    Route::get('excel/{resource}', [TableExcelController::class, 'export'])->name('excel.export');
    Route::post('excel/{resource}', [TableExcelController::class, 'import'])->name('excel.import');
    Route::post('batch-delete/{resource}', [BatchDeleteController::class, 'destroy'])->name('batch-delete.destroy');
    Route::get('excel-report/{report}', [TableExcelController::class, 'exportReport'])->name('excel.report');
    Route::get('word/{resource}/{id}', [TableExcelController::class, 'word'])->name('word.index');
    Route::post('word/{resource}/{id}', [TableExcelController::class, 'uploadWord'])->name('word.upload');
    Route::get('word/{resource}/{id}/file/{file}', [TableExcelController::class, 'downloadWord'])->name('word.download');
    Route::get('arsip-spj', [ArsipSpjController::class, 'spj'])->middleware('role:ketua,waka_2,waka_3,pelaksana_pendistribusian,pelaksana_pendayagunaan,pelaksana_keuangan,pelaksana_pelaporan_keuangan')->name('bidang2.spj.index');

    // SPJ Word Export/Import & Multi-Photo Generator Routes
    Route::post('arsip-spj/generate-word', [ArsipSpjController::class, 'generateSpjDocx'])->middleware('bidang.access:2')->name('bidang2.spj.generate-word');
    Route::get('arsip-spj/{module}/{id}/export-word', [ArsipSpjController::class, 'exportWord'])->middleware('bidang.access:2')->name('bidang2.spj.export-word');
    Route::post('arsip-spj/{module}/{id}/import-word', [ArsipSpjController::class, 'importWord'])->middleware('bidang.access:2')->name('bidang2.spj.import-word');
    Route::get('arsip-spj/{module}/{id}/word-file/{file}', [ArsipSpjController::class, 'downloadSpjWord'])->middleware('bidang.access:2')->name('bidang2.spj.download-word');

    Route::middleware('role:waka_2')->prefix('waka-2')->name('waka2.')->group(function () {
        Route::get('disposisi', [DisposisiController::class, 'index'])->name('disposisi.index');
        Route::get('disposisi/export-excel', [DisposisiController::class, 'exportExcel'])->name('disposisi.export-excel');
        Route::post('disposisi/import-word', [DisposisiController::class, 'importWord'])->name('disposisi.import-word');
        Route::get('disposisi/{disposisi}', [DisposisiController::class, 'show'])->name('disposisi.show');
        Route::delete('disposisi/{disposisi}', [DisposisiController::class, 'destroy'])->name('disposisi.destroy');
        Route::get('mustahik', [ArsipSpjController::class, 'mustahik'])->name('mustahik.index')->middleware('bidang.access:2');
    });

    // -------------------------------------------------------------
    // Pengaturan Sistem (Khusus Admin)
    // -------------------------------------------------------------
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);
        Route::get('logs', [LogController::class, 'index'])->name('logs.index');
        Route::get('beranda', [BerandaController::class, 'edit'])->name('beranda.edit');
        Route::put('beranda', [BerandaController::class, 'update'])->name('beranda.update');
    });

    // -------------------------------------------------------------
    // Bidang 1: Pengumpulan & Penerimaan
    // -------------------------------------------------------------
    Route::middleware('bidang.access:1')->prefix('bidang-1')->name('bidang1.')->group(function () {
        Route::get('penerimaan/print', [PenerimaanController::class, 'print'])->name('penerimaan.print');
        Route::post('penerimaan/import-flexible', [PenerimaanController::class, 'importFlexible'])->name('penerimaan.import-flexible');
        Route::resource('penerimaan', PenerimaanController::class);
        Route::get('infak/export', [InfakController::class, 'export'])->name('infak.export');
        Route::post('infak/import-flexible', [InfakController::class, 'importFlexible'])->name('infak.import-flexible');
        Route::resource('infak', InfakController::class)->except(['show']);
        Route::post('opd/import-flexible', [OpdController::class, 'importFlexible'])->name('opd.import-flexible');
        Route::resource('opd', OpdController::class)->except(['show']);
        Route::post('fitrah/import-flexible', [ZakatFitrahController::class, 'importFlexible'])->name('fitrah.import-flexible');
        Route::resource('fitrah', ZakatFitrahController::class)->except(['show']);
        Route::post('muzaki/sync', [MuzakiController::class, 'syncFromAllTablesAction'])->name('muzaki.sync');
        Route::resource('muzaki', MuzakiController::class);
        Route::resource('konfirmasi', KonfirmasiMuzakiController::class)->except(['show']);
        Route::resource('perencanaan', PerencanaanController::class)->except(['show']);
        Route::get('pelaporan-pengumpulan', [PelaporanPengumpulanController::class, 'index'])->name('pelaporan-pengumpulan.index');
        Route::get('pelaporan-pengumpulan/{source_type}/{source_id}/konfirmasi', [PelaporanPengumpulanController::class, 'create'])->name('pelaporan-pengumpulan.create');
        Route::post('pelaporan-pengumpulan/{source_type}/{source_id}/konfirmasi', [PelaporanPengumpulanController::class, 'store'])->name('pelaporan-pengumpulan.store');
        Route::get('pelaporan-pengumpulan/{source_type}/{source_id}/riwayat', [PelaporanPengumpulanController::class, 'history'])->name('pelaporan-pengumpulan.history');
    });

    // -------------------------------------------------------------
    // Bidang 2: Pendistribusian & Pendayagunaan
    // -------------------------------------------------------------
    Route::middleware('bidang.access:2')->prefix('bidang-2')->name('bidang2.')->group(function () {
        Route::get('mustahik', [ArsipSpjController::class, 'mustahik'])->middleware('role:admin,ketua,waka_2,pelaksana_pendistribusian,pelaksana_pendayagunaan,pelaksana_keuangan,pelaksana_pelaporan_keuangan')->name('mustahik.index');
        Route::resource('pendistribusian', ArsipPendistribusianController::class);
        Route::resource('pendayagunaan', ArsipPendayagunaanController::class);

        // File & Tabel Pendukung Program Pendayagunaan (Ekonomi, Kesehatan, Pendidikan)
        Route::prefix('berkas-program')->name('berkas-program.')->group(function () {
            Route::get('/', [BerkasProgramDayagunaController::class, 'index'])->name('index');
            Route::post('/sync-mustahik', [BerkasProgramDayagunaController::class, 'syncFromMustahik'])->name('sync-mustahik');
            Route::post('/table', [BerkasProgramDayagunaController::class, 'storeTable'])->name('table.store');
            Route::delete('/table/{table}', [BerkasProgramDayagunaController::class, 'destroyTable'])->name('table.destroy');
            Route::post('/import-excel', [BerkasProgramDayagunaController::class, 'importExcel'])->name('import-excel');
            Route::post('/import-word', [BerkasProgramDayagunaController::class, 'importWord'])->name('import-word');
            Route::get('/table/{table}/export', [BerkasProgramDayagunaController::class, 'exportTable'])->name('table.export');
            Route::post('/table/{table}/baris', [BerkasProgramDayagunaController::class, 'storeBaris'])->name('baris.store');
            Route::get('/table/{table}/baris/{baris}/rincian-bahan', [BerkasProgramDayagunaController::class, 'showRincianBahan'])->name('baris.rincian');
            Route::post('/table/{table}/baris/{baris}/rincian-bahan', [BerkasProgramDayagunaController::class, 'saveRincianBahan'])->name('baris.rincian.save');
            Route::get('/table/{table}/baris/{baris}/export-excel', [BerkasProgramDayagunaController::class, 'exportRowExcel'])->name('baris.export-excel');
            Route::put('/table/{table}/baris/{baris}', [BerkasProgramDayagunaController::class, 'updateBaris'])->name('baris.update');
            Route::delete('/table/{table}/baris/{baris}', [BerkasProgramDayagunaController::class, 'destroyBaris'])->name('baris.destroy');
            Route::post('/table/{table}/baris-batch-delete', [BerkasProgramDayagunaController::class, 'batchDeleteBaris'])->name('baris.batch-delete');
            Route::post('/table/{table}/baris/{baris}/import-word', [BerkasProgramDayagunaController::class, 'importRowWord'])->name('baris.import-word');
            Route::get('/table/{table}/baris/{baris}/export-word', [BerkasProgramDayagunaController::class, 'exportRowWord'])->name('baris.export-word');
            Route::get('/word-file/{file}/download', [BerkasProgramDayagunaController::class, 'downloadWordFile'])->name('word.download');
            Route::delete('/word-file/{file}', [BerkasProgramDayagunaController::class, 'destroyWordFile'])->name('word.destroy');
        });
    });

    // -------------------------------------------------------------
    // Arsip Data Master (Fleksibel — kolom menyesuaikan file Excel, dapat diakses semua role)
    // -------------------------------------------------------------
    Route::prefix('bidang-2')->name('bidang2.')->group(function () {
        Route::get('data-master/export', [ArsipDataMasterController::class, 'export'])->name('data-master.export');
        Route::post('data-master/import-flexible', [ArsipDataMasterController::class, 'importFlexible'])->name('data-master.import-flexible');
        Route::post('data-master/import-word', [ArsipDataMasterController::class, 'importWord'])->name('data-master.import-word');
        Route::post('data-master/store-manual', [ArsipDataMasterController::class, 'storeManualTable'])->name('data-master.store-manual');
        Route::get('data-master/{dataMaster}/export-word', [ArsipDataMasterController::class, 'exportWord'])->name('data-master.export-word');
        Route::post('data-master/{dataMaster}/import-word-rows', [ArsipDataMasterController::class, 'importWordRows'])->name('data-master.import-word-rows');
        Route::resource('data-master', ArsipDataMasterController::class);
        Route::post('data-master/{dataMaster}/baris', [ArsipDataMasterController::class, 'storeBaris'])->name('data-master.baris.store');
        Route::get('data-master/{dataMaster}/baris/{baris}/export-word', [ArsipDataMasterController::class, 'exportBarisWord'])->name('data-master.baris.export-word');
        Route::get('data-master/{dataMaster}/baris/{baris}/edit', [ArsipDataMasterController::class, 'editBaris'])->name('data-master.baris.edit');
        Route::put('data-master/{dataMaster}/baris/{baris}', [ArsipDataMasterController::class, 'updateBaris'])->name('data-master.baris.update');
        Route::delete('data-master/{dataMaster}/baris/{baris}', [ArsipDataMasterController::class, 'destroyBaris'])->name('data-master.baris.destroy');
    });

    // -------------------------------------------------------------
    // Bidang 3: Keuangan & Pelaporan
    // -------------------------------------------------------------
    Route::middleware('bidang.access:3')->prefix('bidang-3')->name('bidang3.')->group(function () {
        // RKAT
        Route::get('rkat', [RkatController::class, 'index'])->name('rkat.index');
        Route::get('rkat/{tahun}/edit', [RkatController::class, 'edit'])->name('rkat.edit');
        Route::put('rkat/{tahun}', [RkatController::class, 'update'])->name('rkat.update');
        Route::put('rkat/{tahun}/item', [RkatController::class, 'updateItem'])->name('rkat.update-item');

        // Asnaf (Integrasi B2)
        Route::get('asnaf', [AsnafController::class, 'index'])->name('asnaf.index');

        // 5 Program BAZNAS (Integrasi B2)
        Route::get('program', [ProgramController::class, 'index'])->name('program.index');

        // Buku Pembantu Infak Terikat (Integrasi B1 & B2)
        Route::get('infak-terikat', [InfakTerikatController::class, 'index'])->name('infak-terikat.index');

        // Kas & Bank Amil
        Route::post('amil/akun', [AmilController::class, 'storeAkun'])->name('amil.store-akun');
        Route::resource('amil', AmilController::class)->except(['show']);

        // Laporan Keuangan Komprehensif & Cetak
        Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
        Route::get('laporan/export-word', [LaporanController::class, 'exportWord'])->name('laporan.export-word');
    });

    // -------------------------------------------------------------
    // Bidang 4: Administrasi & Persuratan
    // -------------------------------------------------------------
    Route::middleware('bidang.access:4')->prefix('bidang-4')->name('bidang4.')->group(function () {
        // Surat Masuk — Export/Import Excel & Word
        Route::get('surat-masuk/export-excel', [SuratMasukController::class, 'exportExcel'])->name('surat-masuk.export-excel');
        Route::get('surat-masuk/export-word', [SuratMasukController::class, 'exportWord'])->name('surat-masuk.export-word');
        Route::get('surat-masuk/{suratMasuk}/export-word', [SuratMasukController::class, 'exportItemWord'])->name('surat-masuk.item-word');
        Route::post('surat-masuk/import-word', [SuratMasukController::class, 'importWord'])->name('surat-masuk.import-word');

        // Surat Keluar — Export/Import Excel & Word
        Route::get('surat-keluar/export-excel', [SuratKeluarController::class, 'exportExcel'])->name('surat-keluar.export-excel');
        Route::get('surat-keluar/export-word', [SuratKeluarController::class, 'exportWord'])->name('surat-keluar.export-word');
        Route::get('surat-keluar/{suratKeluar}/export-word', [SuratKeluarController::class, 'exportItemWord'])->name('surat-keluar.item-word');
        Route::post('surat-keluar/import-word', [SuratKeluarController::class, 'importWord'])->name('surat-keluar.import-word');

        // Disposisi — Export/Import Excel & Word
        Route::get('disposisi/export-excel', [DisposisiController::class, 'exportExcel'])->name('disposisi.export-excel');
        Route::get('disposisi/export-word', [DisposisiController::class, 'exportWord'])->name('disposisi.export-word');
        Route::get('disposisi/{disposisi}/export-word', [DisposisiController::class, 'exportItemWord'])->name('disposisi.item-word');
        Route::post('disposisi/import-word', [DisposisiController::class, 'importWord'])->name('disposisi.import-word');

        // Dokumen Administrasi — Export/Import Excel & Word
        Route::get('dokumen/export-excel', [DokumenAdministrasiController::class, 'exportExcel'])->name('dokumen.export-excel');
        Route::get('dokumen/export-word', [DokumenAdministrasiController::class, 'exportWord'])->name('dokumen.export-word');
        Route::get('dokumen/{dokumen}/export-word', [DokumenAdministrasiController::class, 'exportItemWord'])->name('dokumen.item-word');
        Route::post('dokumen/import-word', [DokumenAdministrasiController::class, 'importWord'])->name('dokumen.import-word');

        Route::resource('surat-masuk', SuratMasukController::class);
        Route::resource('surat-keluar', SuratKeluarController::class);
        Route::resource('disposisi', DisposisiController::class);
        Route::resource('dokumen', DokumenAdministrasiController::class);
    });

});
