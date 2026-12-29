# Tema 06: Validaciones, Rutas Resource y Mensajes del Sistema

| | |
|---|---|
| **Fecha de inicio** | 28/12/2026 |
| **Fecha de fin** | 03/01/2027 |
| **Tiempo dedicado** | X horas |
| **Rama de Git** | `tema06` |

---

## 1. 🎯 Objetivo del tema

<!-- Explica con TUS palabras qué había que conseguir en este tema (2-4 líneas).
     No copies el enunciado. -->

Aprender a validar los datos de los formularios antes de guardarlos y a mostrar los errores y los mensajes al usuario.
En el ejercicio lo aplico al CRUD de productos del tema anterior con un `FormRequest`.

---

## 2. 🛠️ Desarrollo paso a paso

<!-- Un apartado por cada paso importante. Para cada uno:
     - Qué haces y POR QUÉ.
     - El comando o el código, en un bloque de código (nunca como captura).
     - Una captura solo si aporta algo visual (navegador, resultado, estructura...). -->

### 2.1 Ejercicio: Crear el FormRequest

Para el ejercicio sigo con el CRUD de productos del tema anterior. Creo la clase `StoreProductRequest`, que sirve para tener las reglas de validacion en un archivo aparte y no meterlas en el controlador, igual que hice con `NoteRequest` en la parte guiada.

```bash
docker compose exec php php artisan make:request StoreProductRequest
```

![Crear el FormRequest](img/tema06/Crear%20FormRequest%201.png)

Laravel crea el archivo en `app/Http/Requests` con el `authorize()` en `false`, asi que lo cambio a `true` porque si no daria el error 403 al enviar el formulario. Despues en `rules()` pongo las reglas que pide el ejercicio:
- `name`: obligatorio, texto y entre 3 y 255 caracteres.
- `description`: obligatorio, texto y minimo 10 caracteres.
- `price`: obligatorio, numerico y minimo 0.01, asi no se puede poner un producto gratis.
- `stock`: obligatorio, numero entero y minimo 0, porque puede no quedar ninguno pero no puede ser negativo.

```php
//app/Http/Requests/StoreProductRequest.php
class StoreProductRequest extends FormRequest
{
    // Si devuelve false, Laravel lanza un error 403
    public function authorize(): bool
    {
        return true;
    }

    // Reglas de validación de los productos
    public function rules(): array
    {
        return [
            'name' => 'required|string|min:3|max:255',
            'description' => 'required|string|min:10',
            'price' => 'required|numeric|min:0.01',
            'stock' => 'required|integer|min:0',
        ];
    }
}
```

![Reglas del FormRequest](img/tema06/Crear%20FormRequest%202.png)

El `prepareForValidation()` no lo uso porque es opcional y el formulario de productos no tiene ningun checkbox, como si pasaba con el `done` de las notas.

---

### 2.2 Ejercicio: Aplicar el FormRequest en el controlador

En el `ProductController` cambio el `Request` por `StoreProductRequest` en `store()` y `update()`. Con eso Laravel ya valida los datos antes de entrar en el metodo, y si algo esta mal vuelve al formulario sin guardar nada. Hay que añadir arriba su `use`, y quito el de `Request` porque ya no se usa.

Tambien cambio el `$request->all()` por `$request->validated()`, que es lo que pide el ejercicio, asi solo se guardan los campos que han pasado la validacion.

Por ultimo añado los mensajes flash con `with()` en los metodos que vuelven al listado. Al crear y actualizar uso `success` y al eliminar `danger`, como en la parte guiada.

```php
//app/Http/Controllers/ProductController.php
use App\Http\Requests\StoreProductRequest;

// Guardar el nuevo producto
public function store(StoreProductRequest $request): RedirectResponse
{
    Product::create($request->validated());
    return redirect()->route('product.index')->with('success', 'Producto creado correctamente.');
}

// Actualizar el producto
public function update(StoreProductRequest $request, Product $product): RedirectResponse
{
    $product->update($request->validated());
    return redirect()->route('product.index')->with('success', 'Producto actualizado correctamente.');
}

// Eliminar un producto
public function destroy(Product $product): RedirectResponse
{
    $product->delete();
    return redirect()->route('product.index')->with('danger', 'Producto eliminado correctamente.');
}
```

![use y metodo store](img/tema06/Aplicar%20FormRequest%201.png)
![Metodos update y destroy](img/tema06/Aplicar%20FormRequest%202.png)

De momento los errores y los mensajes no se ven en la pagina, porque falta ponerlos en las vistas.

---

### 2.3 Ejercicio: Mostrar errores en los formularios

