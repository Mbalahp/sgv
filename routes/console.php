<?php

// Comandos Artisan da aplicação.

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

// Comando Artisan para exibir uma frase inspiradora.
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
