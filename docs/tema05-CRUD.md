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

## 3. 📋 Resumen de comandos utilizados

## Docker

| Comando | Para qué sirve |
|---------|----------------|
| `docker compose up -d` | Levantar los contenedores en segundo plano |

## Laravel (artisan)

| Comando | Para qué sirve |
|---------|----------------|
| `php artisan make:model Product -m` | Crear el modelo `Product` junto con su migracion |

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
