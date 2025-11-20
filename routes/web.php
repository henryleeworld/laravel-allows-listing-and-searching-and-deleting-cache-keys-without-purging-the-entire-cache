<?php

use App\Http\Controllers\CacheController;
use Illuminate\Support\Facades\Route;

Route::get('cache/put/', [CacheController::class, 'put']);
