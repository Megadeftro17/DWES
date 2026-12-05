<?php
session_start();
$coloresDisponibles = ['rojo','naranja','verde','violeta','amarillo','marron','azul','rosa'];

/**
 * Funcion que devuelve un array de 4 colores aleatorios del array de colores
 * @param array $colores
 * @return array
 */
function generarClave(array $colores): array
{
    shuffle($colores);
    return array_slice($colores,0,4);
}

/**
 * Funcion para ver si coincide o no la jugada
 * @param array $clave
 * @param array $jugada
 * @return int[]
 */
function evaluarJugada(array $clave, array $jugada): array
{
    $posiciones = 0;
    $colores = 0;
    for ($i = 0; $i < 4; $i++) {
        if ($jugada[$i] == $clave[$i]) $posiciones++;
    }

    foreach (array_unique($jugada) as $color){
        if(in_array($color, $clave)) $colores++;
    }

    return [
        'posiciones' => $posiciones,
        'colores' => $colores,
    ];
}

$resultado = [];
$htmlJugada = "";

// SI LA CLAVE ESTÁ CARGADA NO SE CREA, SINO SI
if(!isset($_SESSION['clave'])){
    $_SESSION['clave'] = generarClave($coloresDisponibles);
}

if(!isset($_SESSION['ver_clave'])){
    $_SESSION['ver_clave'] = false;
}

if(!isset($_SESSION['jugadas'])){
    $_SESSION['jugadas'] = [];
}


$accion = $_POST['submit'] ?? '';

switch ($accion) {
    case 'Jugar':
        $jugada = $_POST['colores'] ?? [];
        $resultado = evaluarJugada($_SESSION['clave'], $jugada);

        $_SESSION['jugadas'][] =  [
            'colores' => $jugada,
            'posiciones' => $resultado['posiciones'],
            'acertados' => $resultado['colores'],
        ];

        if($resultado['posiciones'] === 4) {
            $htmlJugada .= "<h2>HAS GANADOOOO!!!</h2>";
            $_SESSION['ver_clave'] = true;
        }
        break;
    case 'Resetear':
        $_SESSION['clave'] = generarClave($coloresDisponibles);
        $_SESSION['ver_clave'] = false;
        $_SESSION['jugadas'] = [];
        break;
    case 'Ver clave':
        $_SESSION['ver_clave'] = !$_SESSION['ver_clave'];
        break;
    default:
        $_SESSION['ver_clave'] = false;
        $_SESSION['jugadas'] = [];
        break;
}

foreach ($_SESSION['jugadas'] as $indice => $intento) {
    $numIntento = $indice + 1;
    $htmlJugada .= "<p>Intento $numIntento: ";
    foreach ($intento['colores'] as $color) {
        $htmlJugada .= "<span>$color </span> ";
    }
    $htmlJugada .= " | Posiciones: " . $intento['posiciones'];
    $htmlJugada .= " | Colores: " . $intento['acertados'] . "</p>";
}

$textoBotonClave = $_SESSION['ver_clave'] ? 'Ocultar clave' : 'Ver clave';
$htmlClave = "";

if ($_SESSION['ver_clave']) {
    $htmlClave .= "<p>Clave secreta: ";
    foreach ($_SESSION['clave'] as $colorClave) {
        $htmlClave .= "<span>$colorClave </span>";
    }
    $htmlClave .= "</p>";
}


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
    <div>
        <p>Elige un color en cada uno</p>
        <form action="NOENTIENDOsimpleMM.php" method="post">
            <label for="color">
                <select name="colores[]" id="color">
                    <option value="rojo">Rojo</option>
                    <option value="naranja">Naranja</option>
                    <option value="verde">Verde</option>
                    <option value="violeta">Violeta</option>
                    <option value="amarillo">Amarillo</option>
                    <option value="marron">Marron</option>
                    <option value="azul">Azul</option>
                    <option value="rosa">Rosa</option>
                </select>
                <select name="colores[]" id="color">
                    <option value="rojo">Rojo</option>
                    <option value="naranja">Naranja</option>
                    <option value="verde">Verde</option>
                    <option value="violeta">Violeta</option>
                    <option value="amarillo">Amarillo</option>
                    <option value="marron">Marron</option>
                    <option value="azul">Azul</option>
                    <option value="rosa">Rosa</option>
                </select>
                <select name="colores[]" id="color">
                    <option value="rojo">Rojo</option>
                    <option value="naranja">Naranja</option>
                    <option value="verde">Verde</option>
                    <option value="violeta">Violeta</option>
                    <option value="amarillo">Amarillo</option>
                    <option value="marron">Marron</option>
                    <option value="azul">Azul</option>
                    <option value="rosa">Rosa</option>
                </select>
                <select name="colores[]" id="color">
                    <option value="rojo">Rojo</option>
                    <option value="naranja">Naranja</option>
                    <option value="verde">Verde</option>
                    <option value="violeta">Violeta</option>
                    <option value="amarillo">Amarillo</option>
                    <option value="marron">Marron</option>
                    <option value="azul">Azul</option>
                    <option value="rosa">Rosa</option>
                </select>
            </label>
            <br>
            <button type="submit" name="submit" value="Jugar">Jugar</button>
            <button type="submit" name="submit" value="Resetear">Resetear clave</button>
            <br>
            <button type="submit" name="submit" value="Ver clave"><?= $textoBotonClave?></button>
        </form>
    </div>
        <p>Aquí se mostrará el resultado y el código aleatorio</p>
        <div id="clave secreta">
            <?= $htmlClave;?>
        </div>

        <div id="resultado jugada">
            <?= $htmlJugada;?>
        </div>
    <div>

    </div>
</body>
</html>
