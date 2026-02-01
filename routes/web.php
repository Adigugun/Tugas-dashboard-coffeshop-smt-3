<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\MenuKaryawanController;
use App\Http\Controllers\JobdeskController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sini kamu bisa mendaftarkan semua route web aplikasi kamu.
| Route akan diproses oleh RouteServiceProvider dan diberi middleware "web".
|
*/

// Halaman default Laravel
Route::get('/', function () {
    return view('welcome');
})-> name ('welcome');

//Login
Route::get('login',[AuthController::class,'login'])->name('login');
Route::post('login',[AuthController::class,'loginProses'])->name('loginProses');

//logout
Route::get('logout',[AuthController::class,'logout'])->name('logout');

Route::middleware('checkLogin')->group(function () {

    // dashboard
    Route::get('dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // user
    Route::get('user', [UserController::class, 'index'])
        ->name('user');
    Route::get('user/create', [UserController::class, 'create'])
        ->name('userCreate');
    Route::post('user/store', [UserController::class, 'store'])
        ->name('userStore');
    Route::get('user/edit/{id}', [UserController::class, 'edit'])
        ->name('userEdit');
    Route::post('user/update/{id}', [UserController::class, 'update'])
        ->name('userUpdate');
    Route::delete('user/destroy/{id}', [UserController::class, 'destroy'])
        ->name('userDestroy');

    // tugas    
    Route::get('/jobdesk', [JobdeskController::class, 'index'])
        ->name('jobdesk');
    Route::get('jobdesk/create', [JobdeskController::class, 'create'])
        ->name('jobdeskCreate'); 
    Route::post('jobdesk/store', [JobdeskController::class, 'store'])
        ->name('jobdeskStore');  
    Route::delete('/jobdesk/{id}', [JobdeskController::class, 'destroy'])
    ->name('jobdeskDestroy'); 

    // menu
    Route::get('menu', [MenuController::class, 'index'])
        ->name('menu');
    Route::get('menu/create', [MenuController::class, 'create'])
        ->name('menuCreate');
    Route::post('menu/store', [MenuController::class, 'store'])
        ->name('menuStore');
    Route::delete('/menu/{id}', [MenuController::class, 'destroy'])
    ->name('menuDestroy');

    // menu karyawan
        Route::get('menuKaryawan', [MenuKaryawanController::class, 'index'])
        ->name('menuKaryawan');

});

