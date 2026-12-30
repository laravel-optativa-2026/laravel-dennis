<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Notas')</title>
</head>
<body>
    <header>
        <h1>Gestor de Notas</h1>
        <nav>
            <a href="{{ route('note.index') }}">Listado de notas</a> |
            <a href="{{ route('note.create') }}">Nueva nota</a>
        </nav>
        <hr>
    </header>

    <main>
        @include('_partials.messages')

        @yield('content')
    </main>
</body>
</html>
