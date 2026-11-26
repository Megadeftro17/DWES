<?php
session_start();
$nombre = $_SESSION['nombre'] ?? '';
if($nombre == ""){
    header("location: indexSitios.php?msg=Debes de autenticarte");
    exit;
}
if(isset($_POST['submit'])){
    session_destroy();
    header("location: indexSitios.php?msg=Vuelve pronto");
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
    <form action="">
        <button type="submit" name="submit">Logout</button>
    </form>
</div>
<h1>conectado como <?=$nombre?></h1>
<hr />
<h3>Página sitio1</h3>
<h3>Página sitio1</h3>
<h4>Página sitio1</h4>
<h4>Página sitio1</h4>
<h4>Página sitio1</h4>
<h5>Página sitio1</h5>
<h5>Página sitio1</h5>
</body>
</html>
