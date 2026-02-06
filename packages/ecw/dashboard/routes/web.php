<?php

use Illuminate\Support\Facades\Route;
use ecw\dashboard\Http\Controllers\ProjektController;
use ecw\dashboard\Http\Controllers\ProjektListeController;
use ecw\dashboard\Http\Controllers\ProjektverzeichnisController;
use ecw\dashboard\Http\Controllers\MysqlLoginController;
use ecw\dashboard\Http\Controllers\ServerInfoController;
use ecw\dashboard\Http\Controllers\DbBackupController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/


Route::middleware(['web', 'auth.basic'])->group(function () {
    Route::get('/home', function () {
        return view('home.welcome');
    })->name('home');

    Route::get('/projekte', [ProjektListeController::class, 'liste'])->name('projekte.index');
    Route::get('/projekte/information', [ProjektListeController::class, 'info'])->name('projekte.information');
    Route::prefix('projekte')->name('projekte.')->group(function () {
        Route::get('/create', [ProjektController::class, 'create'])->name('create');
        Route::post('/store', [ProjektController::class, 'store'])->name('store');
        Route::get('/{projekt}/edit', [ProjektController::class, 'edit'])->name('edit');
        Route::put('/{projekt}', [ProjektController::class, 'update'])->name('update');
        Route::delete('/{projekt}', [ProjektController::class, 'destroy'])->name('destroy');
    });
    Route::prefix('projektverzeichnis')->name('projektverzeichnis.')->group(function () {
        Route::get('/create', [ProjektverzeichnisController::class, 'create'])->name('create');
        Route::post('/store', [ProjektverzeichnisController::class, 'store'])->name('store');
        Route::get('/{projektverzeichnis}/edit', [ProjektverzeichnisController::class, 'edit'])->name('edit');
        Route::put('/{projektverzeichnis}', [ProjektverzeichnisController::class, 'update'])->name('update');
        Route::delete('/{projektverzeichnis}', [ProjektverzeichnisController::class, 'destroy'])->name('destroy');
    });
    Route::prefix('mysql-logins')->name('mysql-logins.')->group(function () {
        Route::get('/list', [MysqlLoginController::class, 'index'])->name('index');
        Route::get('/create', [MysqlLoginController::class, 'create'])->name('create');
        Route::post('/store', [MysqlLoginController::class, 'store'])->name('store');
        Route::get('/{mysqlLogin}/edit', [MysqlLoginController::class, 'edit'])->name('edit');
        Route::put('/{mysqlLogin}', [MysqlLoginController::class, 'update'])->name('update');
        Route::delete('/{mysqlLogin}', [MysqlLoginController::class, 'destroy'])->name('destroy');
    });
    Route::prefix('server-info')->name('server-info.')->group(function () {
        Route::post('/single', [ServerInfoController::class, 'getServerInfo'])->name('get');
        Route::post('/all', [ServerInfoController::class, 'getAllServerInfo'])->name('get-all');
    });
    Route::prefix('db-backups')->name('db-backups.')->group(function () {
        Route::get('/list', [DbBackupController::class, 'index'])->name('index');
        Route::post('/create', [DbBackupController::class, 'createBackup'])->name('create');
        Route::post('/restore', [DbBackupController::class, 'restoreBackup'])->name('restore');
        Route::post('/delete', [DbBackupController::class, 'deleteBackup'])->name('delete');
    });
    
});