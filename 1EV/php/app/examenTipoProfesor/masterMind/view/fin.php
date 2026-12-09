<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mastermind - Fin de partida</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-base-200 min-h-screen p-6">

<header class="text-center mb-8">
    <h1 class="text-4xl font-bold">Mastermind</h1>
</header>

<main class="max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-6 items-start">

    <section class="card bg-base-100 shadow-xl">
        <div class="card-body items-center text-center gap-4">
            <?php if ($ganado): ?>
                <h2 class="text-3xl font-bold text-success">¡Has ganado!</h2>
                <p class="text-base-content/70">Has descubierto la combinación secreta.</p>
            <?php else: ?>
                <h2 class="text-3xl font-bold text-error">Fin de partida</h2>
                <p class="text-base-content/70">Has agotado los 14 intentos.</p>
            <?php endif; ?>

            <div class="divider text-sm text-base-content/60">Clave secreta</div>

            <div class="flex justify-center gap-3 my-2">
                <?= $html_clave ?>
            </div>

            <div class="bg-base-200 rounded-xl p-4 w-full grid grid-cols-2 divide-x divide-base-300 my-2">
                <div>
                    <p class="text-xs text-base-content/60">Intentos realizados</p>
                    <p class="text-2xl font-bold mt-1"><?= $total_intentos ?></p>
                </div>
                <div>
                    <p class="text-xs text-base-content/60">Aciertos</p>
                    <p class="text-2xl font-bold mt-1"><?= $aciertos ?>/4</p>
                </div>
            </div>

            <form action="index.php" method="post" class="w-full mt-2">
                <button class="btn btn-primary btn-block" type="submit" name="submit" value="Volver a jugar">
                    Volver a jugar
                </button>
            </form>
        </div>
    </section>

    <section class="card bg-base-100 shadow-xl">
        <div class="card-body">
            <h2 class="text-2xl font-bold">Histórico de jugadas</h2>
            <p class="text-sm text-base-content/60">Todas las combinaciones realizadas durante la partida.</p>
            <div class="divider my-2"></div>

            <div>
                <?= $html_historico ?>
            </div>
        </div>
    </section>

</main>

</body>
</html>