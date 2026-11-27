<?php
// TIENE QUE IR OBLIGATORIAMENTE ARRIBA
declare(strict_types=1);

// composer update
use Utils\Controllers\Clave;
require_once __DIR__.'/vendor/autoload.php';

// Muestra errores en dev
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Siempre se comienza la sesión
session_start();

$clave = Clave::getClave();
var_dump($clave);

require_once "./route.php";
require_once "./view/$view.php";
?>