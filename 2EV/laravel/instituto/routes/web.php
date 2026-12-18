<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Si voy a /saludar que devuelva la página saludar
Route::get("saludar",fn () => view("saludar"));

// Si voy a /x que vaya a x
Route::view("about","about");
Route::view("info","info");
Route::view("noticias","noticias");
Route::view("main","main");

// Búsqueda de ruta parametrizada
// Route::get("/alumnos/{id}/{nombre}", fn(int $numero) => "<h1>Alumno buscado $numero</h1>") ->whereNumber("id");
Route::get("/alumnos/{id}/{nombre}",function($numero,$nombre){
   return "<h1>El alumno $nombre es: $numero</h1>";
});


// Ruta para cuando no existe una ruta
Route::fallback(function(){
    $nombre = request()->path();
    return "<h1>La ruta << $nombre >> no existe</h1>";
});
