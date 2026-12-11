<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;

Route::get('/', [EventController::class, 'index']);
Route::get('/events/create', [EventController::class, 'create']);

Route::get('/teste', function () {
    $busca = request('search');

    return view('teste', ['busca' => $busca]);
});

Route::get('/teste_teste/{id?}', function ($id = null) {
    return view('produto', ['id' => $id]);
});