En las vistas `create` y `edit` pongo los errores de dos formas, como pide el ejercicio:
- Al inicio, una lista con todos los errores dentro de un `div` con la clase `alert alert-danger`. Va dentro de un `@if ($errors->any())`, asi si no hay errores no sale nada. Le pongo los mismos colores que use en la parte guiada para los mensajes.
- Debajo de cada campo, su error con `@error` en una etiqueta `<small>` en rojo.

Tambien uso `old()` en todos los campos para que no se borre lo que habia escrito el usuario cuando falla la validacion. El `textarea` no tiene `value`, asi que el `old()` va entre las etiquetas.

```html
//resources/views/products/create.blade.php
@extends('layouts.products')

@section('title', 'Nuevo producto')

@section('content')
    <h2>Crear un nuevo producto</h2>

    @if ($errors->any())
        <div class="alert alert-danger"
            style="padding: 10px; margin-bottom: 20px;
                   background-color: #f8d7da;
                   color: #721c24;
                   border-color: #f5c6cb;
                   border-radius: 5px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('product.store') }}" method="POST">
        @csrf

        <div>
            <label for="name">Nombre:</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required>
            @error('name')
                <small style="color:red">{{ $message }}</small>
            @enderror
        </div>

        <div>
            <label for="description">Descripción:</label>
            <textarea name="description" id="description" required>{{ old('description') }}</textarea>
            @error('description')
                <small style="color:red">{{ $message }}</small>
            @enderror
        </div>

        <div>
            <label for="price">Precio:</label>
            <input type="number" name="price" id="price" step="0.01" value="{{ old('price') }}" required>
            @error('price')
                <small style="color:red">{{ $message }}</small>
            @enderror
        </div>

        <div>
            <label for="stock">Stock:</label>
            <input type="number" name="stock" id="stock" value="{{ old('stock') }}" required>
            @error('stock')
                <small style="color:red">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit">Guardar</button>
        <a href="{{ route('product.index') }}">Cancelar</a>
    </form>
@endsection
```

![Vista create parte 1](img/tema06/Mostrar%20errores%201.png)
![Vista create parte 2](img/tema06/Mostrar%20errores%202.png)

El `edit` es igual, pero al `old()` le paso tambien el dato del producto. Asi al entrar salen los datos que ya tenia y, si falla la validacion, sale lo que acabo de escribir.

```html
//resources/views/products/edit.blade.php
@extends('layouts.products')

@section('title', 'Editar producto')

@section('content')
    <h2>Editar producto</h2>

    @if ($errors->any())
        <div class="alert alert-danger"
            style="padding: 10px; margin-bottom: 20px;
                   background-color: #f8d7da;
                   color: #721c24;
                   border-color: #f5c6cb;
                   border-radius: 5px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('product.update', $product) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="name">Nombre:</label>
            <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required>
            @error('name')
                <small style="color:red">{{ $message }}</small>
            @enderror
        </div>

        <div>
            <label for="description">Descripción:</label>
            <textarea name="description" id="description" required>{{ old('description', $product->description) }}</textarea>
            @error('description')
                <small style="color:red">{{ $message }}</small>
            @enderror
        </div>

        <div>
            <label for="price">Precio:</label>
            <input type="number" name="price" id="price" step="0.01" value="{{ old('price', $product->price) }}" required>
            @error('price')
                <small style="color:red">{{ $message }}</small>
            @enderror
        </div>

        <div>
            <label for="stock">Stock:</label>
            <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}" required>
            @error('stock')
                <small style="color:red">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit">Actualizar</button>
        <a href="{{ route('product.index') }}">Cancelar</a>
    </form>
@endsection
```

![Vista edit](img/tema06/Mostrar%20errores%203.png)

Compruebo que funciona enviando el formulario de crear con todos los datos mal. Salen los errores arriba y en cada campo, y no se borra lo que he escrito.

![Errores en el formulario](img/tema06/Mostrar%20errores%204.png)

---

### 2.4 Ejercicio: Crear el partial para los mensajes

El partial `messages.blade.php` ya lo tenia creado de la parte guiada para las notas, asi que uso el mismo para los productos y no repito codigo. Solo le añado la clase `flash` que pide el ejercicio.

Mira si en la sesion hay un mensaje `success` o `danger`, que son los que mando desde el controlador con `with()`, y lo muestra en verde o en rojo.

```html
//resources/views/_partials/messages.blade.php
@if (session('success'))
    <div class="flash alert alert-success"
        style="padding: 10px; margin-bottom: 20px;
               background-color: #d4edda;
               color: #155724;
               border-color: #c3e6cb;
               border-radius: 5px;">
        {{ session('success') }}
    </div>
@endif

@if (session('danger'))
    <div class="flash alert alert-danger"
        style="padding: 10px; margin-bottom: 20px;
               background-color: #f8d7da;
               color: #721c24;
               border-color: #f5c6cb;
               border-radius: 5px;">
        {{ session('danger') }}
    </div>
@endif
```

