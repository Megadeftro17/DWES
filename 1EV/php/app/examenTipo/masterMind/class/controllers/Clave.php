<?php
namespace Utils\Controllers;
class Clave {
    const COLORES=['rojo','naranja','verde','violeta','amarillo','marron','azul','rosa'];



    static public function get_clave(){
        return $_SESSION['clave']?? Clave::generar_clave();
    }
    static public function generar_clave(){
        $colores = self::COLORES;
        shuffle($colores);
        $clave= array_slice($colores,0,4);
        $_SESSION['clave'] = $clave;
        return $clave;
    }

    static public function get_html_clave():string{
        $clave = self::generar_clave();
        $html = "";
        foreach ($clave as $color){
            $html .= "<span class='ficha $color'></span>";
        }
        return $html;
    }
}

?>
