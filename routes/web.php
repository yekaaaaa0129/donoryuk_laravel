<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HospitalController;
use App\Http\Controllers\BloodStockController;
use App\Http\Controllers\AdminDonorController;
use App\Http\Controllers\DonorController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BloodRequestController;
use App\Http\Controllers\DonorPageController;

/*
|--------------------------------------------------------------------------
| PUBLIC PAGES
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => view('pages.index'));
Route::get('/about', fn () => view('pages.about'));
Route::get('/contact', fn () => view('pages.contact'));


Route::get('/detail-rumahsakit/{id}', fn ($id) => view('pages.detail-rumahsakit'));
Route::get('/konfirmasi-ambil', fn () => view('pages.konfirmasi-ambil'));
Route::get('/konfirmasi-pendaftaran-pendonor', fn () => view('pages.konfirmasi-pendaftaran-pendonor'));

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| DONOR (USER – LOGIN WAJIB)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/daftar-pendonor', [DonorController::class, 'showForm']);
    Route::post('/daftar-pendonor', [DonorController::class, 'store'])->name('donor.store');
});

/*
|--------------------------------------------------------------------------
| ADMIN (LOGIN + ROLE ADMIN DICEK DI CONTROLLER)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/admin/dashboard', [HospitalController::class, 'index']);

    Route::post('/admin/hospital', [HospitalController::class, 'store']);
    Route::delete('/admin/hospital/{id}', [HospitalController::class, 'destroy']);

    Route::post('/admin/blood-stock', [BloodStockController::class, 'store']);

    Route::get('/admin/donor', [AdminDonorController::class, 'index']);

    Route::post(
        '/admin/donor/{id}/approve',
        [AdminDonorController::class, 'approve']
    )->name('admin.donor.approve');

    Route::delete(
        '/admin/donor/{id}',
        [AdminDonorController::class, 'destroy']
    )->name('admin.donor.destroy');
});


/*
|--------------------------------------------------------------------------
| Req Darah
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/ambil-darah/{id}', [BloodRequestController::class, 'show']);
    Route::post('/ambil-darah/{id}', [BloodRequestController::class, 'store'])->name('ambil.darah');
});


/*
|--------------------------------------------------------------------------
| Donor Rumah sakit -  Darah
|--------------------------------------------------------------------------
*/
Route::get('/donor', [DonorPageController::class, 'index']);
