<?php

use Utils\Controllers\Clave;
use Utils\Controllers\Jugada;
use Utils\Controllers\Partida;

$opcion = $_POST["submit"] ?? "";
$ver_ocultar_clave = "Ver Clave";
$view = "layout";

switch ($opcion) {
    case "Empezar":
        $_SESSION['jugadas'] = [];
        break;

    case "Ver Clave":
        $ver_ocultar_clave = "Ocultar Clave";
        $html_clave = Clave::get_html_clave();
        $html_historico = Partida::get_historico_jugadas_html();
        break;

    case "Ocultar Clave":
        $ver_ocultar_clave = "Ver Clave";
        $html_historico = Partida::get_historico_jugadas_html();
        break;

    case "Resetear clave":
        unset($_SESSION["clave"]);
        $_SESSION['jugadas'] = [];
        $mensaje_js="Se ha reestablecido la clave";
        $titulo_js = "Resetear Clave";
        Clave::get_clave();
        break;

    case "Jugar":
        $partida = $_POST["combinacion"] ?? "";
        $jugada = new Jugada($partida);
        if ($jugada->validar_jugar()){
            $jugada->jugar();
            $html_jugada_actual = $jugada->save_jugada();
            $html_historico = Partida::get_historico_jugadas_html();
        }else{
            $mensaje_js= $jugada->getError();
            $titulo_js="Jugada Incorrecta";
            $html_historico = Partida::get_historico_jugadas_html();
        }
        break;

    default:
        $_SESSION['jugadas'] = [];
        unset($_SESSION['clave']);
        Clave::get_clave();
        $view = "presentacion";
        break;
}