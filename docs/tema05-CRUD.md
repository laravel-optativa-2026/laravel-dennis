# Tema 05: Desarrollo de un CRUD


| | |
|---|---|
| **Fecha de inicio** | 21/12/2026 |
| **Fecha de fin** | 27/12/2026 |
| **Tiempo dedicado** | 7 horas |
| **Rama de Git** | `tema05` |

---

## 1. 🎯 Objetivo del tema

<!-- Explica con TUS palabras qué había que conseguir en este tema (2-4 líneas).
     No copies el enunciado. -->

Aprender a hacer un CRUD en Laravel para crear, ver, editar y borrar registros desde el navegador.
En el ejercicio lo hago con productos usando un controlador resource y `Route::resource`.

---

## 2. 🛠️ Desarrollo paso a paso

<!-- Un apartado por cada paso importante. Para cada uno:
     - Qué haces y POR QUÉ.
     - El comando o el código, en un bloque de código (nunca como captura).
     - Una captura solo si aporta algo visual (navegador, resultado, estructura...). -->

### 2.1 Ejercicio: Preparar el entorno

Para el ejercicio uso el mismo proyecto de los temas anteriores, asi no tengo que crear uno nuevo. Primero levanto los contenedores desde la carpeta `proyecto`.

```bash
docker compose up -d
```

![Levantar los contenedores](img/tema05/Preparar%20entorno%201.png)

Despues creo el modelo `Product` y su migracion a la vez con el `-m`, como en el tema 3. Laravel ya le pone a la tabla el nombre en plural, `products`.

```bash
docker compose exec php php artisan make:model Product -m
```

![Crear el modelo y la migracion](img/tema05/Preparar%20entorno%202.png)

---

### 2.2 Ejercicio: Crear la tabla y el modelo

Modifico el `up()` de la migracion que se ha creado para poner los campos que pide el ejercicio. El `id` lo pongo con `bigIncrements` que es lo que pide la tabla, aunque hace lo mismo que `id()`. Para el precio uso `decimal(8, 2)` para que guarde 2 decimales. No pongo que no sean nulos porque por defecto ya lo son, y el `created_at` y `updated_at` los crea solo el `timestamps()`.

```php
//database/migrations/2026_12_28_165122_create_products_table.php
public function up(): void
{
    Schema::create('products', function (Blueprint $table) {
        $table->bigIncrements('id');
        $table->string('name', 255);
        $table->text('description');
        $table->decimal('price', 8, 2);
        $table->integer('stock');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('products');
}
```

![Migracion de products](img/tema05/Crear%20la%20tabla%201.png)

Lanzo la migracion y despues compruebo desde MySQL que la tabla `products` se ha creado con todos sus campos.

```bash
docker compose exec php php artisan migrate
docker compose exec mysql mysql -u alumno -palumno laravel -e "DESCRIBE products;"
```

![Migracion y tabla products](img/tema05/Crear%20la%20tabla%202.png)

Por ultimo en el modelo `Product` pongo el `$fillable` con los campos que se pueden rellenar de golpe, para poder usar `Product::create()` mas adelante en el controlador.

```php
//app/Models/Product.php
class Product extends Model
{
    protected $fillable = ['name', 'description', 'price', 'stock'];
}
```

![Modelo Product](img/tema05/Crear%20la%20tabla%203.png)

---

### 2.3 Ejercicio: Crear el controlador resource

Creo el controlador con `--resource`, que hace que Laravel ya te cree los 7 metodos del CRUD vacios (`index`, `create`, `store`, `show`, `edit`, `update` y `destroy`), asi solo tengo que rellenarlos.

```bash
docker compose exec php php artisan make:controller ProductController --resource
```

![Crear el controlador resource](img/tema05/Controlador%20resource%201.png)

