<?php
session_start();
$coloresDisponibles = ['rojo','naranja','verde','violeta','amarillo','marron','azul','rosa'];
$claveUsuario = $_POST['colores'] ?? [];
$htmlMsg = "";
$msgClave = "";
$valueVerClave = "ver_clave";
$textoVerClave = "Ver clave";

function generarClave(array $coloresDisponibles) : array
{
    shuffle($coloresDisponibles);
    return array_splice($coloresDisponibles, 0, 4);
}

if(!isset($_SESSION['clave_secreta'])){
    $_SESSION['clave_secreta'] = generarClave($coloresDisponibles);
}
$claveSecreta = $_SESSION['clave_secreta'];

if(!isset($_SESSION['jugada'])){
    $_SESSION['jugada'] = "";
}


function mostrarClave(array $claveSecreta)
{
    $clave = "";
    foreach ($claveSecreta as $color){
        $clave .= "$color  ";
    }

    return $clave;
}


function comprobarJugada(array $claveUsuario, array $claveSecreta) : string
{
    $claveAux = [];
    $msg = "";
    $posiciones = 0;
    $colores = 0;
    $repetidos = false;

    for ($i = 0; $i < 4; $i++) {
        if(in_array($claveUsuario[$i], $claveAux)){
            $repetidos = true;
            break;
        } else {
            $claveAux[] = $claveUsuario[$i];
        }
    }


    if($repetidos || count($claveUsuario)<4){
        $msg = "Debes seleccionar 4 colores y no puede haber dos colores iguales";
    } else {
        for ($j = 0; $j < 4; $j++) {
            if($claveUsuario[$j] == $claveSecreta[$j]){
                $posiciones++;
                $colores++;
            } else if(in_array($claveUsuario[$j], $claveSecreta)){
                $colores++;
            }
        }

        $_SESSION['jugada'] .= "<hr>JUGADA USUARIO<br>";
        foreach ($claveUsuario as $color) {
            $_SESSION['jugada'] .= "$color  ";
        }
        $_SESSION['jugada'] .= "<br>";

        if($posiciones == 4){
            $_SESSION['jugada'] .= "HAS GANADO ENHORABUENA!!!";
        } else {
            $_SESSION['jugada'] .= "<br>Posiciones correctas: $posiciones";
            $_SESSION['jugada'] .=  "<br>Colores correctos: $colores";
        }
    }

    return $msg;
}



$action = $_POST['submit'] ?? '';
switch ($action){
    case 'jugar':
        $htmlMsg = comprobarJugada($claveUsuario, $claveSecreta);
        break;
    case 'resetear':
        $_SESSION['clave_secreta'] = generarClave($coloresDisponibles);
        $_SESSION['jugada'] = "";
        break;
    case 'ver_clave':
        $msgClave = mostrarClave($claveSecreta);
        $textoVerClave = "Ocultar clave";
        $valueVerClave = "ocultar_clave";
        break;
    case 'ocultar_clave':
        $msgClave = "";
        $textoVerClave = "Ver Clave";
        $valueVerClave = "ver_clave";
        break;
    default:
        $_SESSION['jugada'] = "";
}
$htmlMsg .= $_SESSION['jugada'];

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
        <h2>MASTERMIND</h2>
        <form action="repasoMM.php" method="post">
            <label for="colores"></label>
            <select name="colores[]" id="colores">
                <option value="rojo">Rojo</option>
                <option value="naranja">Naranja</option>
                <option value="verde">Verde</option>
                <option value="violeta">Violeta</option>
                <option value="amarillo">Amarillo</option>
                <option value="marron">Marron</option>
                <option value="azul">Azul</option>
                <option value="rosa">Rosa</option>
            </select>
            <select name="colores[]" id="colores">
                <option value="rojo">Rojo</option>
                <option value="naranja">Naranja</option>
                <option value="verde">Verde</option>
                <option value="violeta">Violeta</option>
                <option value="amarillo">Amarillo</option>
                <option value="marron">Marron</option>
                <option value="azul">Azul</option>
                <option value="rosa">Rosa</option>
            </select>
            <select name="colores[]" id="colores">
                <option value="rojo">Rojo</option>
                <option value="naranja">Naranja</option>
                <option value="verde">Verde</option>
                <option value="violeta">Violeta</option>
                <option value="amarillo">Amarillo</option>
                <option value="marron">Marron</option>
                <option value="azul">Azul</option>
                <option value="rosa">Rosa</option>
            </select>
            <select name="colores[]" id="colores">
                <option value="rojo">Rojo</option>
                <option value="naranja">Naranja</option>
                <option value="verde">Verde</option>
                <option value="violeta">Violeta</option>
                <option value="amarillo">Amarillo</option>
                <option value="marron">Marron</option>
                <option value="azul">Azul</option>
                <option value="rosa">Rosa</option>
            </select>

            <button type="submit" name="submit" value="jugar">Jugar</button>
            <button type="submit" name="submit" value="resetear">Resetear</button>
            <button type="submit" name="submit" value="<?=$valueVerClave?>"><?=$textoVerClave?></button>
        </form>
    </div>
    <hr>
    <div id="claveOculta">
        <?= $msgClave ?>
    </div>
    <div id="resultado">
        <?=$htmlMsg?>
    </div>
</body>
</html>