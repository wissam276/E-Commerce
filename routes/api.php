<?php

use App\Http\Controllers\API\v1\ArticleController;
use App\Http\Controllers\API\v1\AuthorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/



Route::get('api/v1/articles', [ArticleController::class, 'index']);
Route::get('api/v1/articles/{article}', [ArticleController::class, 'show']);
Route::post('api/v1/articles', [ArticleController::class, 'store']);
Route::put('api/v1/articles/{article}', [ArticleController::class, 'update']);
Route::delete('api/v1/articles/{article}', [ArticleController::class, 'destroy']);
