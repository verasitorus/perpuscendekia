<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PerpustakaanController;

Route::get('/perpustakaan', [PerpustakaanController::class, 'index']);