Despues relleno cada metodo. Dejo los comentarios que pone Laravel encima de cada uno porque asi se sabe que hace cada metodo.
- `index`: saca todos los productos con `Product::all()` y se los pasa a la vista con `compact()`.
- `create`: solo devuelve la vista con el formulario.
- `store`: guarda el producto con `Product::create()`, que funciona gracias al `$fillable` del modelo, y vuelve al listado.
- `show` y `edit`: devuelven la vista del producto. En vez de recibir el `$id` como lo crea Laravel, recibo directamente el `Product $product` y Laravel ya busca el producto solo, como en la parte guiada con las notas.
- `update`: actualiza el producto con lo que llega del formulario y vuelve al listado.
- `destroy`: borra el producto y vuelve al listado.

Tambien pongo lo que devuelve cada metodo, `View` o `RedirectResponse`, por eso hay que añadir sus `use` arriba junto con el del modelo.

```php
//app/Http/Controllers/ProductController.php
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        Product::create($request->all());
        return redirect()->route('product.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product): View
    {
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product): View
    {
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $product->update($request->all());
        return redirect()->route('product.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();
        return redirect()->route('product.index');
    }
}
```

![Controlador parte 1](img/tema05/Controlador%20resource%202.png)
![Controlador parte 2](img/tema05/Controlador%20resource%203.png)

---

### 2.4 Ejercicio: Definir las rutas

En vez de poner las 7 rutas una a una como hice con las notas, con `Route::resource` se crean todas de golpe y ya conectadas con los metodos del controlador. Hay que añadir arriba el `use` del `ProductController` porque si no da error al no encontrar la clase.

```php
//routes/web.php
use App\Http\Controllers\ProductController;

// Tema 06 - Ejercicio CRUD de productos
Route::resource('product', ProductController::class);
```

![use del ProductController](img/tema05/Definir%20rutas%201.png)
![Route resource](img/tema05/Definir%20rutas%202.png)

Compruebo que se han creado las rutas con `route:list` y el `--path=product` para que solo salgan las de productos. Salen las 7 con su nombre (`product.index`, `product.create`, `product.store`...) y el metodo del controlador al que van, por eso en el controlador puedo usar `route('product.index')` sin haberle puesto yo el nombre.

```bash
docker compose exec php php artisan route:list --path=product
```

![Rutas de product](img/tema05/Definir%20rutas%203.png)

---

### 2.5 Ejercicio: Crear las vistas

Creo la carpeta `resources/views/products` con las 4 vistas que pide el ejercicio. Las hago igual que las de las notas en la parte guiada, con un layout y el `@extends` y `@section` en cada vista.

Primero creo un layout para los productos con el menu para ir al listado o crear uno nuevo. No uso el `app.blade.php` de las notas porque su menu lleva a las notas.

```html
//resources/views/layouts/products.blade.php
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
        @yield('content')
    </main>
</body>
</html>
```

![Layout de productos](img/tema05/Crear%20vistas%201.png)

En el `index` pongo una tabla como pide el ejercicio, con los enlaces para ver y editar y un formulario para eliminar. El eliminar tiene que ser un formulario con `@csrf` y `@method('DELETE')` porque un enlace solo hace GET y la ruta de `destroy` es DELETE. Uso `@forelse` para que si no hay productos salga un mensaje en vez de la tabla vacia.

```html
//resources/views/products/index.blade.php
@extends('layouts.products')

@section('title', 'Listado de productos')

@section('content')
    <h2>Listado de productos</h2>

    <a href="{{ route('product.create') }}">Crear producto</a>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->price }} €</td>
                    <td>{{ $product->stock }}</td>
                    <td>
                        <a href="{{ route('product.show', $product) }}">Ver</a> |
                        <a href="{{ route('product.edit', $product) }}">Editar</a>
                        <form action="{{ route('product.destroy', $product) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No hay productos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
```

![Vista index parte 1](img/tema05/Crear%20vistas%202.png)
![Vista index parte 2](img/tema05/Crear%20vistas%203.png)

En el `create` hago el formulario con los 4 campos, que va a la ruta `product.store` por POST. Hay que poner el `@csrf` porque si no da el error 419. En el precio pongo `step="0.01"` porque si no el navegador no deja meter decimales.

