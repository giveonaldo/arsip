<?php

use App\Http\Controllers\ArsipController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\MasterController;
use App\Livewire\CreateProgramStudi;
use App\Livewire\CreateUser;
use App\Livewire\DaftarArsip;
use App\Livewire\ProgramStudiTable;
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

// Login route
Route::middleware('guest')->group(function () {
    Route::get('/login', [Controller::class, 'formLogin'])->name('login');
    Route::post('/login', [Controller::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {

    // Home
    Route::get('/', [Controller::class, 'indexHome'])->name('home');

    // Maintenance
    Route::get('/maintenance', [Controller::class, 'maintenance'])->name('maintenance');

    /**
     * Master Table Route
     */
    Route::prefix('/master-table')->group(function () {
        Route::get('/', [MasterController::class, 'index'])->name('master.index');

        // Admin
        Route::get('/user-register', CreateUser::class)->name('user.register');
        Route::get('/user-edit/{id}', [MasterController::class, 'editAdmin'])->name('user.update');
        Route::put('/user-update/{id}', [MasterController::class, 'updateAdmin'])->name('user.edit');
        Route::get('/user-profile', [Controller::class, 'showUser'])->name('user.profile');

        // Program Studi
        Route::prefix('/program-studi')->group(function() {
            Route::get('/', ProgramStudiTable::class)->name('programStudi.index');
            Route::get('/create', CreateProgramStudi::class)->name('create.programStudi');
            Route::post('/store',[MasterController::class, 'storeProgramStudi'])->name('store.programStudi');
            Route::get('/edit/{id}',[MasterController::class, 'editProgramStudi'])->name('edit.programStudi');
            Route::put('/update/{id}', [MasterController::class, 'updateProgramStudi'])->name('update.programStudi');
        });

        // Staff
        Route::prefix('/staff')->group(function() {
            Route::get('/', [MasterController::class, 'createStaff'])->name('create.staff');
            Route::post('/post', [MasterController::class, 'storeStaff'])->name('store.staff');
            Route::get('/edit/{id}', [MasterController::class, 'editStaff'])->name('edit.staff');
            Route::put('/update/{id}', [MasterController::class, 'updateStaff'])->name('update.staff');
        });

        // Jenis Dokumen
        Route::prefix('/jenis-dokumen')->group(function() {
            Route::get('/', [MasterController::class, 'createJenisDoc'])->name('create.subKategori');
            Route::post('/post', [MasterController::class, 'storeJenisDoc'])->name('store.subKategori');
            Route::get('/edit/{id}', [MasterController::class, 'editJenisDoc'])->name('edit.subKategori');
            Route::put('/update/{id}',[MasterController::class, 'updateJenisDoc'])->name('update.subKategori');
        });

        // Akreditasi
        Route::prefix('/akreditasi')->group(function() {
            Route::post('/post', [MasterController::class, 'storeAkreditasi'])->name('store.akreditasi');
            Route::get('/create', [MasterController::class, 'createAkreditasi'])->name('create.akreditasi');
            Route::get('/edit/{id}', [MasterController::class, 'editAkreditasi'])->name('edit.akreditasi');
            Route::put('/update/{id}', [MasterController::class, 'updateAkreditasi'])->name('update.akreditasi');
        });

        // Sub Akreditasi
        Route::prefix('/sub-akreditasi')->group(function() {
            Route::get('/create', [MasterController::class, 'createSubAkreditasi'])->name('subAkre.create');
            Route::post('/post', [MasterController::class, 'storeSubAkreditasi'])->name('subAkre.store');
            Route::get('/edit/{id}', [MasterController::class, 'editSubAkreditasi'])->name('subAkre.edit');
            Route::put('/update/{id}', [MasterController::class, 'updateSubAkreditasi'])->name('subAkre.update');
        });
    });

    // Logout method
    Route::post('/logout', [Controller::class, 'logout'])->name('logout');

    // Route Unggah Arsip
    Route::prefix('/unggah-arsip')->group(function() {
        Route::get('/', [ArsipController::class, 'indexUnggah'])->name('unggah-arsip');
        Route::get('/{slug}', [ArsipController::class, 'createUnggah'])->name('unggah-arsip.form');
        Route::post('/post', [ArsipController::class, 'storeArsip'])->name('arsip.store')->middleware('throttle:unggah-arsip');
        Route::get('/temp', [ArsipController::class, 'uploadTemp'])->name('arsip.upload.temp');
    });

    // Daftar Arsip
    Route::prefix('/daftar-arsip')->group(function() {
        Route::get('/', DaftarArsip::class)->name('daftar-arsip');
        Route::get('/{id}', [ArsipController::class, 'showArsip'])->name('daftar-arsip.show');
        Route::get('/edit/{id}', [ArsipController::class, 'editArsip'])->name('daftar-arsip.edit');
        Route::put('/update/{id}', [ArsipController::class, 'updateArsip'])->name('daftar-arsip.update');
        Route::get('/view/{id}', [ArsipController::class, 'viewPdf'])->name('arsip.view');
        Route::get('/download/{id}', [ArsipController::class, 'download'])->name('arsip.download');
    });
    Route::delete('/arsip/{id}', [ArsipController::class, 'destroy'])->name('arsip.destroy');

});


// Testing route
if (app()->environment('testing')) {
    Route::get('/picu-error-500', function () {
        abort(500, 'Error sengaja dibuat untuk testing.');
    });
}
