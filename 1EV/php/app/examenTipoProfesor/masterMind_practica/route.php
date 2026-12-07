<?php

use Utils\Controllers\Clave;
use Utils\Controllers\Jugada;
use Utils\Controllers\Partida;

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
        unset($_SESSION["jugadas"]);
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
        }
        break;
    case "Pista":
        $html_pista = Clave::get_html_pista();
        break;
    case "Ver intentos":
        $html_intentos = Partida::get_html_intentos();
        break;
    case "Rendirse":
        $html_clave = Clave::get_html_clave();
        $titulo_js = "Te has rendido";
        $mensaje_js = "Esta era la combinación secreta, se generará otra nueva ";
        unset($_SESSION["clave"],$_SESSION["jugadas"]);
        Clave::get_clave();
        break;
    default:
        $view = "presentacion";
        $_SESSION['jugadas'] = [];
}
// Si quieres ver los intentos: $html_intentos = Partida::get_html_intentos();