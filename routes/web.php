<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Task5;
use App\Http\Controllers\Collections;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;

Route::get('/task5', [Task5::class, 'show1']);
Route::get('/task6', [Collections::class, 'collection']);
Route::get('/PostController', [PostController::class, 'show']);
Route::get('/UserController', [UserController::class, 'show']);
