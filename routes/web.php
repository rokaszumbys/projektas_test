<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/info', function () {
    $data = [
        'APP_NAME' => env('APP_NAME', 'Laravel Demo'),
        'VERSION' => \App::VERSION() ,
        'PHP_VERSION' => phpversion(),
        'AUTHOR' => 'IST24 Rokas Žumbys',
        'YEAR' => date('Y')
    ];
   
    return view('info', compact('data'));
});

