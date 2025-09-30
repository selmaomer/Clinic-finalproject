<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminMajorController;
use App\Http\Controllers\Admin\AdminDoctorController;
use App\Http\Controllers\Admin\AdminDashboardController;

use App\Http\Controllers\Admin\AdminAppointmentController;
use App\Http\Controllers\Admin\AdminAppointmentControllerAdminAppointmentController;


Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
Route::prefix('doctor')->name('doctor.')->controller(AdminDoctorController::class)->group(function(){
    Route::get('/','index')->name('index');
    Route::get('/create','create')->name('create');
    Route::post('/store','store')->name('store');
  Route::get('/edit/{id}', 'edit')->name('edit');
   Route::put('/update/{id}','update')->name('update');
 Route::delete('/destroy/{doctor}', 'destroy')->name('destroy');
});
Route::prefix('major')->name('major.')->controller(AdminMajorController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/{major:slug}', 'show')->name('show');
    Route::get('/edit/{major:slug}', 'edit')->name('edit');
   Route::put('/update/{major:slug}', 'update')->name('update');
    Route::delete('/destroy/{major}', 'destroy')->name('destroy');
});
Route::prefix('appointment')->name('appointment.')->controller(AdminAppointmentController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/{appointment}', 'show')->name('show');
    Route::get('/edit/{appointment}', 'edit')->name('edit');
   Route::put('/update/{appointment}', 'update')->name('update');
    Route::delete('/destroy/{appointment}', 'destroy')->name('destroy');
});

});