<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\site\HomeController;

// Rota da página inicial pública.
Route::get('/site', [HomeController::class, 'site']);