<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public Portfolio Route
Route::get('/', [ProjectController::class, 'index'])->name('portfolio.index');

// Note: Admin routes removed as per user request. 
// Project data can be managed directly via Database (HeidiSQL).
