<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo')</title>
</head>
<body>

    <header>
        <h2>Mi sitio en Laravel</h2>
        <nav>
            <a href="{{ route('home') }}">Inicio</a>
            <a href="{{ route('contact') }}">Contacto</a>
        </nav>
    </header>

    <main>
        @yield('contenido')
    </main>

    <footer>
        <p>Todos los derechos reservados {{ date('Y') }}</p>
    </footer>

</body>
</html>
