<?php

use Illuminate\Support\Facades\Route;

// La página principal abre directamente la documentación de la API (Swagger)
Route::get('/', function () {
    return redirect('/api/documentation');
});