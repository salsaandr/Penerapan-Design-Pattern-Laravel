<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DocumentElementController;
use App\Http\Controllers\FoodOrderStateController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\TemplateMethodController;


Route::view('/', 'dashboard');
Route::get('/state', [FoodOrderStateController::class, 'index']);
Route::post('/state/next/{order}', [FoodOrderStateController::class, 'next']);
Route::get('/state/create', [FoodOrderStateController::class, 'create']);
Route::post('/state/store', [FoodOrderStateController::class, 'store']);
Route::get('/strategy', [ExportController::class, 'index']);
Route::post('/strategy/export', [ExportController::class, 'export']);

Route::get('/templatemethod', [TemplateMethodController::class, 'index']);

Route::get('/templatemethod/export/{type}', [TemplateMethodController::class, 'export']);
Route::get('/visitor', [DocumentElementController::class, 'index']);

Route::post('/elements', [DocumentElementController::class,'store'])->name('elements.store');

Route::get('/elements/{id}/{action}',[DocumentElementController::class, 'visitor'])->name('elements.visitor');