![Partial de los mensajes](img/tema06/Partial%20mensajes%201.png)

Despues lo añado con `@include` en el layout de los productos, encima del `@yield('content')`. Al estar en el layout sale en todas las vistas de productos sin tener que ponerlo en cada una.

```html
//resources/views/layouts/products.blade.php
<main>
    @include('_partials.messages')

    @yield('content')
</main>
```

![Include en el layout](img/tema06/Partial%20mensajes%202.png)

El mensaje solo sale una vez, si recargo la pagina desaparece porque es un mensaje flash.

---

### 2.5 Ejercicio: Comprobar las rutas del CRUD

Las rutas de productos ya las cree en el tema anterior con `Route::resource`, asi que aqui no hay que tocar nada, solo compruebo que siguen estando todas.

```bash
docker compose exec php php artisan route:list --path=product
```

![Rutas de product](img/tema06/Comprobar%20rutas%201.png)

Salen las 7 rutas: `index`, `create`, `store`, `edit`, `update`, `show` y `destroy`, cada una con su metodo del controlador.

---

### 2.6 Ejercicio: Probar las validaciones y los mensajes

Por ultimo pruebo todo desde el navegador en `http://localhost:8080/product`.

**Errores:** intento crear un producto con un nombre de 2 letras y una descripcion muy corta. No se guarda y salen los errores arriba y debajo de cada campo. El precio y el stock estan bien, por eso no les sale ningun error. Si dejo un campo vacio ni siquiera se envia, porque el `required` del navegador avisa antes.

![Errores de validacion](img/tema06/Probar%20validaciones%201.png)

**Crear:** corrijo el nombre y la descripcion y le doy a Guardar. Me lleva al listado con el mensaje "Producto creado correctamente."

![Producto creado](img/tema06/Probar%20validaciones%202.png)

**Editar:** le cambio el precio a 19.99 y el stock a 25 al raton y sale "Producto actualizado correctamente."

![Producto actualizado](img/tema06/Probar%20validaciones%203.png)

**Eliminar:** borro el raton y sale "Producto eliminado correctamente." en rojo. En el listado ya solo queda el teclado.

![Producto eliminado](img/tema06/Probar%20validaciones%204.png)

---

## 3. 📋 Resumen de comandos utilizados

## Laravel (artisan)

| Comando | Para qué sirve |
|---------|----------------|
| `php artisan make:request StoreProductRequest` | Crear la clase con las reglas de validacion de los productos |
| `php artisan route:list --path=product` | Ver solo las rutas que empiezan por `product` |

---

## 4. 🐞 Problemas encontrados y soluciones

<!-- Documenta TODOS los problemas, aunque te parezcan tontos.
     Copia el error como texto, no como captura.
     Si no has tenido ningún problema, documenta al menos algo que hayas tenido que investigar. -->

### Problema 1: El checkbox `done` de las notas siempre se guarda como completado

**Qué estaba haciendo:** En la parte guiada, usar el `NoteRequest` con el `prepareForValidation()` para guardar las notas.

**Error:** No sale ningun mensaje de error, pero con esta linea en el `store()` la nota se guarda como completada aunque no marque el checkbox.

```php
//app/Http/Controllers/NoteController.php
$data['done'] = $request->has('done') ? 1 : 0;
```

**Causa:** El `has('done')` mira si el campo existe, no el valor que tiene. Antes funcionaba porque un checkbox sin marcar no se envia, pero ahora el `prepareForValidation()` siempre añade el campo `done` con `true` o `false`, asi que siempre existe y siempre guarda un 1.

**Solución:**

Quito esa linea, porque el `done` ya llega bien desde el `NoteRequest`, y guardo los datos directamente.

```php
//app/Http/Controllers/NoteController.php
public function store(NoteRequest $request): RedirectResponse
{
    Note::create($request->all());

    return redirect()->route('note.index')->with('success', 'Nota guardada correctamente.');
}
```

**Fuente:** [Unidad 7.1 del curso, apartado "campo done"](https://jbeteta-ies.github.io/2025_Laravel_32/content/T07/unidad07_01/)

---

## 5. ✅ Resultado final

<!-- Captura(s) de la aplicación funcionando al terminar el tema. -->

![Errores de validacion](img/tema06/Probar%20validaciones%201.png)
![Producto creado](img/tema06/Probar%20validaciones%202.png)

---

## 6. 💭 Conclusiones

- **Qué he aprendido:** A crear un `FormRequest` con las reglas de validacion, a mostrar los errores con `@error` y a mandar mensajes flash con `with()`
- **Qué me ha costado más:** Los formularios, porque hay que poner el `old()` y el `@error` en cada campo, y entender el checkbox `done` de las notas en la parte guiada
- **Qué haría diferente / dudas pendientes:** Nada
