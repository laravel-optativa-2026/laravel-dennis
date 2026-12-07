# Tema 03: Migraciones y Modelos en Laravel

| | |
|---|---|
| **Fecha de inicio** | 30/11/2026 |
| **Fecha de fin** | 06/12/2026 |
| **Tiempo dedicado** | 2/3 horas |
| **Rama de Git** | `tema03` |

---

## 1. 🎯 Objetivo del tema


Aprender a conectar Laravel con la base de datos de MySQL y a crear las tablas con migraciones en vez de hacerlo a mano, asi como modificarlas despues sin perder los datos.
Tambien saber crear los modelos para poder trabajar con las tablas desde Laravel y meter datos de prueba con una ruta.

---

## 2. 🛠️ Desarrollo paso a paso

<!-- Un apartado por cada paso importante. Para cada uno:
     - Qué haces y POR QUÉ.
     - El comando o el código, en un bloque de código (nunca como captura).
     - Una captura solo si aporta algo visual (navegador, resultado, estructura...). -->

### 2.1 Configuracion de la base de datos en el .env

Antes de tocar nada copio el .env en un .env.example para tener una plantilla, y despues cambio la parte de la base de datos para que Laravel use MySQL en vez de SQLite.
El host es `mysql` porque es el nombre del servicio en el docker-compose.yml, no `127.0.0.1`.

```bash
cp .env .env.example
```

```bash
//.env
#DB_CONNECTION=sqlite
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=alumno
DB_PASSWORD=alumno
```

Despues reinicio los contenedores para que coja los cambios.

```bash
docker compose down
docker compose up -d
```

![Configuracion del .env](img/tema03/Configuración%20de%20la%20Base%20de%20Datos%20en%20Laravel.png)

---

### 2.2 Creacion de la base de datos

Me conecto a MySQL con la extension Database Client de VSCode (host `127.0.0.1`, puerto `3311`, usuario `root`) para poder ver las tablas.

![Base de datos en VSCode](img/tema03/Base%20de%20datos%20en%20VSCode.png)

Creo la base de datos `laravel` y le doy permisos al usuario `alumno`, ya que solo tenia permisos sobre `test`. Lo hago desde la terminal de VSCode en la carpeta `proyecto`:

```bash
docker compose exec mysql mysql -u root -padministrador -e "CREATE DATABASE laravel DEFAULT CHARACTER SET = 'utf8mb4'; GRANT ALL PRIVILEGES ON laravel.* TO 'alumno'@'%'; FLUSH PRIVILEGES;"
```

![Creacion de la base de datos](img/tema03/Creacion%20de%20Database.png)

---

### 2.3 Migraciones por defecto

Entro en el contenedor de PHP y lanzo las migraciones que trae Laravel por defecto, que crean las tablas `users`, `cache` y `jobs`.

```bash
docker compose exec php bash
php artisan migrate
```

![Migracion correcta](img/tema03/Migracion%20Correcta.png)

---

### 2.4 Creacion de la migracion de notes

Creo la migracion de la tabla `notes` con artisan, nunca a mano.

```bash
php artisan make:migration create_notes_table
```

![Crear migracion](img/tema03/Crear%20Migracion.png)

Despues modifico el `up()` para añadir los campos de la nota. El `down()` lo dejo como esta porque ya borra la tabla.

```php
//database/migrations/2026_12_06_183103_create_notes_table.php
public function up(): void
{
    Schema::create('notes', function (Blueprint $table) {
        $table->id();
        $table->string('title', 255)->notNullable();
        $table->text('description', 255)->notNullable();
        $table->boolean('done')->default(false);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('notes');
}
```

![Modificacion del up](img/tema03/Modificacion%20Up.png)

Lanzo la migracion y compruebo que se ha creado la tabla, tambien pruebo a deshacerla y volver a hacerla.

```bash
php artisan migrate
php artisan migrate:rollback
php artisan migrate
```

