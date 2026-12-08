<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/phone' , function(){
    return view('phone');
})->name('document_phone');


Route::get('/about' , function(){
    return view('about');
})->name('document_about');