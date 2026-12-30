<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Productos')</title>
</head>
<body>
    <header>
        <h1>Gestor de Productos</h1>
        <nav>
            <a href="{{ route('product.index') }}">Listado de productos</a> |
            <a href="{{ route('product.create') }}">Nuevo producto</a>
        </nav>
        <hr>
    </header>

    <main>
        @include('_partials.messages')

        @yield('content')
    </main>
</body>
</html>
