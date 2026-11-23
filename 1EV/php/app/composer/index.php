<?php
// HACER un programa que despues de la url muestre 2 caracteres (rewrite) se traduzca al que esté ($idioma = fr) ruta --> php/composer/fr
// $idioma = $_GET["idioma"]??"es";
// $translate = new GoogleTranslate();
// $translate->setTarge($idioma);
// ob_start();

require_once "vendor/autoload.php";

use Utilidades\A;
use Utilidades\B;
use Utilidades\Views\C;
use Utilidades\Controllers\D;
use Utilidades\Controllers\E;
use Utilidades\Models\F;
use Utilidades\Models\G;
use Utilidades\Models\J;

// ########################################################### \\

use Stichoza\GoogleTranslate\GoogleTranslate;

/**
$translate = new GoogleTranslate("en","es");

$frase = "hola que tal estas";
echo "<h1>Frase en castellano '$frase'</h1>";
$frase_en = $translate->translate($frase);
echo "<h1>Frase en inglés '$frase_en'</h1>";

$translate->setTarget("fr");
$frase_fr = $translate->translate($frase);
echo "<h1>Frase en frances '$frase_fr'</h1>";
// ########################################################### \\
*/

$a = new A();
$b = new B();
$c = new C();
$d = new D();
$e = new E();
$f = new F();
$g = new G();
$j = new J();

echo "<h1>$a</h1>";
echo "<h1>$b</h1>";
echo "<h1>$c</h1>";
echo "<h1>$d</h1>";
echo "<h1>$e</h1>";
echo "<h1>$f</h1>";
echo "<h1>$g</h1>";
echo "<h1>$j</h1>";


$translate = new GoogleTranslate("it","es");
ob_start();

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<h1>Hola, ¿cómo estás?</h1>
<h2>Esto son frases que quiero ver en otro idioma</h2>
</body>
</html>

<?php

$contenido = ob_get_clean();

// Traducir el HTML capturado y mostrarlo en pantalla
echo $translate->translate($contenido);
?>