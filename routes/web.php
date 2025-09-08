<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('app');
});

Route::get('/app', function () {
    return view('app');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/google-drive-test', function () {
    return view('google-drive-test');
});
