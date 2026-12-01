<?php

namespace Utils\Templates;

use Utils\Controllers\Clave;

class Plantilla
{
    public static function get_form_jugadas(){
        $colores = Clave::COLORES;
        $html = "";
        for ($n = 0; $n < 4; $n++) {
            $html .= "<select name='combinacion[]' class='select select-bordered'  onchange='cambiarColor($n)' id='color$n'>";
            foreach ($colores as $clave => $color){
                $html .= "<option class='$color' value='$color'>$color</option>";
            }
            $html .= "</select>";
        }
        return $html;
    }
}