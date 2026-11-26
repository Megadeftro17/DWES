<?php


session_start();

$mensaje = $_GET['mensaje']??"";

$nombre = $_SESSION['nombre']??"";
if ($nombre !=""){
    header("location:sitio.php");
    exit;
}

if (isset($_POST['submit'])){
    $nombre = htmlspecialchars($_POST['nombre']);
    $password = htmlspecialchars($_POST['password']);
    if ($nombre===$password && $nombre!=""){
        $_SESSION['nombre'] = $nombre;
        header("location:sitio.php");
        exit;
    }else
        $mensaje = "<span style='color:red'>Datos incorrectos</span>";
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
<fieldset style="margin:10%;background-color: antiquewhite;width:60%;border:solid 2px blue">
    <form action="indexSitios.php" method="post">
        <legend>Datos de acceso</legend>
        Nombre <input type="text" name="nombre" ><br />
        Password <input type="text" name="password" id=""><br/>
        <input type="submit" value="Enviar" name="submit">
    </form>
    <?=$mensaje??""?>
</fieldset>

</body>
</html>