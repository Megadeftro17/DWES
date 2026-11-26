<?php
/**
 * Crea un único fichero notas.php separando estrictamente la lógica PHP en la parte superior y la vista HTML en la parte inferior (sin una sola línea de CSS ni JavaScript).
 *
 * Enunciado
 * Desarrolla un formulario que envíe datos por POST al propio archivo notas.php con tres campos de texto (<input type="text">):
 *
 * Alumno/a (name="alumno"): nombre del estudiante.
 *
 * Calificaciones (name="notas"): lista de valores separados por comas (ejemplo de prueba: "8.5, 0, 4.75, -1, texto, 10, 6.2, 12").
 *
 * Nota de corte (name="corte"): valor numérico mínimo para considerar una nota apta (ejemplo: "5" o "0").
 */

$nombre = '';
$notas = '';
$corte = '';
$msg = '';
$errores = [];
$validas = [];
$descartadas = [];
$clasificadas = [];

if(isset($_POST['submit'])){
    $nombre = trim(htmlspecialchars($_POST['alumno']) ?? '');
    $notas = trim(htmlspecialchars($_POST['notas']) ?? '');
    $corte = trim(htmlspecialchars($_POST['corte']) ?? '');

    if($nombre === ''){
        $errores[] = "El nombre no puede estar vacío";
    }
    if($notas === ''){
        $errores[] = "Las notas no pueden estar vacías";
    }
    if($corte === '' || !is_numeric($corte)){
        $errores[] = "La nota de corte no puede estar vacía";
    } else if((float)$corte < 0 || (float)$corte > 10){
        $errores[] = "La nota de corte debe estar entre 0 y 10";
    }
    if(empty($errores)){
        $corte = (float)$corte;
        $arrNotas = explode(",",$notas);

        foreach ($arrNotas as $nota){
            $notaLimpia = trim($nota);
            if(is_numeric($notaLimpia) && (float)$notaLimpia >= 0 && (float)$notaLimpia <= 10){
                $validas[] = (float)$notaLimpia;
            } else {
                $descartadas[] = $notaLimpia;
            }
        }

        if(!empty($validas)){
            $notaMax = $validas[0];
            $notaMin = $validas[0];
            $suma = 0;
            $aptos = 0;
            $media = 0;
            $notaLimpia = 0;
            foreach ($validas as $nota){
                if($notaMax < $nota){
                    $notaMax = $nota;
                }
                if($notaMin > $nota){
                    $notaMin = $nota;
                }
                if($nota >= $corte){
                    $aptos++;
                }
                $suma += $nota;

                $texto = match (true) {
                    $nota < 5 => 'Suspenso',
                    $nota >= 5 && $nota <= 6.99 => 'Aprobado',
                    $nota >= 7 && $nota <= 8.99 => 'Notable',
                    $nota >= 9 => 'Sobresaliente',
                    default => 'Nota erronea',
                };

                $clasificadas [] =[
                    'nota' => $nota,
                    'texto' => $texto
                ];
            }
            $media = $suma / count($validas);

        }
    } else {
        $msg = "<ul>";
        foreach ($errores as $error){
            $msg .= "<li>$error</li>\n";
        }
        $msg .= "</ul>";
    }
}

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>EJERCICIO NOTAS</title>
</head>
<body>
<form action="notas.php" method="post">
    <label for="alumno">NOMBRE</label>
    <input type="text" name="alumno" id="alumno" value="<?=$nombre?>"><br/><br/>
    <label for="notas">NOTAS</label>
    <input type="text" name="notas" id="notas" value="<?=$notas?>"><br/><br/>
    <label for="corte">CORTE</label>
    <input type="text" name="corte" id="corte" value="<?=$corte?>"><br/><br/>
    <button type="submit" name="submit" value="enviar datos">ENVIAR DATOS</button>
</form>
<?php if(!empty($clasificadas)): ?>
<table>
    <tr>
        <th>Nota</th>
        <th>Calificacion</th>
    </tr>
    <?php foreach ($clasificadas as $item): ?>
        <tr>
            <td><?= $item['nota'] ?></td>
            <td><?= $item['texto'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>
<?=$msg?>
</body>
</html>