---

### 2.5 Modificacion de la tabla notes

Primero añado el campo `deadline` directamente en la migracion original haciendo un rollback antes. Esto funciona pero no es buena idea si la tabla ya tiene datos porque se pierden.

```php
//database/migrations/2026_12_06_183103_create_notes_table.php
$table->date('deadline')->nullable();
```

![Tabla notes con deadline](img/tema03/Notes.png)

La forma correcta es crear una migracion nueva que solo añada el campo, en este caso `author` despues de `description`.

```bash
php artisan make:migration update_notes_table
```

```php
//database/migrations/2026_12_06_184030_update_notes_table.php
public function up(): void
{
    Schema::table('notes', function (Blueprint $table) {
        $table->string('author')->after('description')->nullable();
    });
}

public function down(): void
{
    Schema::table('notes', function (Blueprint $table) {
        $table->dropColumn('author');
    });
}
```

![author en notes](img/tema03/author%20en%20notes.png)

Para quitarlo otra vez hago un rollback.

```bash
php artisan migrate:rollback
```

---

### 2.6 Modelo Note y crear una nota con Eloquent

Creo el modelo `Note`, que es el que representa la tabla `notes`.

```bash
php artisan make:model Note
```

```php
//app/Models/Note.php
class Note extends Model
{
    //protected $table = 'app_notas'; En caso de nombre diferente.
}
```

Para probarlo creo una ruta en el web.php que crea una nota. Hay que poner el `use App\Models\Note;` arriba para que sepa que es Note.

```php
//web.php
use App\Models\Note;

Route::get('/crear-nota', function () {
    $note = new Note();
    $note->title = 'Mi primer nota';
    $note->description = 'Descripción de la nota';
    $note->done = false;
    $note->save();

    return 'Nota creada';
});
```

Entrando en `http://localhost:8080/crear-nota` se crea la nota en la base de datos.

![Nota creada](img/tema03/nota%20creada.png)

---

### 2.7 Eliminar una nota

Tambien añado una ruta para borrar la primera nota de la tabla. Pongo un `if` para que no de error si no hay notas.

```php
//web.php
Route::get('/eliminar-nota', function () {
    $note = Note::first(); // Suponiendo que es la primera nota creada
    /** $note = Note::find(3); Si queremos acceder a un ID concreto */
    if ($note) {
        $note->delete();
        return 'Nota eliminada con éxito';
    }
    return 'No hay notas para eliminar';
});
```

---

### 2.8 Propiedades importantes en el modelo

Añado al modelo las propiedades para decirle a Laravel como tratar la tabla:
- `$fillable`: los campos que se pueden rellenar de golpe con `Note::create([...])`.
- `$hidden`: los campos que no salen cuando se devuelve en JSON.
- `$casts`: convierte los tipos, `done` como true/false y `deadline` como fecha.
- `$guarded`: los campos que no se pueden rellenar, en este caso el `id`.
- `$primaryKey`: solo hace falta si la clave primaria no se llama `id`, por eso lo dejo comentado.

```php
//app/Models/Note.php
class Note extends Model
{
    //protected $table = 'app_notas'; En caso de nombre diferente.

    protected $fillable = ['title', 'description', 'done', 'deadline'];
    protected $hidden = ['created_at', 'updated_at'];
    protected $casts = [
        'done' => 'boolean',
        'deadline' => 'date',
    ];
    protected $guarded = ['id'];

    //protected $primaryKey = 'note_id'; En caso de que la clave primaria no se llame id.
}
```

---

### 2.9 Crear modelo y migracion a la vez

Con `-m` se crea el modelo y su migracion con un solo comando, asi te ahorras hacerlo por separado.

```bash
php artisan make:model NewNote -m
```

![Creacion y migracion a la vez](img/tema03/Creacion%20y%20migracion%20a%20la%20vez.png)

---

### 2.10 Ejercicio: Migracion inicial de employees

