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
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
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

### 2.2 [Nombre del paso]

...

---

## 3. 📋 Resumen de comandos utilizados

## Laravel (artisan)

| Comando | Para qué sirve |
|---------|----------------|
| `php artisan make:request StoreProductRequest` | Crear la clase con las reglas de validacion de los productos |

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

![Resultado final del tema](img/temaXX/99-resultado-final.png)

---

## 6. 💭 Conclusiones

- **Qué he aprendido:** ...
- **Qué me ha costado más:** ...
- **Qué haría diferente / dudas pendientes:** ...
