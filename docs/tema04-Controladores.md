# Tema 04: Controladores y Rutas

| | |
|---|---|
| **Fecha de inicio** | 07/12/2026 |
| **Fecha de fin** | 13/12/2026 |
| **Tiempo dedicado** | 2 horas |
| **Rama de Git** | `tema04` |

---

## 1. 🎯 Objetivo del tema

Aprender a usar controladores para sacar los datos de la tabla `employees` ordenados y filtrados, llamarlos desde las rutas y mostrarlos en una vista con una tabla.

---

## 2. 🛠️ Desarrollo paso a paso

### 2.1 Cargar los datos de prueba

La tabla `employees` estaba vacia, asi que primero meto los 100 empleados del `employees.sql` de la actividad. Lo descargo y lo pongo en la carpeta `proyecto`, al lado del `docker-compose.yml`.

Copio el archivo dentro del contenedor de MySQL. Lo pongo en la raiz `/` y no en `/tmp` porque ahi no se queda (Problema 1).

```bash
docker compose cp employees.sql mysql:/employees.sql
```

![Copiar el sql al contenedor](img/tema04/Paso0.1.png)

Despues lo importo en la base de datos `laravel`. El `utf8mb4` es para que las tildes se guarden bien. El aviso de la contraseña sale siempre, no es un error.

```bash
docker compose exec mysql sh -c "mysql -ualumno -palumno --default-character-set=utf8mb4 laravel < /employees.sql"
```

![Importar el sql](img/tema04/Paso0.2.png)

Compruebo que hay 100 empleados.

```bash
docker compose exec php php artisan tinker --execute="echo App\Models\Employee::count();"
```

![Comprobar que hay 100](img/tema04/Paso0.3.png)

---

### 2.2 Modelo Employee

Uso el modelo `Employee` del tema anterior. Le meti un `$casts` para las fechas pero al final lo quite porque la fecha salia con la hora (Problema 2).

![Modelo con el $casts](img/tema04/Paso%201.0.png)

Asi que el modelo se queda como estaba:

```php
//app/Models/Employee.php
class Employee extends Model
{
    protected $table = 'employees';
    protected $primaryKey = 'emp_id';
    public $incrementing = false;
    protected $keyType = 'int';
    protected $fillable = ['emp_id', 'emp_firstname', 'emp_lastname', 'emp_birth_date',
    'emp_hire_date', 'salary'];
}
```

---

### 2.3 Ejercicio Paso 1: Crear el controlador EmployeeController

Creo el controlador desde el contenedor de PHP.

```bash
docker compose exec php bash
php artisan make:controller EmployeeController
```

![Crear el controlador](img/tema04/Paso1.1.png)

Hago los 4 metodos que pide el ejercicio. Todos sacan los empleados con el modelo y devuelven la misma vista `employees.index` con `compact()`. La variable se tiene que llamar `employees` porque lo pide el enunciado, y el `$titulo` lo paso para que el titulo cambie en cada listado.

- `byId`: ordena por `emp_id` de menor a mayor.
- `byLastName`: con dos `orderBy` ordena por apellido y si hay dos iguales por nombre.
- `lastNameStartsWith`: con `LIKE 'A%'` saca los apellidos que empiezan por A.
- `bornIn`: con `whereYear` saca los nacidos en 1990.

```php
//app/Http/Controllers/EmployeeController.php
use App\Models\Employee;

class EmployeeController extends Controller
{
    // Listado por ID ascendente
    public function byId()
    {
        $employees = Employee::orderBy('emp_id')->get();
        $titulo = 'Empleados por ID';

        return view('employees.index', compact('employees', 'titulo'));
    }

    // Listado por apellidos y, si empatan, por nombre
    public function byLastName()
    {
        $employees = Employee::orderBy('emp_lastname')
                             ->orderBy('emp_firstname')
                             ->get();
        $titulo = 'Empleados por apellidos y nombre';

        return view('employees.index', compact('employees', 'titulo'));
    }

    // Subconjunto: apellidos que empiezan por "A"
    public function lastNameStartsWith()
    {
        $employees = Employee::where('emp_lastname', 'LIKE', 'A%')
                             ->orderBy('emp_lastname')
                             ->orderBy('emp_firstname')
                             ->get();
        $titulo = 'Apellidos que empiezan por A';

        return view('employees.index', compact('employees', 'titulo'));
    }

    // Subconjunto: nacidos en 1990
    public function bornIn()
    {
        $employees = Employee::whereYear('emp_birth_date', 1990)
                             ->orderBy('emp_lastname')
                             ->orderBy('emp_firstname')
                             ->get();
        $titulo = 'Nacidos en 1990';

        return view('employees.index', compact('employees', 'titulo'));
    }
}
```