Creo la migracion de la tabla `employees` desde el contenedor de PHP.

```bash
php artisan make:migration create_employees_table
```

![Crear migracion de employees](img/tema03/Crear%20Migracion%201.png)

En el `up()` pongo los campos que pide el ejercicio. El `emp_id` lo hago con `integer()->primary()` para que sea la clave primaria pero sin autoincremento, si usara `id()` seria autoincremental. No hace falta poner que no sean nulos porque por defecto ya lo son.

```php
//database/migrations/2026_12_06_190241_create_employees_table.php
public function up(): void
{
    Schema::create('employees', function (Blueprint $table) {
        $table->integer('emp_id')->primary();
        $table->string('emp_firstname', 100);
        $table->string('emp_lastname', 100);
        $table->date('emp_birth_date');
        $table->date('emp_hire_date');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('employees');
}
```

![Up de employees](img/tema03/Crear%20Migracion%202.png)

Lanzo la migracion y compruebo en la extension que se ha creado la tabla con sus campos.

```bash
php artisan migrate
```

![Tabla employees creada](img/tema03/Creacin%20Migracion%203.png)

---

### 2.11 Ejercicio: Añadir el campo salary

Para añadir el salario no toco la migracion anterior, creo una nueva que solo añade el campo `salary` despues de `emp_hire_date`. Aqui el `down()` lo tengo que escribir yo para que al hacer rollback se borre la columna.

```bash
php artisan make:migration add_salary_to_employees_table
```

![Crear segunda migracion](img/tema03/Crear%20segunda%20migracion%201.png)

```php
//database/migrations/2026_12_06_190721_add_salary_to_employees_table.php
public function up(): void
{
    Schema::table('employees', function (Blueprint $table) {
        $table->float('salary')->after('emp_hire_date');
    });
}

public function down(): void
{
    Schema::table('employees', function (Blueprint $table) {
        $table->dropColumn('salary');
    });
}
```

![Codigo de la segunda migracion](img/tema03/Crear%20segunda%20migracion%202.png)

```bash
php artisan migrate
```

Compruebo que `salary` aparece justo despues de `emp_hire_date`.

![Campo salary añadido](img/tema03/Crear%20segunda%20migracion%203.png)

---

### 2.12 Ejercicio: Modelo Employee

Creo el modelo `Employee` y lo configuro. Como la clave primaria no se llama `id` y no es autoincremental hay que decirselo con `$primaryKey`, `$incrementing` y `$keyType`. El `$incrementing` va como `public` porque asi lo tiene Laravel.

```bash
php artisan make:model Employee
```

![Crear el modelo Employee](img/tema03/Crear%20el%20modelo%20Employee%201.png)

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

![Codigo del modelo Employee](img/tema03/Crear%20el%20modelo%20Employee%202.png)

---

### 2.13 Ejercicio: Ruta de prueba

Creo la ruta `/crear-empleado` en el web.php para meter un empleado de prueba. Uso `Employee::create()` que funciona gracias al `$fillable`. Hay que añadir arriba el `use App\Models\Employee;` porque si no da error al no encontrar la clase.
El `emp_id` lo pongo yo a mano porque no es autoincremental, por eso si recargo la pagina da error de clave duplicada.

```php
//web.php
use App\Models\Employee;

Route::get('/crear-empleado', function () {
    Employee::create([
        'emp_id' => 1,
        'emp_firstname' => 'Juan',
        'emp_lastname' => 'Pérez García',
        'emp_birth_date' => '1990-05-15',
        'emp_hire_date' => '2024-01-10',
        'salary' => 1850.50,
    ]);

    return 'Empleado creado';
});
```

![Codigo de la ruta](img/tema03/Ruta%20de%20prueba%201.png)

Entro en `http://localhost:8080/crear-empleado` y se crea el empleado.

![Empleado creado](img/tema03/Ruta%20de%20prueba%202.png)

---

