<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Task5;
use App\Http\Controllers\Collections;

Route::get('/task5', [Task5::class, 'show1']);
Route::get('/task6', [Collections::class, 'collection']);