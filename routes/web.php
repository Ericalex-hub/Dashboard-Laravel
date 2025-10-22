<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;

//Route::get('/', function () {
//    return view('welcome');
//});

Route::get('/', [MainController::class, 'index'])->name('app.bootstrap.dashboard');
Route::get('/charts', [MainController::class, 'charts'])->name('app.bootstrap.charts');
Route::get('/error', [MainController::class, 'error'])->name('app.bootstrap.error');
Route::get('/blank', [MainController::class, 'blank'])->name('app.bootstrap.blank');
Route::get('/buttoms', [MainController::class, 'buttoms'])->name('app.bootstrap.buttoms');
Route::get('/cards', [MainController::class, 'cards'])->name('app.bootstrap.cards');
Route::get('/password', [MainController::class, 'password'])->name('app.bootstrap.password');
Route::get('/login', [MainController::class, 'login'])->name('app.bootstrap.login');
Route::get('/register', [MainController::class, 'register'])->name('app.bootstrap.register');
Route::get('/tables', [MainController::class, 'tables'])->name('app.bootstrap.tables');
Route::get('/animation_util', [MainController::class, 'animation_util'])->name('app.bootstrap.animation_util');
Route::get('/border_util', [MainController::class, 'border_util'])->name('app.bootstrap.border_util');
Route::get('/color_util', [MainController::class, 'color_util'])->name('app.bootstrap.color_util');
Route::get('/other_util', [MainController::class, 'other_util'])->name('app.bootstrap.other_util');