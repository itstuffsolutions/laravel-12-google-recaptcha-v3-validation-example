<?php
    
use Illuminate\Support\Facades\Route;
    
use App\Http\Controllers\UserController;
     
Route::get('login', [UserController::class, 'index'])->name('login')->middleware('guest');;
Route::post('store', [UserController::class, 'store'])->name('store');
Route::get('home', [UserController::class, 'home'])->middleware('auth')->name('home');
