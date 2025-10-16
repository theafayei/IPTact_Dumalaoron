<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DisplayController;

Route::get('/customers', [DisplayController::class, 'customers']);
Route::get('/deliveries', [DisplayController::class, 'deliveries']);
Route::get('/stocks', [DisplayController::class, 'stocks']);
