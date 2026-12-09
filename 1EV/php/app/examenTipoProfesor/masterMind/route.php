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
        $_SESSION['conteo_colores'] = [];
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
        $_SESSION['conteo_colores'] = [];
        $mensaje_js = "Se ha reestablecido la clave";
        $titulo_js = "Resetear Clave";
        Clave::get_clave();
        break;

    case "Ver porcentajes":
        $html_porcentajes = Partida::get_html_porcentajes();
        $html_historico = Partida::get_historico_jugadas_html();
        break;

    case "Jugar":
        $partida = $_POST["combinacion"] ?? [];
        $jugada = new Jugada($partida);
        if ($jugada->validar_jugar()) {
            $jugada->jugar();
            $jugada->save_jugada();
            $html_jugada_actual = $jugada->get_html_jugada_actual();
            $html_historico = Partida::get_historico_jugadas_html();

            if ($jugada->esGanador() || count($_SESSION['jugadas']) >= 14) {
                $ganado = $jugada->esGanador();
                $html_clave = Clave::get_html_clave();
                $total_intentos = count($_SESSION['jugadas']);
                $aciertos = $jugada->getPosiciones();
                $view = "fin";
            }
        } else {
            $mensaje_js = $jugada->getError();
            $titulo_js = "Jugada Incorrecta";
            $html_historico = Partida::get_historico_jugadas_html();
        }
        break;

    case "Volver a jugar":
        unset($_SESSION["clave"]);
        $_SESSION['jugadas'] = [];
        $_SESSION['conteo_colores'] = [];
        Clave::get_clave();
        $view = "layout";
        break;

    default:
        $_SESSION['jugadas'] = [];
        $_SESSION['conteo_colores'] = [];
        unset($_SESSION['clave']);
        Clave::get_clave();
        $view = "presentacion";
        break;
}