<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/register', function () {
    return view('register');
});

Route::get('/forgot-password', function () {
    return view('forgot-password');
});

Route::get('/charts', function () {
    return view('charts');
});

Route::get('/tables', function () {
    return view('tables');
});

Route::get('/index', function () {
    return view('index');
});