![Metodos byId y byLastName](img/tema04/Paso1.2.1.png)

![Metodos lastNameStartsWith y bornIn](img/tema04/Paso1.2.2.png)

---

### 2.4 Ejercicio Paso 2: Definir las rutas

Añado arriba del `web.php` el `use` del controlador, si no da error porque no encuentra la clase.

```php
//web.php
use App\Http\Controllers\EmployeeController;
```

![use del controlador](img/tema04/Paso2.0.png)

Despues pongo las 4 rutas con las URL que pide el enunciado, cada una con su nombre para poder usarlas en el menu de la vista.

```php
//web.php
Route::get('/employees/by-id', [EmployeeController::class, 'byId'])->name('employees.byId');
Route::get('/employees/by-lastname', [EmployeeController::class, 'byLastName'])->name('employees.byLastName');
Route::get('/employees/filter-letter', [EmployeeController::class, 'lastNameStartsWith'])->name('employees.starts');
Route::get('/employees/filter-year', [EmployeeController::class, 'bornIn'])->name('employees.born');
```

![Rutas de employees](img/tema04/Paso2.0.1.png)

Compruebo que estan las 4 rutas.

```bash
php artisan route:list --path=employees
```

![Lista de rutas](img/tema04/Paso2.1.png)

---

### 2.5 Ejercicio Paso 3: Crear la vista employees/index.blade.php

Creo la carpeta `resources/views/employees` y dentro el `index.blade.php`. Es la misma vista para las 4 rutas:

- Arriba un menu con `route()` para ir de un listado a otro.
- Si no hay empleados sale el mensaje "No hay empleados que cumplan el criterio." con el `@if ($employees->isEmpty())`.
- El total lo saco con `$employees->count()`.
- La tabla con las 5 columnas en el orden del enunciado, con un `@foreach` para cada empleado.

```html
//index.blade.php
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
```

![Vista parte de arriba](img/tema04/Paso3.1.1.png)

![Vista foreach y edad](img/tema04/Paso3.1.2.png)

**Edad:** la fecha de nacimiento llega como texto, por ejemplo `1999-03-09`. Con `substr` cojo el año `1999` y se lo resto al año actual con `date('Y')`. Despues miro si este año ya ha cumplido comparando el mes y el dia de hoy con `date('m-d')`, si todavia no ha llegado le resto 1.

**Fecha de contratacion:** no hago nada, MySQL ya la da en `YYYY-MM-DD` y la pongo tal cual.

---

### 2.6 Comprobaciones

Entro en cada ruta y compruebo que salen bien:

| URL | Que sale | Total |
|---|---|---|
| `/employees/by-id` | Todos ordenados por ID | 100 |
| `/employees/by-lastname` | Todos por apellido y luego nombre | 100 |
| `/employees/filter-letter` | Los apellidos que empiezan por A | 7 |
| `/employees/filter-year` | Los nacidos en 1990 | 6 |

![by-id](img/tema04/Comprobacion%201.png)

![by-lastname](img/tema04/Comprobacion%202.png)

![filter-letter](img/tema04/Comprobacion%203.png)

![filter-year](img/tema04/Comprobacion%204.png)

---

### 2.7 Entrega

Listado de rutas:

| URI | Nombre |
|---|---|
| `/employees/by-id` | `employees.byId` |
| `/employees/by-lastname` | `employees.byLastName` |
| `/employees/filter-letter` | `employees.starts` |
| `/employees/filter-year` | `employees.born` |

![Lista de rutas para la entrega](img/tema04/Comprobacion%205.png)

Para ver que los datos estan cargados abro la tabla `employees` en DBeaver (conexion `localhost (1)`, puerto `3311`, base de datos `laravel`). Abajo pone que hay 100 filas.

![Tabla employees en DBeaver](img/tema04/Comprobacion%206.png)

---

## 3. 📋 Resumen de comandos utilizados

## Docker

