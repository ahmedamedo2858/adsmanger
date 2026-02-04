<?php

use App\Models\Screen;
use Illuminate\Support\Facades\Route;

Route::get('/player/{screen}', function (Screen $screen) {
    return view('player', [
        'screen' => $screen,
    ]);
});
