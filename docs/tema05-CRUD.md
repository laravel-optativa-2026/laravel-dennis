# Tema 05: Desarrollo de un CRUD


| | |
|---|---|
| **Fecha de inicio** | 21/12/2026 |
| **Fecha de fin** | 27/12/2026 |
| **Tiempo dedicado** | X horas |
| **Rama de Git** | `tema05` |

---

## 1. 🎯 Objetivo del tema

<!-- Explica con TUS palabras qué había que conseguir en este tema (2-4 líneas).
     No copies el enunciado. -->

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

### Problema 2: [Descripción corta]

...

---

## 5. ✅ Resultado final

<!-- Captura(s) de la aplicación funcionando al terminar el tema. -->

![Resultado final del tema](img/temaXX/99-resultado-final.png)

---

## 6. 💭 Conclusiones

- **Qué he aprendido:** ...
- **Qué me ha costado más:** ...
- **Qué haría diferente / dudas pendientes:** ...
