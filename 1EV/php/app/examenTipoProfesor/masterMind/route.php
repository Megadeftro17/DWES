<?php

use Utils\Controllers\Clave;
use Utils\Controllers\Jugada;

$opcion = $_POST["submit"] ?? "";
$ver_ocultar_clave = "Ver Clave";
$view = "layout";

switch ($opcion) {
    case "Empezar":
        break;
    case "Ver Clave":
        $ver_ocultar_clave = "Ocultar Clave";
        $html_clave = Clave::get_html_clave();
        break;
    case "Ocultar Clave":
        $ver_ocultar_clave = "Ver Clave";
        break;

    case "Resetear clave":
        unset($_SESSION["clave"]);
        $mensaje_js="Se ha reestablecido la clave";
        $titulo_js = "Resetear Clave";
        Clave::get_clave();
        break;

    case "Jugar":
        $combinacion = $_POST["combinacion"] ??"";
        $jugada = new Jugada($combinacion);
        if($jugada->validar_jugada()){
            // hacer el metodo validar_jugada() que comprueba que la clave son 4 colores
            $jugada->jugar();
            // Hacer el juego
            $html_jugada_actual=$jugada->save_jugada();
            // hacer el metodo save_jugada();
            $html_historico = Partida::get_historico_jugadas_html();
            // hacer metodo get_historico_jugadas_html() para mostrar la información
        } else{
            $mensaje_js="No has seleccionado 4 colores";
            $titulo_js = "Jugada incorrecta";
        }
    default:
        $view = "presentacion";
}