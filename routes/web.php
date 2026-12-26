<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/nembak-api', function () {
    $response = Http::post('https://jsonplaceholder.typicode.com/posts', [
        'message' => 'Hallo dunia'
    ]);

    return $response->json();
});