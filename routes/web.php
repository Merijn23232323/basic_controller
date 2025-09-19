<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'index']);
Route::get('/contact', [PageController::class, 'contact']);
Route::get('/about_us', [PageController::class, 'about_us']);
Route::get('/our_team', [PageController::class, 'our_team']);