<?php
session_start();
$coloresDisponibles = ['rojo','naranja','verde','violeta','amarillo','marron','azul','rosa'];
$claveUsuario = $_POST['colores'] ?? [];
$claveSecreta = claveSesion($coloresDisponibles) ?? [];
$resultado = "";
$valueBoton = "Ver_clave";
$textoBoton = "Ver clave";
$mostrarClave = "";

/**
 * Genera la clave aleatoria
 * @param array $coloresDisponibles
 * @return array
 */
function generarClave(array $coloresDisponibles) : array
{
    shuffle($coloresDisponibles);
    return array_splice($coloresDisponibles,0,4);
}

/**
/**
 * Genera la clave en la sesión guardándola
 * @param array $coloresDisponibles
 * @return array|mixed
 */
function claveSesion(array $coloresDisponibles)
{
    if(!isset($_SESSION['clave'])) $_SESSION['clave'] = generarClave($coloresDisponibles);

    return $_SESSION['clave'];
}


/**
 * Funcionalidad del juego
 * @param array $claveSecreta
 * @param array $claveUsuario
 * @return string
 */
function comprobarClave(array $claveSecreta, array $claveUsuario): string
{
    $resultado = "";
    $posiciones = 0;
    $colores = 0;
    $auxClaveUsuario = [];
    $repetidos = false;

    foreach ($claveUsuario as $color){
        if(in_array($color, $auxClaveUsuario)){
            $repetidos = true;
            break;
        }
        $auxClaveUsuario[] = $color;
    }

    if($repetidos || sizeof($claveUsuario) < 4) {
        $resultado = "Tienes que elegir 4 colores y no puedes elegir 2 veces el mismo color";
    } else {
        for ($i = 0; $i < 4; $i++) {
            if($claveUsuario[$i] == $claveSecreta[$i]){
                $posiciones++;
            } else if(in_array($claveUsuario[$i], $claveSecreta)){
                $colores++;
            }
        }

        $_SESSION['historial'] .= "<hr>";
        foreach ($claveUsuario as $colorUsuario){
            $_SESSION['historial'] .= "$colorUsuario ";
        }

        if ($posiciones === 4){
            $_SESSION['historial'] .= "<br>HAS GANADO ENHORABUENAAA!!!";
        } else {
            $_SESSION['historial'] .= "<br>Posiciones  | $posiciones";
            $_SESSION['historial'] .= "<br>Colores     | $colores";
        }
    }

    return $resultado;
}


if(!isset($_SESSION['ver_clave'])){
    $_SESSION['ver_clave'] = false;
}
if(!isset($_SESSION['historial'])){
   $_SESSION['historial'] = "";
}

function mostrarClave(array $claveSecreta): string
{
    $mostrarClave = "";
    foreach ($claveSecreta as $color){
        $mostrarClave .= "$color ";
    }

    return $mostrarClave;
}




// Recoge el post
$accion = $_POST['submit'] ?? '';

switch ($accion) {
    case 'Jugar':
        $resultado = comprobarClave($claveSecreta,$claveUsuario);
        break;
    case 'Resetear':
        $_SESSION['clave'] = generarClave($coloresDisponibles);
        $_SESSION['ver_clave'] = false;
        $_SESSION['historial'] = "";
        break;
    case 'Ver_clave':
        $_SESSION['ver_clave'] = true;
        $mostrarClave = mostrarClave($claveSecreta);
        $valueBoton = "Ocultar_clave";
        $textoBoton = "Ocultar clave";
        break;
    case 'Ocultar_clave':
        $_SESSION['ver_clave'] = false;
        $mostrarClave = "";
        $valueBoton = "Ver_clave";
        $textoBoton = "Ver clave";
        break;
    default:
        $_SESSION['historial'] = "";
        break;
}
$resultado .= $_SESSION['historial'];

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Master Mind</title>
</head>
<body>
    <div>
        <h1>Elige la combinación de colores</h1>
        <form action="mmSimple.php" method="post">
            <label for="color">
                <select name="colores[]" id="color">
                    <option value="rojo">rojo</option>
                    <option value="naranja">naranja</option>
                    <option value="verde">verde</option>
                    <option value="violeta">violeta</option>
                    <option value="amarillo">amarillo</option>
                    <option value="marron">marron</option>
                    <option value="azul">azul</option>
                    <option value="rosa">rosa</option>
                </select>
            </label>
            <label for="color">
                <select name="colores[]" id="color">
                    <option value="rojo">rojo</option>
                    <option value="naranja">naranja</option>
                    <option value="verde">verde</option>
                    <option value="violeta">violeta</option>
                    <option value="amarillo">amarillo</option>
                    <option value="marron">marron</option>
                    <option value="azul">azul</option>
                    <option value="rosa">rosa</option>
                </select>
            </label>
            <label for="color">
                <select name="colores[]" id="color">
                    <option value="rojo">rojo</option>
                    <option value="naranja">naranja</option>
                    <option value="verde">verde</option>
                    <option value="violeta">violeta</option>
                    <option value="amarillo">amarillo</option>
                    <option value="marron">marron</option>
                    <option value="azul">azul</option>
                    <option value="rosa">rosa</option>
                </select>
            </label>
            <label for="color">
                <select name="colores[]" id="color">
                    <option value="rojo">rojo</option>
                    <option value="naranja">naranja</option>
                    <option value="verde">verde</option>
                    <option value="violeta">violeta</option>
                    <option value="amarillo">amarillo</option>
                    <option value="marron">marron</option>
                    <option value="azul">azul</option>
                    <option value="rosa">rosa</option>
                </select>
            </label>
            <br><br>
            <button type="submit" name="submit" value="Jugar">Jugar</button>
            <button type="submit" name="submit" value="Resetear">Resetear</button>
            <br>
            <button type="submit" name="submit" value="<?=$valueBoton?>"><?=$textoBoton?></button>
        </form>
    </div>
    <hr>
    <div id="clave">
        <?= $mostrarClave ?>
    </div>
    <div id="resultado">
        <?= $resultado?>
    </div>
</body>
</html>
