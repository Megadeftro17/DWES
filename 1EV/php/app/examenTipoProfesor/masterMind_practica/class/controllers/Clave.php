<?php
namespace Utils\Controllers;
class Clave {
    const COLORES=['rojo','naranja','verde','violeta','amarillo','marron','azul','rosa'];



    static public function get_clave(){
        return $_SESSION['clave']?? Clave::generar_clave();
    }
    static private function generar_clave(){
        $colores = self::COLORES;
        shuffle($colores);
        $clave= array_slice($colores,0,4);
        $_SESSION['clave'] = $clave;
        return $clave;
    }

    static public function get_html_clave(){
        $clave= self::get_clave();
        $html="";
        foreach ($clave as $color) {
            $html .="<span class='ficha $color'></span>";
        }
        return $html;
    }

    static public function get_html_pista() {
        $clave = self::get_clave();
        $primerColor = $clave[0];
        return "<span class='ficha $primerColor'></span>";
    }

    static public function get_html_existe_color(string $color)
    {
        if(!in_array($color, self::COLORES)){
            return "<p>Color no válido</p>";
        }

        $existe = in_array($color, self::get_clave());
        $texto = $existe ? "Sí está en la clave secreta" : "No está en la clave secreta" ;

        return "<div class='flex items-center justify-center gap-2'>
                    <span class='ficha $color'></span>
                    <span>$texto</span>
                </div>";
    }
}