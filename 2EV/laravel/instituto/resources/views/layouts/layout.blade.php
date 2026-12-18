<!doctype html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport"
              content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Document</title>
        @vite("resources/css/app.css")
    </head>
    <body>
        <nav class="h-14 bg-green-300">
            <a href="about"><button class="btn btn-primary">About</button></a>
            <a href="noticias"><button class="btn btn-secondary">Noticias</button></a>
            <a href="info"><button class="btn btn-warning">Info</button></a>
            <a href="main"><button class="btn btn-error">Main</button></a>
        </nav>

        <!-- En la sección "contenido" que se use esta página -->
        @yield("contenido")

    </body>
</html>