| Comando | Para qué sirve |
|---------|----------------|
| `docker compose cp employees.sql mysql:/employees.sql` | Copiar el sql al contenedor de MySQL |
| `docker compose exec mysql sh -c "mysql ... laravel < /employees.sql"` | Importar el sql en la base de datos `laravel` |
| `docker compose exec php bash` | Entrar en el contenedor de PHP para usar artisan |
| `docker compose exec php php artisan tinker --execute="..."` | Ejecutar algo de Laravel sin entrar al contenedor |

## Laravel (artisan)

| Comando | Para qué sirve |
|---------|----------------|
| `php artisan make:controller EmployeeController` | Crear el controlador |
| `php artisan route:list --path=employees` | Ver solo las rutas de employees |

## Terminal

| Comando | Para qué sirve |
|---------|----------------|
| `clear` | Limpiar la terminal |

---

## 4. 🐞 Problemas encontrados y soluciones

### Problema 1: No se importaba el sql

**Qué estaba haciendo:** Cargar los datos de prueba copiando el `employees.sql` a `/tmp` del contenedor de MySQL.

**Error:**

```
sh: line 1: /tmp/employees.sql: No such file or directory
```

**Causa:** El `docker compose cp` ponia `Copied` pero el archivo no estaba dentro. En el contenedor de MySQL la carpeta `/tmp` va en memoria (tmpfs) y lo que copias ahi con `docker cp` no se ve.

**Solución:** Copiarlo a la raiz `/` en vez de a `/tmp`.

```bash
docker compose cp employees.sql mysql:/employees.sql
docker compose exec mysql sh -c "mysql -ualumno -palumno --default-character-set=utf8mb4 laravel < /employees.sql"
```

**Fuente:** Claude

### Problema 2: La fecha salia con la hora

**Qué estaba haciendo:** Comprobar las rutas en el navegador.

**Error:**

```
2019-12-07 00:00:00
```

**Causa:** Tenia el `$casts` en el modelo con las fechas como `date`. Con eso Laravel convierte la fecha en un objeto y al mostrarla sale con la hora, y el enunciado pide `YYYY-MM-DD`.

![Modelo con el $casts](img/tema04/Paso3.0.png)

**Solución:** Quitar el `$casts` del modelo, asi la fecha llega como la da MySQL.

```php
//app/Models/Employee.php - quitar esto
protected $casts = [
    'emp_birth_date' => 'date',
    'emp_hire_date' => 'date',
];
```

**Fuente:** Claude

### Problema 3: Errores al copiar la lista de rutas

**Qué estaba haciendo:** Copiar lo que sale del `route:list` para la entrega.

**Error:**

```
bash: GET: command not found
bash: HEAD: command not found
bash: Showing: command not found
bash: root@789a9e80a4c3:/var/www/html#: No such file or directory
```

**Causa:** En la terminal de VSCode el clic derecho pega, asi que pegue la salida del comando y bash intento ejecutar cada linea. No rompe nada.

**Solución:** Limpiar la terminal, volver a lanzar el comando y hacer la captura sin darle al clic derecho.

```bash
clear
php artisan route:list --path=employees
```

**Fuente:** Claude

### Problema 4: El año del filtro no cuadra en el enunciado

**Qué estaba haciendo:** El metodo `bornIn`.

**Causa:** En la explicacion del metodo pone 1980 pero en las rutas, las comprobaciones y la rubrica pone 1990.

**Solución:** Usar 1990 que es el que sale en mas sitios.

**Fuente:** Enunciado de la actividad

### Problema 5: En los apellidos por A salen los Álvarez

**Qué estaba haciendo:** Comprobar `/employees/filter-letter`.

**Causa:** La base de datos no distingue las tildes al comparar (`utf8mb4_unicode_ci`), asi que `LIKE 'A%'` tambien saca los que empiezan por Á.

**Solución:** No hay que cambiar nada, Álvarez empieza por A. Salen 7, los 5 Alonso y los 2 Álvarez.

**Fuente:** Claude

---

## 5. ✅ Resultado final

![Resultado final](img/tema04/Comprobacion%202.png)

---

## 6. 💭 Conclusiones

- **Qué he aprendido:** A usar un controlador para sacar los datos y pasarlos a la vista, y a usar la misma vista para varios listados.
- **Qué me ha costado más:** Meter los datos de prueba en el contenedor de MySQL y lo de la fecha con la hora.
- **Qué haría diferente / dudas pendientes:** ...
