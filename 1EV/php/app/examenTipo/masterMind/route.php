<?php
/** Decide que pantalla cargar */


$opcion = $_POST['opcion'] ?? '';

switch ($opcion){
    case 'Empezar':
        break;
    case 'Resetear password':
        break;

    default:
        $view = "presentacion";
        break;
}
?>