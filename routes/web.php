<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/api/quotes', function () {
    return [
        [
            'id' => 1,
            'message' => 'んなあああ！',
        ],
        [
            'id' => 2,
            'message' => 'お菓子食べるのら！',
        ],
    ];
});