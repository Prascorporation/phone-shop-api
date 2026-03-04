<?php

declare(strict_types=1);

use App\Http\Controllers\ProductController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\UtilityController;
use Illuminate\Support\Facades\Route;

Route::post('/product/set_data', [ProductController::class, 'setData']);
Route::get('/product/get_data/{id}', [ProductController::class, 'getData']);
Route::post('/product/update_data_bulk', [ProductController::class, 'updateDataBulk']);
Route::post('/seller/set_data', [SellerController::class, 'setData']);
Route::post('/bulk_insert', [ProductController::class, 'bulkInsert']);
Route::get('/utilities/parser', [UtilityController::class, 'parser']);
