<?php
session_start();
$msg = $_GET['msg'] ?? '';

$nombre = $_SESSION['nombre'] ?? '';
if($nombre != ''){
    header("location: ");
}


if(isset($_POST['submit'])) {
    $nombre = htmlspecialchars($_POST['nombre']);
    $password = htmlspecialchars($_POST['password']);
    if ($nombre===$password && $nombre!="") {
        $_SESSION['nombre'] = $nombre;
        // Función para entregarle una cabecera personalizada
        header("Location: sitio.php");
        exit; // Elegante y seguridad
    } else {
        $msg = "<span style='color: red'>DATOS INCORRECTOS</span>";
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
    <title>Document</title>
</head>
<body>
<form action="indexSitios.php" method="post">
    <fieldset style="margin: 20px;background-color: antiquewhite;width: 60%;border: solid 2px black">
        <legend>Datos de acceso</legend>
        Nombre <input type="text" name="nombre"><br/>
        Password <input type="text" name="password" id=""><br/>
        <input type="submit" value="Enviar" name="submit">
    </fieldset>
</form>

<?=$msg ?? ''?>
</body>
</html>
