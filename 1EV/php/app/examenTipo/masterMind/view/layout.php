<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<main>
    <header></header>
    <div class="tablero">
        <aside class="acciones">
            <div class="opciones">
                <?php   require "./view/components/opciones.php"; ?>

            </div>
            <div class="jugar">
                <?php require __DIR__ . "/components/jugar.php"; ?>
            </div>

        </aside>
        <section class="jugadas">
            <?php require __DIR__ . "/components/jugadas.php"; ?>
        </section>


    </div>
</main>

<?php if (isset($mensaje_js)): ?>

<script lang="javascript">
    Swal.fire({
        title: <?=$title_js?>,
        text: <?=$mensaje_js?>,
        icon: "success"
    });
</script>
<?php endif; ?>

</body>
</html>
