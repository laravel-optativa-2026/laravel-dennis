<!DOCTYPE html>
<html lang="es">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $titulo }}</title>
</head>
<body>
    <nav>
    <a href="{{ route('students.byId') }}">Consulta 1</a>
    <a href="{{ route('students.byLastName') }}">Consulta 2</a>
    <a href="{{ route('students.lastNameStartsWith') }}">Consulta 3</a>
    <a href="{{ route('students.inLastNames') }}">Consulta 4</a>
</nav>
 <h1>Listado de Estudiantes</h1>
 @if ($students->isEmpty())
    <p>No hay estudiantes.</p>
@else
    <p>Total: {{ $students->count() }} estudiantes</p>

    <table>
        ...
    </table>
@endif
 <table>
 <thead>
 <tr>
 <th>ID</th>
 <th>Apellidos</th>
 <th>Nombre</th>
 <th>Edad</th>
 <th>Fecha de matrícula</th>
 </tr>
 </thead>
 <tbody>
@if ($students->isEmpty())
 <tr>
 <td colspan="5">No hay estudiantes que cumplan el criterio</td>
 </tr>
 @else
@foreach ($students as $student)
 <tr>
    <td>{{ $loop->iteration }}</td>
 <td>{{ $student->stu_id }}</td>
 <td>{{ $student->stu_lastname }}</td>
 <td>{{ $student->stu_firstname }}</td>
 <td>{{ \Carbon\Carbon::parse($student->stu_birth_date)->age }}</td>
 <td>{{ \Carbon\Carbon::parse($student->stu_enrollment_date)->format('d/m/Y') }}</td>
 </tr>
 @endforeach
 @endif
 </tbody>
 </table>
</body>
</html>