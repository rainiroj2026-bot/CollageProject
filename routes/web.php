<?php

use App\Http\Controllers\Navlinkscontroller;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/home', [Navlinkscontroller::class, 'home'])
    ->name('home');

Route::get('/marketplace', [Navlinkscontroller::class, 'marketplace'])
    ->name('marketplace');

Route::get('/services', [Navlinkscontroller::class, 'services'])
    ->name('services');

Route::get('/feed', [Navlinkscontroller::class, 'feed'])
    ->name('feed');