### 2.14 Ejercicio: Comprobacion final

Compruebo que las dos migraciones de `employees` estan ejecutadas.

```bash
php artisan migrate:status
```

![Comprobacion final](img/tema03/Comprobación%20final.png)

---

## 3. 📋 Resumen de comandos utilizados

## Docker

| Comando | Para qué sirve |
|---------|----------------|
| `docker compose down` | Parar y eliminar los contenedores |
| `docker compose up -d` | Levantar los contenedores en segundo plano |
| `docker compose exec php bash` | Entrar en el contenedor de PHP para usar artisan |
| `docker compose exec mysql mysql -u root -p` | Entrar en MySQL como root |

## SQL

| Comando | Para qué sirve |
|---------|----------------|
| `CREATE DATABASE laravel DEFAULT CHARACTER SET = 'utf8mb4';` | Crear la base de datos `laravel` |
| `GRANT ALL PRIVILEGES ON laravel.* TO 'alumno'@'%';` | Dar permisos al usuario `alumno` sobre la base de datos |
| `FLUSH PRIVILEGES;` | Recargar los permisos para que se apliquen |
| `SHOW DATABASES;` | Ver las bases de datos que hay |

## Terminal

| Comando | Para qué sirve |
|---------|----------------|
| `cp .env .env.example` | Copiar el .env como plantilla |

## Laravel (artisan)

| Comando | Para qué sirve |
|---------|----------------|
| `php artisan migrate` | Ejecutar las migraciones pendientes |
| `php artisan migrate:status` | Ver que migraciones se han ejecutado y en que lote |
| `php artisan migrate --pretend` | Ver el SQL que lanzaria sin ejecutarlo |
| `php artisan migrate:rollback` | Deshacer el ultimo lote de migraciones |
| `php artisan migrate:rollback --step=2` | Deshacer las 2 ultimas migraciones |
| `php artisan migrate:reset` | Deshacer todas las migraciones |
| `php artisan migrate:refresh` | Deshacer todas y volver a lanzarlas (borra los datos) |
| `php artisan migrate:fresh` | Borrar todas las tablas y volver a migrar (borra los datos) |
| `php artisan make:migration create_notes_table` | Crear una migracion para una tabla nueva |
| `php artisan make:migration update_notes_table` | Crear una migracion para modificar una tabla que ya existe |
| `php artisan make:model Note` | Crear un modelo |
| `php artisan make:model NewNote -m` | Crear un modelo junto con su migracion |
| `php artisan make:migration create_employees_table` | Crear la migracion de la tabla `employees` del ejercicio |
| `php artisan make:migration add_salary_to_employees_table` | Crear la migracion que añade `salary` a `employees` |
| `php artisan make:model Employee` | Crear el modelo `Employee` del ejercicio |

---

## 4. 🐞 Problemas encontrados y soluciones

<!-- Documenta TODOS los problemas, aunque te parezcan tontos.
     Copia el error como texto, no como captura.
     Si no has tenido ningún problema, documenta al menos algo que hayas tenido que investigar. -->

### Problema 1: [Descripción corta]

**Qué estaba haciendo:** ...

**Error:**

```
Pega aquí el mensaje de error completo
```

**Causa:** por qué ocurría (lo que has entendido, no solo lo que has hecho).

**Solución:**

```bash
comando o cambio que lo resolvió
```

**Fuente:** [enlace a la documentación, foro, vídeo...](https://)

### Problema 2: [Descripción corta]

...

---

## 5. ✅ Resultado final

<!-- Captura(s) de la aplicación funcionando al terminar el tema. -->

![Comprobacion final](img/tema03/Comprobación%20final.png)

---

## 6. 💭 Conclusiones

- **Qué he aprendido:** A crear migraciones para bases de datos y como reflejar sus datos
- **Qué me ha costado más:** Configurar la base de datos por no saber donde ir tocando
- **Qué haría diferente / dudas pendientes:** ...
