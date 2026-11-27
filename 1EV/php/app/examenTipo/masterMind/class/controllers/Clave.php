<?php

namespace Utils\Controllers;

class Clave
{
    const COLORES = ['rojo','naranja','verde','violeta','amarillo','marron','azul','rosa'];


    /**
     * Metodo que devuelve los 4 colores de la clave,
     * pero si ya está en la sesión que no lo genere y solamente lo devuelva
     * @return void
     */
    static public function getClave()
    {
        return $_SESSION['clave'] ?? self::generarClave();
    }

    static public function generarClave(): array
    {
        $colores = self::COLORES;
        shuffle($colores); // Mezclar los colores
        $clave = array_slice($colores, 0,4); // Desde la posicion 0 con longitud 4
        $_SESSION['clave'] = $clave; // La clave se va a asignar a la sesión
        return $clave;
    }
}