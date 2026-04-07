<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\CustomerController;






Route::get('/warehouses', [PurchaseController::class, 'warehouses'])->name('api.warehouses');
Route::get('/suppliers', [PurchaseController::class, 'suppliers'])->name('api.suppliers');


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
