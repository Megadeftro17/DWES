<?php
session_start();
require_once __DIR__.'/vendor/autoload.php';

use App\controllers\Partida;

$partida = new Partida();

$coloresDisponibles = ['rojo','naranja','verde','violeta','amarillo','marron','azul','rosa'];
$claveUsuario = $_POST['colores'] ?? [];
$htmlMsg = "";
$msgClave = "";
$valueVerClave = "ver_clave";
$textoVerClave = "Ver clave";

if(!isset($_SESSION['clave_secreta'])){
    $_SESSION['clave_secreta'] = $partida->generarClave($coloresDisponibles);
}
$claveSecreta = $_SESSION['clave_secreta'];

if(!isset($_SESSION['jugada'])){
    $_SESSION['jugada'] = "";
}


$action = $_POST['submit'] ?? '';
switch ($action){
    case 'jugar':
        $htmlMsg = $partida->comprobarJugada($claveUsuario, $claveSecreta);
        break;
    case 'resetear':
        $_SESSION['clave_secreta'] = $partida->generarClave($coloresDisponibles);
        $_SESSION['jugada'] = "";
        break;
    case 'ver_clave':
        $msgClave = $partida->mostrarClave($claveSecreta);
        $textoVerClave = "Ocultar clave";
        $valueVerClave = "ocultar_clave";
        break;
    case 'ocultar_clave':
        $msgClave = "";
        $textoVerClave = "Ver Clave";
        $valueVerClave = "ver_clave";
        break;
    default:
        $_SESSION['jugada'] = "";
}
$htmlMsg .= $_SESSION['jugada'];

require_once __DIR__.'/view/layout.php';
