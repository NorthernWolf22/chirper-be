<?php

//Defines routes for traditional web requests, typically returning HTML pages rendered by Laravel using Blade templates.

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
