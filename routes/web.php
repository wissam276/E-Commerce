<?php

use App\Http\Controllers\API\v1\AuthorController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

/*
// صفحة تسجيل الدخول
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// صفحة المهام (تتطلب تسجيل دخول)
Route::middleware(['auth'])->group(function () {
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
});
*/

Route::get('/', function () {
    return view('welcome');
});
Route::get('/check', 'AuthorController@show');
