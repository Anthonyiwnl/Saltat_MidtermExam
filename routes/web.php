<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;

Route::get('/', [PortfolioController::class, 'home']);
Route::get('/skills', [PortfolioController::class, 'skills']);
Route::get('/projects', function () {
    return view('projects');
})->middleware('checkaccess');
Route::get('/experience', [PortfolioController::class, 'experience']);
Route::get('/contact', [PortfolioController::class, 'contact']);