```html
//resources/views/products/create.blade.php
@extends('layouts.products')

@section('title', 'Nuevo producto')

@section('content')
    <h2>Crear un nuevo producto</h2>

    <form action="{{ route('product.store') }}" method="POST">
        @csrf

        <div>
            <label for="name">Nombre:</label>
            <input type="text" name="name" id="name" required>
        </div>

        <div>
            <label for="description">Descripción:</label>
            <textarea name="description" id="description" required></textarea>
        </div>

        <div>
            <label for="price">Precio:</label>
            <input type="number" name="price" id="price" step="0.01" required>
        </div>

        <div>
            <label for="stock">Stock:</label>
            <input type="number" name="stock" id="stock" required>
        </div>

        <button type="submit">Guardar</button>
        <a href="{{ route('product.index') }}">Cancelar</a>
    </form>
@endsection
```

![Vista create](img/tema05/Crear%20vistas%204.png)

El `edit` es igual que el `create` pero con los campos ya rellenos con los datos del producto y con `@method('PUT')`, porque los formularios solo pueden hacer GET o POST y la ruta de `update` es PUT.

```html
//resources/views/products/edit.blade.php
@extends('layouts.products')

@section('title', 'Editar producto')

@section('content')
    <h2>Editar producto</h2>

    <form action="{{ route('product.update', $product) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="name">Nombre:</label>
            <input type="text" name="name" id="name" value="{{ $product->name }}" required>
        </div>

        <div>
            <label for="description">Descripción:</label>
            <textarea name="description" id="description" required>{{ $product->description }}</textarea>
        </div>

        <div>
            <label for="price">Precio:</label>
            <input type="number" name="price" id="price" step="0.01" value="{{ $product->price }}" required>
        </div>

        <div>
            <label for="stock">Stock:</label>
            <input type="number" name="stock" id="stock" value="{{ $product->stock }}" required>
        </div>

        <button type="submit">Actualizar</button>
        <a href="{{ route('product.index') }}">Cancelar</a>
    </form>
@endsection
```

![Vista edit](img/tema05/Crear%20vistas%205.png)

Y el `show` solo enseña los datos del producto y un enlace para volver al listado.

```html
//resources/views/products/show.blade.php
@extends('layouts.products')

@section('title', $product->name)

@section('content')
    <h2>{{ $product->name }}</h2>

    <p><strong>Descripción:</strong> {{ $product->description }}</p>
    <p><strong>Precio:</strong> {{ $product->price }} €</p>
    <p><strong>Stock:</strong> {{ $product->stock }} unidades</p>

    <a href="{{ route('product.index') }}">Volver</a>
@endsection
```

![Vista show](img/tema05/Crear%20vistas%206.png)

---

### 2.6 Ejercicio: Probar el CRUD completo

Pruebo todo desde el navegador entrando en `http://localhost:8080/product`. Al principio no hay productos, asi que sale el mensaje del `@empty`.

![Listado vacio](img/tema05/Probar%20CRUD%201.png)

**Crear:** le doy a "Crear producto" y sale el formulario vacio. Lo relleno y le doy a Guardar.

![Formulario de crear](img/tema05/Probar%20CRUD%202.png)
![Formulario relleno](img/tema05/Probar%20CRUD%203.png)

Me lleva otra vez al listado y ya sale el producto. Creo otro mas para que haya dos en la tabla.

![Listado con los productos](img/tema05/Probar%20CRUD%204.png)

**Editar:** le doy a "Editar" en el teclado y sale el formulario con sus datos ya puestos. Le cambio el precio a 49.99 y el stock a 10 y le doy a Actualizar.

![Formulario de editar](img/tema05/Probar%20CRUD%205.png)
![Formulario con los cambios](img/tema05/Probar%20CRUD%206.png)

En el listado se ve que el teclado ya tiene el precio y el stock nuevos.

![Listado despues de editar](img/tema05/Probar%20CRUD%207.png)

**Ver:** le doy a "Ver" y sale el detalle del producto con todos sus datos, tambien la descripcion que no sale en la tabla.

![Detalle del producto](img/tema05/Probar%20CRUD%208.png)

**Eliminar:** vuelvo al listado y le doy a "Eliminar" en el raton. Se borra y en el listado ya solo queda el teclado.

![Listado despues de eliminar](img/tema05/Probar%20CRUD%209.png)

