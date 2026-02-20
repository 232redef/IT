<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Task5;

Route::get('/task5', [Task5::class, 'show1']);
