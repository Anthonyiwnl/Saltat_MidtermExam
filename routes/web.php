<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;

Route::get('/', function () {
    return view('home');
});

Route::get('/skills', function () {
    return view('skills');
});

Route::get('/projects', function () {
    return view('projects');
})->middleware('portfolio');

Route::get('/experience', function () {
    return view('experience');
});

Route::get('/contact', function () {
    return view('contact');
});