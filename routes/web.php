<?php

use App\Http\Controllers\Navlinkscontroller;
use App\Http\Controllers\Product_service;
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

Route::get('/product', [Product_service::class, 'product'])
    ->name('product');

Route::get('/service', [Product_service::class, 'service'])
    ->name('service');

Route::get('/serviceprofile', [Product_service::class, 'serviceprofile'])
    ->name('serviceprofile');

Route::get('/sellerprofile', [Product_service::class, ('sellerprofile')])
    ->name('sellerprofile');

Route::get('/electronic-airbuds&audio', [Navlinkscontroller::class, 'marketplacecategory'])
    ->name('airbuds');
