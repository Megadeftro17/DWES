<?php

use Utils\Controllers\Clave;

$opcion = $_POST["submit"]??"";
$verOcultar_clave="Ver Clave";
$mostrar_clave = false;

switch ($opcion) {
    case "Empezar":
        $view="layout";
        break;
    case "Ver Clave":
        $view="layout";
        $mostrar_clave = true;
        $verOcultar_clave="Ocultar Clave";
        break;
    case "Ocultar Clave":
        $view="layout";
        $verOcultar_clave ="Ver Clave";
        break;
    case "Resetear clave":
        $view="layout";
        $mensaje_js="Se ha reseteado la clave";
        $title_js =" Resetear Clave";
        Clave::generar_clave();
        break;

      default:
          $view = "presentacion";


}