Todo funciona sin errores. Como en la parte guiada, el eliminar no pide confirmacion, en un proyecto real habria que ponerla para no borrar algo sin querer.

---

## 3. 📋 Resumen de comandos utilizados

## Docker

| Comando | Para qué sirve |
|---------|----------------|
| `docker compose up -d` | Levantar los contenedores en segundo plano |
| `docker compose exec mysql mysql -u alumno -palumno laravel -e "DESCRIBE products;"` | Ver los campos de la tabla `products` desde MySQL |

## Laravel (artisan)

| Comando | Para qué sirve |
|---------|----------------|
| `php artisan make:model Product -m` | Crear el modelo `Product` junto con su migracion |
| `php artisan migrate` | Ejecutar las migraciones pendientes, en este caso la de `products` |
| `php artisan make:controller ProductController --resource` | Crear el controlador con los 7 metodos del CRUD ya hechos |
| `php artisan route:list --path=product` | Ver solo las rutas que empiezan por `product` |

---

## 4. 🐞 Problemas encontrados y soluciones

<!-- Documenta TODOS los problemas, aunque te parezcan tontos.
     Copia el error como texto, no como captura.
     Si no has tenido ningún problema, documenta al menos algo que hayas tenido que investigar. -->

### Problema 1: Error de PHP en VS Code

**Qué estaba haciendo:** Rellenar el `ProductController` en VS Code. No afecta al resultado porque la aplicacion funciona bien, pero salia todo el rato el panel Output con errores y un aviso abajo a la derecha.

**Error:**

```
[error] Laravel Extra Intellisense Error:
"php" no se reconoce como un comando interno o externo,
programa o archivo por lotes ejecutable.
```

```
Cannot validate since a PHP installation could not be found.
Use the setting 'php.validate.executablePath' to configure the PHP executable.
```

![Error de PHP en VS Code](img/tema05/Problema%20php%201.jpg)

**Causa:** En Windows no tengo PHP instalado, solo esta dentro del contenedor de Docker. La extension Laravel Extra Intellisense (la del autocompletado de rutas y vistas) y la validacion de PHP que trae VS Code intentan ejecutar `php` en el ordenador y no lo encuentran.

**Solución:**

Creo el archivo `.vscode/settings.json` en la carpeta `laravel-dennis` para decirle a la extension que ejecute PHP dentro del contenedor `proyecto-php-1`, y quito la validacion de VS Code porque ya revisa los errores Intelephense. El `.vscode` no se sube a git porque esta en el `.gitignore`.

```json
//.vscode/settings.json
{
    "LaravelExtraIntellisense.basePath": "proyecto/src",
    "LaravelExtraIntellisense.basePathForCode": "/var/www/html",
    "LaravelExtraIntellisense.phpCommand": "docker exec -w /var/www/html proyecto-php-1 php -r \"{code}\"",
    "php.validate.enable": false
}
```

Despues de volver a abrir VS Code ya salen `[info]` en vez de los errores. Eso si, para que funcione Docker tiene que estar arrancado.

![Error de PHP solucionado](img/tema05/Problema%20php%202.png)

**Fuente:** [README de Laravel Extra Intellisense, apartado "Sample config to use docker"](https://marketplace.visualstudio.com/items?itemName=amiralizadeh9480.laravel-extra-intellisense)

---

## 5. ✅ Resultado final

<!-- Captura(s) de la aplicación funcionando al terminar el tema. -->

![Listado de productos](img/tema05/Probar%20CRUD%207.png)
![Detalle del producto](img/tema05/Probar%20CRUD%208.png)

---

## 6. 💭 Conclusiones

- **Qué he aprendido:** A hacer un CRUD entero, a crear el controlador con `--resource` y las rutas con `Route::resource`, y a usar `@method('PUT')` y `@method('DELETE')` en los formularios porque solo pueden hacer GET o POST
- **Qué me ha costado más:** Las vistas, porque son muchas y hay que tener cuidado con los nombres de las rutas y los campos, y el error de PHP en VS Code por no tener PHP instalado fuera de Docker
- **Qué haría diferente / dudas pendientes:** Nada
