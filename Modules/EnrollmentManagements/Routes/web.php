<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use Modules\EnrollmentManagements\Http\Controllers\DashboardController;
use Modules\EnrollmentManagements\Http\Controllers\EnrollmentCoaController;
use Modules\EnrollmentManagements\Http\Controllers\ImportController;
use Modules\EnrollmentManagements\Http\Controllers\InstallController;
use Modules\EnrollmentManagements\Http\Controllers\MasterDataController;
use Modules\EnrollmentManagements\Http\Controllers\MonitoringController;
use Modules\EnrollmentManagements\Http\Controllers\SettingsController;

Route::middleware('web', 'authh', 'auth', 'SetSessionData', 'language', 'timezone', 'AdminSidebarMenu')->prefix('enrollment')->group(function() {
    // -- Main
    Route::resource('/', \Modules\EnrollmentManagements\Http\Controllers\EnrollmentManagementsController::class);

    // -- Installer
    Route::get('install', [InstallController::class, 'index']);
    Route::get('/install/uninstall', [InstallController::class, 'uninstall']);
    Route::get('/install/update', [InstallController::class, 'update']);
    Route::get('set-local', []);

    // -- Dashboard
    Route::prefix('dashboard')->group(function () {
        Route::get('/', [DashboardController::class, 'index']);
    });

    // -- Master Data
    Route::prefix('master')->group(function () {
        Route::get('/', [MasterDataController::class, 'index']);
        Route::post('store', [MasterDataController::class, 'store']);
    });

    // -- Import Data
    Route::prefix('import')->group(function () {
        Route::get('/', [ImportController::class, 'index']);
        Route::post('store', [ImportController::class, 'store']);
        Route::get('invoice',[ImportController::class, 'invoice']);
        Route::post('store-invoice',[ImportController::class, 'storeinvoice']);
    });

    // -- Coa
    Route::prefix('coa')->group(function () {
        Route::get('/', [EnrollmentCoaController::class, 'index']);
        Route::post('store', [EnrollmentCoaController::class, 'store']);
    });

    // -- Get Grade
    Route::get('/enrollment-managements/grades', [EnrollmentCoaController::class, 'getGrade']);
    
    // -- Get Chart
    Route::get('/enrollment-managements/charts', [EnrollmentCoaController::class, 'getChart']);

    // -- Monitoring Data
    Route::prefix('monitoring')->group(function () {
        Route::get('/', [MonitoringController::class, 'index']);
        Route::get('get-invoice-details/{id}', [MonitoringController::class, 'getInvoiceDetails']);
    });

    // -- Settings Data
    Route::prefix('settings')->group(function () {
        Route::get('/', [SettingsController::class, 'index']);
        Route::get('/create', [SettingsController::class, 'create']);
        Route::post('/store', [SettingsController::class, 'store']);
        Route::get('/edit/{id}', [SettingsController::class, 'edit']);
        Route::put('/edit/{id}', [SettingsController::class, 'update']);
        Route::delete('/delete/{id}', [SettingsController::class, 'destroy']);
    });
});

