<?php
session_start();
$nombre = $_SESSION['nombre']??"";
if ($nombre ==""){
    header("location:indexSitios.php?mensaje=Debes de autenticarte");
    exit;
}
if (isset($_POST['submit'])){
    session_destroy();
    header("location:indexSitios.php?mensaje=Vuelve pronto");
    exit;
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
    conectado como <?=$nombre?>
    <form action="sitio.php" method="post">
        <input type="submit" value="Logout" name="submit">
    </form>
    <hr />
</div>
<h1>Pagína sitio1</h1>
<h1>Pagína sitio1</h1>
<h1>Pagína sitio1</h1>
<h1>Pagína sitio1</h1>
<h1>Pagína sitio1</h1>

</body>
</html>