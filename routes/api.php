<?php

use App\Http\Controllers\DocumentController;
use App\Http\Controllers\CustomerController;
use Illuminate\Support\Facades\Route;

Route::get('/documents', [DocumentController::class, 'index']);
Route::get('/documents/{document}', [DocumentController::class, 'show']);
Route::post('/documents', [DocumentController::class, 'store']);
Route::post('/customers/import', [CustomerController::class, 'import']);
Route::get('/imports/{import}', [CustomerController::class, 'importStatus']);
Route::get('/customers', [CustomerController::class, 'index']);