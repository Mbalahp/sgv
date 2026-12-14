<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\site\HomeController;

// Rota da página inicial pública.
Route::get('/home', [HomeController::class, 'home']);