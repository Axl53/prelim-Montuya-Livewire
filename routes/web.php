<?php

use Illuminate\Support\Facades\Route;

// routes/web.php
Route::get('/newsletter', function () {
    return view('newsletter'); // newsletter.blade.php
});

Route::get('/', function () {
    return view('welcome');
});
