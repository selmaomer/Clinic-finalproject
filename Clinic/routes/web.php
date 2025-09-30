<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\MajorController;
use App\Http\Controllers\Front\DoctorController;
use App\Http\Controllers\Front\ContactController;
use App\Http\Controllers\Front\AppointmentController;

Route::get('/',[HomeController::class,"index"])->name("home") ;
Route::get('/majors', [MajorController::class,"index"])->name("front.majors.index");
Route::get('/doctors', [DoctorController::class,"index"])->name("front.doctors.index"); 
Route::get('doctors/show/{doctor}',[DoctorController::class,"show"])->name("front.doctors.show");


Route::post('/doctors/appointments',[AppointmentController::class,"storeAppointment"])->name("front.appointments.store");

Route::prefix('auth')->controller(AuthController::class)->name('auth.')->group(function(){
Route::get('/login', "showLoginForm")->name('login');
Route::post('/login',"login")->name("login.post"); 
Route::get('/register', "ShowRegisterForm")->name('register');
Route::post('/register',"register")->name("register.post"); 
Route::get('/logout','logout')->name("logout");

});
Route::get('/about',[ContactController::class,'index'])->name('about');
require __DIR__.('/admin.php');

