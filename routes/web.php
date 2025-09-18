<?php

use Illuminate\Support\Facades\Route;

Route::get('/mapa-visitas', function () {
    return view('visits-map');
});

// Ruta de prueba para verificar que la vista existe
Route::get('/test-mapa', function () {
    return response()->json(['message' => 'Ruta funcionando']);
});