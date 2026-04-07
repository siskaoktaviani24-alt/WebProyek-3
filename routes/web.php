<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
})->name('home');

Route::post('/download-request', function () {
    return back()->with('success', 'Link download akan dikirim ke email/WA Anda!');
})->name('download.request');