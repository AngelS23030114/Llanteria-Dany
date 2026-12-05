<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'proyecto' => 'Llanteria Dany API',
        'estado' => 'Activo'
    ]);
});
