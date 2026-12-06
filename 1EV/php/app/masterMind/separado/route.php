<?php
session_start();
$coloresDisponibles = ['rojo','naranja','verde','violeta','amarillo','marron','azul','rosa'];
$claveUsuario = $_POST['colores'] ?? [];
$htmlMsg = "";
$msgClave = "";
$valueVerClave = "ver_clave";
$textoVerClave = "Ver clave";

function generarClave(array $coloresDisponibles) : array
{
    shuffle($coloresDisponibles);
    return array_splice($coloresDisponibles, 0, 4);
}

if(!isset($_SESSION['clave_secreta'])){
    $_SESSION['clave_secreta'] = generarClave($coloresDisponibles);
}
$claveSecreta = $_SESSION['clave_secreta'];

if(!isset($_SESSION['jugada'])){
    $_SESSION['jugada'] = "";
}


function mostrarClave(array $claveSecreta)
{
    $clave = "";
    foreach ($claveSecreta as $color){
        $clave .= "$color  ";
    }

    return $clave;
}


function comprobarJugada(array $claveUsuario, array $claveSecreta) : string
{
    $claveAux = [];
    $msg = "";
    $posiciones = 0;
    $colores = 0;
    $repetidos = false;

    for ($i = 0; $i < 4; $i++) {
        if(in_array($claveUsuario[$i], $claveAux)){
            $repetidos = true;
            break;
        } else {
            $claveAux[] = $claveUsuario[$i];
        }
    }


    if($repetidos || count($claveUsuario)<4){
        $msg = "Debes seleccionar 4 colores y no puede haber dos colores iguales";
    } else {
        for ($j = 0; $j < 4; $j++) {
            if($claveUsuario[$j] == $claveSecreta[$j]){
                $posiciones++;
                $colores++;
            } else if(in_array($claveUsuario[$j], $claveSecreta)){
                $colores++;
            }
        }

        $_SESSION['jugada'] .= "<hr>JUGADA USUARIO<br>";
        foreach ($claveUsuario as $color) {
            $_SESSION['jugada'] .= "$color  ";
        }
        $_SESSION['jugada'] .= "<br>";

        if($posiciones == 4){
            $_SESSION['jugada'] .= "HAS GANADO ENHORABUENA!!!";
        } else {
            $_SESSION['jugada'] .= "<br>Posiciones correctas: $posiciones";
            $_SESSION['jugada'] .=  "<br>Colores correctos: $colores";
        }
    }

    return $msg;
}



$action = $_POST['submit'] ?? '';
switch ($action){
    case 'jugar':
        $htmlMsg = comprobarJugada($claveUsuario, $claveSecreta);
        break;
    case 'resetear':
        $_SESSION['clave_secreta'] = generarClave($coloresDisponibles);
        $_SESSION['jugada'] = "";
        break;
    case 'ver_clave':
        $msgClave = mostrarClave($claveSecreta);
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
