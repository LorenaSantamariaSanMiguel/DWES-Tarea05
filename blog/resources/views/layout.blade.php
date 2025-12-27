<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <!-- titulo dinamico: lo define cada vista -->
    <title>@yield('title', 'Blog')</title>

    <!-- hoja de estilos -->
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>

    <!-- Contenedor principal -->
    <div class="container">

        <!-- aqui se insertara el contenido de cada vista -->
        @yield('content')

    </div>

</body>
</html>
