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

            if($jugada->esGanador()){
                $html_clave = Clave::get_html_clave();
                $total_intentos = count($_SESSION['jugadas']);
                $view = "victoria";
                $_SESSION['victorias'] = ($_SESION['victorias'] ?? 0) + 1;
                if(!isset($_SESION['record']) || $_SESION['record'] > $total_intentos){
                    $_SESSION['record'] = $total_intentos;
                }
            } else if(count($_SESSION['jugadas']) >= 14){
                $_SESSION['derrotas'] = ($_SESION['derrotas'] ?? 0) + 1;
            }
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
    case "Sin probar":
        $html_sin_probar = Partida::get_html_sin_probar();
        break;
    case "Deshacer":
        Partida::deshacer_ultima();
        $html_historico = Partida::get_historico_jugadas_html();
        break;
    case "Comprobar color":
        $color = $_POST['color_consulta'] ?? '';
        $html_color_check = Clave::get_html_existe_color($color);
        break;
    case "Marcador":
        $html_marcador = Partida::get_html_marcador();
        break;
    default:
        $view = "presentacion";
        $_SESSION['jugadas'] = [];
        $_SESSION['usados'] = [];
}
// Si quieres ver los intentos: $html_intentos = Partida::get_html_intentos();