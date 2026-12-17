<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
    });
Route::get('/projects', [\App\Http\Controllers\ProjectController::class, 'index'])
    ->name('projects.index');

Route::get('/projects/{slug}', [\App\Http\Controllers\ProjectController::class, 'show'])
    ->name('projects.show');
