<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Fin de partida - MasterMind</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="min-h-screen flex items-center justify-center bg-base-200 p-4">
<div class="bg-base-100 p-8 rounded-2xl shadow-lg max-w-lg w-full text-center space-y-4">
    <h1 class="text-2xl font-bold">ENHORABUENA HAS GANADO!!</h1>
    <p>Intentos realizados: <strong><?= $total_intentos ?></strong></p>
    <div>
        <p class="text-sm mb-2">La clave secreta era:</p>
        <div class="flex justify-center gap-2"><?= $html_clave ?></div>
    </div>
    <div class="max-h-60 overflow-y-auto text-left">
        <?= $html_historico ?? '' ?>
    </div>
    <form action="index.php" method="post">
        <button class="btn btn-primary w-full" type="submit" name="submit" value="Resetear clave">
            Jugar otra partida
        </button>
    </form>
</div>
</body>
</html>