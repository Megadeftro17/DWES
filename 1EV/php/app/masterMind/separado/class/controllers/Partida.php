<?php

namespace App\controllers;

class Partida
{
    public function generarClave(array $coloresDisponibles) : array
    {
        shuffle($coloresDisponibles);
        return array_splice($coloresDisponibles, 0, 4);
    }

    public function mostrarClave(array $claveSecreta) : string
    {
        $clave = "";
        foreach ($claveSecreta as $color) {
            $clave .= "$color  ";
        }

        return $clave;
    }

    public function comprobarJugada(array $claveUsuario, array $claveSecreta) : string
    {
        $claveAux = [];
        $msg = "";
        $posiciones = 0;
        $colores = 0;
        $repetidos = false;

        for ($i = 0; $i < 4; $i++) {
            if(in_array($claveUsuario[$i], $claveAux)) {
                $repetidos = true;
                break;
            } else {
                $claveAux[] = $claveUsuario[$i];
            }
        }

        if($repetidos || count($claveUsuario) < 4){
            $msg = "Debes seleccionar 4 colores y no pueden repetirse";
        } else {
            for ($j = 0; $j < 4; $j++) {
                if($claveUsuario[$j] == $claveSecreta[$j]){
                    $posiciones++;
                    $colores++;
                } else if (in_array($claveUsuario[$j], $claveSecreta)){
                    $colores++;
                }
            }

            $_SESSION['jugada'] .= "<hr>JUGADA USUARIO<br>";
            foreach ($claveUsuario as $color) {
                $_SESSION['jugada'] .= "$color  ";
            }
            $_SESSION['jugada'] .= "<br>";

            if($posiciones == 4){
                $_SESSION['jugada'] .= "<hr>HAS GANADO ENHORABUENA!!!<hr>";
            } else {
                $_SESSION['jugada'] .= "<br>Posiciones correctas: $posiciones";
                $_SESSION['jugada'] .= "<br>Colores correctos: $colores";
            }
        }

        return $msg;
    }
}