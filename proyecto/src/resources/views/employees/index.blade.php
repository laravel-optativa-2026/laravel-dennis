<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $titulo }}</title>
    <style>
        table { border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 4px 10px; }
        th { background: #eee; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('employees.byId') }}">Por ID</a>
        <a href="{{ route('employees.byLastName') }}">Por apellidos</a>
        <a href="{{ route('employees.starts') }}">Apellidos por A</a>
        <a href="{{ route('employees.born') }}">Nacidos en 1990</a>
    </nav>

    <h1>{{ $titulo }}</h1>

    @if ($employees->isEmpty())
        <p>No hay empleados que cumplan el criterio.</p>
    @else
        <p>Total: {{ $employees->count() }} empleados</p>
        <table>
            <tr>
                <th>ID</th>
                <th>Apellidos</th>
                <th>Nombre</th>
                <th>Edad</th>
                <th>Fecha de contratación</th>
            </tr>
            @foreach ($employees as $employee)
                @php
                    $edad = date('Y') - substr($employee->emp_birth_date, 0, 4);
                    if (date('m-d') < substr($employee->emp_birth_date, 5)) {
                        $edad = $edad - 1;
                    }
                @endphp
                <tr>
                    <td>{{ $employee->emp_id }}</td>
                    <td>{{ $employee->emp_lastname }}</td>
                    <td>{{ $employee->emp_firstname }}</td>
                    <td>{{ $edad }}</td>
                    <td>{{ $employee->emp_hire_date }}</td>
                </tr>
            @endforeach
        </table>
    @endif
</body>
</html>