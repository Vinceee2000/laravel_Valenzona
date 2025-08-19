<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function (){
    return view('welcome');
});
Route::get('/home', function () {
    return view('home');

});
Route::get('/cart', function () {
    return view('cart');

});
Route::get('/home', function () {
    return view('cart');

});
