# 🏪 Tienda La Moderna

Sistema de gestión para tienda desarrollado con Laravel 12 + Vue 3 + Vite.

---

## Requisitos Previos

Antes de comenzar, asegúrate de tener instalado lo siguiente en tu sistema:

### 1. **XAMPP** (o servidor web alternativo)

- Descarga e instala XAMPP desde: https://www.apachefriends.org/
- Versión recomendada: PHP 8.2 o superior
- Inicia los servicios de **Apache** y **MySQL**

### 2. **Composer** (Gestor de dependencias de PHP)

- Descarga desde: https://getcomposer.org/download/
- Verifica la instalación:

```bash
composer --version
```

### 3. **Node.js y npm** (Gestor de paquetes de JavaScript)

- Descarga desde: https://nodejs.org/ (versión LTS recomendada)
- Verifica la instalación:

```bash
node --version
npm --version
```

### 4. **Git** (Control de versiones)

- Descarga desde: https://git-scm.com/
- Verifica la instalación:

```bash
git --version
```

---

##  Estrategia de ramas (Git Flow)

El proyecto sigue un flujo de trabajo basado en tres ramas principales:

### `master` (o `main`)
- **Propósito**: Contiene el código listo para producción.
- **Características**:
  - Solo se fusionan cambios desde `staging` después de pruebas exhaustivas.
  - Cada commit en `master` debería idealmente ir acompañado de una etiqueta de versión (ej. `v1.0.0`).
  - Está protegida contra merges directos; solo se aceptan Pull Requests desde `staging` con revisión de calidad.

### `staging`
- **Propósito**: Entorno de preproducción para validación final y pruebas de integración.
- **Características**:
  - Se despliega automáticamente en un servidor de pruebas (staging) para que el equipo de QA o el cliente puedan validar.
  - Recibe merges desde `dev` una vez que las funcionalidades están completas y pasan las pruebas unitarias.
  - Desde aquí se hacen los merges a `master` cuando se aprueba el release.

### `dev` (o `develop`)
- **Propósito**: Rama de integración continua para el desarrollo diario.
- **Características**:
  - Todos los desarrolladores crean ramas de funcionalidad (`feature/*`) a partir de `dev`.
  - Una vez que una funcionalidad está terminada y probada localmente, se fusiona mediante Pull Request a `dev`.
  - En `dev` se ejecutan las pruebas automáticas (CI) y se realizan integraciones frecuentes.

### Flujo de trabajo típico

1. Crear una rama desde `dev`:  
   `git checkout -b feature/nueva-funcionalidad dev`
2. Desarrollar y hacer commits en la rama `feature`.
3. Abrir un Pull Request hacia `dev`.
4. Tras revisión y aprobación, fusionar la rama a `dev`.
5. Cuando se alcanza un hito, se crea un Pull Request de `dev` a `staging` para pruebas.
6. Una vez validado en `staging`, se fusiona a `master` y se despliega a producción.

Este flujo garantiza que **master** esté siempre estable, **staging** sea un reflejo fiel de lo que irá a producción y **dev** sea el área de trabajo activa.

---

## Instalación y Configuración

### Paso 1: Clonar el repositorio

```bash
git clone <url-del-repositorio>
cd tndalamoderna
```

### Paso 2: Crear archivo de configuración

```bash
# Copia el archivo de ejemplo
copy .env.example .env
```

### Paso 3: Configurar base de datos

Edita el archivo `.env` y configura la conexión a tu base de datos:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tienda_moderna
DB_USERNAME=root
DB_PASSWORD=
```

> **Nota:** Crea la base de datos `tienda_moderna` en phpMyAdmin antes de continuar.

---

## COMANDOS PRINCIPALES

### Instalar Dependencias

```bash
# Instalar dependencias de PHP (Laravel)
composer install

# Instalar dependencias de JavaScript (Vue, Vite)
npm install
```

### Generar Key de Laravel

```bash
php artisan key:generate
```

### Ejecutar Migraciones

```bash
php artisan migrate
```

### LEVANTAR EL PROYECTO

**Abre dos terminales diferentes:**

#### Terminal 1 - Servidor Laravel:

```bash
php artisan serve
```

> **Servidor corriendo en:** http://localhost:8000

#### Terminal 2 - Servidor de desarrollo Vite (Frontend):

```bash
npm run dev
```

> **Hot reload activo** para detectar cambios en tiempo real

---

## Arquitectura del Proyecto

Este proyecto sigue el patrón **MVC (Model-View-Controller)** de Laravel, integrado con Vue 3 para el frontend.

### Estructura MVC

```
MVC Pattern
├── Model (Modelos)      → Lógica de datos y base de datos
├── View (Vistas)        → Presentación (Vue components + Blade)
└── Controller (Controladores) → Lógica de negocio
```

### 📁 Estructura del Proyecto

#### BACKEND (Laravel)

```
app/
├── Http/
│   └── Controllers/          #  Controladores (lógica de negocio)
│       ├── Controller.php    # Controlador base
│       └── TestController.php # Ejemplo de controlador
│
├── Models/                   #  Modelos (Eloquent ORM)
│   └── User.php              # Modelo de usuario
│
└── Providers/                #  Proveedores de servicios
    └── AppServiceProvider.php

config/                       #  Archivos de configuración
├── app.php
├── database.php
└── ...

database/
├── migrations/               #  Migraciones de base de datos
└── seeders/                  #  Seeders (datos iniciales)

routes/
├── web.php                   #  Rutas web
└── console.php               # Comandos Artisan

public/
└── index.php                 #  Punto de entrada de Laravel
```

#### FRONTEND (Vue 3 + Vite)

```
resources/
├── css/
│   └── app.css              # Estilos globales
│
├── js/
│   ├── app.js               #  Punto de entrada Vue
│   ├── bootstrap.js         # Configuración inicial
│   │
│   └── components/          #  Componentes Vue
│       ├── testcomponente/
│       │   ├── TestComponent.vue  # Componente Vue
│       │   ├── test.js            # Lógica del componente
│       │   └── test.css           # Estilos del componente
│       │
│       ├── inventory/       # Módulo de inventario
│       ├── sales/           # Módulo de ventas
│       └── alerts/          # Módulo de alertas
│
└── views/
    └── welcome.blade.php    #  Vista principal Blade
```

---

## Trabajar con el Frontend (Vue 3)

### Estructura de Componentes

Cada componente Vue sigue esta estructura organizada:

```
components/
└── nombre-modulo/
    ├── NombreComponent.vue    # Template del componente
    ├── nombre.js              # Lógica y métodos
    └── nombre.css             # Estilos del componente
```

### Crear un Nuevo Componente

#### 1. Crear la estructura de archivos

**Componente Vue** (`components/productos/ProductoComponent.vue`):

```vue
<template>
    <div class="producto-container">
        <h1>{{ titulo }}</h1>
        <p>{{ descripcion }}</p>
    </div>
</template>

<script src="./producto.js"></script>
<style src="./producto.css"></style>
```

**Lógica** (`components/productos/producto.js`):

```javascript
export default {
    name: "ProductoComponent",
    data() {
        return {
            titulo: "Productos",
            descripcion: "Lista de productos disponibles",
        };
    },
    methods: {
        obtenerProductos() {
            // Lógica para obtener productos
        },
    },
};
```

**Estilos** (`components/productos/producto.css`):

```css
.producto-container {
    padding: 2rem;
    background: #f7fafc;
}
```

#### 2. Registrar el componente en `app.js`

Edita `resources/js/app.js`:

```javascript
import { createApp } from "vue";
import ProductoComponent from "./components/productos/ProductoComponent.vue";
import "../css/app.css";

createApp(ProductoComponent).mount("#app");
```

#### 3. Exponer el componente en la vista

Edita `resources/views/welcome.blade.php`:

```html
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <title>Tienda La Moderna</title>
        @vite('resources/js/app.js')
    </head>
    <body>
        <div id="app"></div>
    </body>
</html>
```

### Consumir APIs desde Vue

```javascript
// GET request
async obtenerDatos() {
  const response = await fetch('/api/productos')
  const data = await response.json()
  this.productos = data
}

// POST request
async crearProducto() {
  const response = await fetch('/api/productos', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    },
    body: JSON.stringify(this.form)
  })
  const data = await response.json()
}
```

---

## Trabajar con el Backend (Laravel)

### Crear un Controlador

#### 1. Generar controlador con Artisan

```bash
php artisan make:controller ProductoController
```

#### 2. Definir métodos en el controlador

Edita `app/Http/Controllers/ProductoController.php`:

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProductoController extends Controller
{
    // GET - Listar todos los productos
    public function index(): JsonResponse
    {
        $productos = [
            ['id' => 1, 'nombre' => 'Producto 1', 'precio' => 100],
            ['id' => 2, 'nombre' => 'Producto 2', 'precio' => 200],
        ];

        return response()->json([
            'success' => true,
            'data' => $productos
        ], 200);
    }

    // POST - Crear nuevo producto
    public function store(Request $request): JsonResponse
    {
        $datos = $request->all();

        return response()->json([
            'success' => true,
            'message' => 'Producto creado',
            'data' => $datos
        ], 201);
    }

    // GET - Obtener un producto
    public function show($id): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => ['id' => $id, 'nombre' => 'Producto ' . $id]
        ], 200);
    }

    // PUT - Actualizar producto
    public function update(Request $request, $id): JsonResponse
    {
        $datos = $request->all();

        return response()->json([
            'success' => true,
            'message' => "Producto {$id} actualizado",
            'data' => $datos
        ], 200);
    }

    // DELETE - Eliminar producto
    public function destroy($id): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => "Producto {$id} eliminado"
        ], 200);
    }
}
```

### Registrar Rutas

Edita `routes/web.php`:

```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;

Route::get('/', function () {
    return view('welcome');
});

// Rutas API para productos
Route::prefix('api/productos')->group(function () {
    Route::get('/', [ProductoController::class, 'index']);
    Route::post('/', [ProductoController::class, 'store']);
    Route::get('/{id}', [ProductoController::class, 'show']);
    Route::put('/{id}', [ProductoController::class, 'update']);
    Route::delete('/{id}', [ProductoController::class, 'destroy']);
});
```

### Rutas Disponibles

| Método | Ruta                  | Controlador | Descripción  |
| ------ | --------------------- | ----------- | ------------ |
| GET    | `/api/productos`      | `index()`   | Listar todos |
| POST   | `/api/productos`      | `store()`   | Crear nuevo  |
| GET    | `/api/productos/{id}` | `show()`    | Ver uno      |
| PUT    | `/api/productos/{id}` | `update()`  | Actualizar   |
| DELETE | `/api/productos/{id}` | `destroy()` | Eliminar     |

---

## Trabajar con Modelos

### Crear un Modelo

```bash
# Crear modelo con migración y factory
php artisan make:model Producto -mf
```

### Definir el Modelo

Edita `app/Models/Producto.php`:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'stock'
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'stock' => 'integer'
    ];
}
```

### Usar el Modelo en el Controlador

```php
use App\Models\Producto;

public function index()
{
    $productos = Producto::all();
    return response()->json($productos);
}

public function store(Request $request)
{
    $producto = Producto::create($request->all());
    return response()->json($producto, 201);
}
```

---

## 🛠️ Comandos Útiles

### Laravel Artisan

```bash
# Crear migración
php artisan make:migration create_productos_table

# Ejecutar migraciones
php artisan migrate
```

---

## Componente de Prueba

El proyecto incluye un componente de ejemplo `TestComponent` con CRUD completo:

**URL de prueba:** http://localhost:8000

**Endpoints disponibles:**

- `GET /api/test` - Listar recursos
- `GET /api/test/{id}` - Ver un recurso
- `POST /api/test` - Crear recurso
- `PUT /api/test/{id}` - Actualizar recurso
- `DELETE /api/test/{id}` - Eliminar recurso

---

## Tecnologías Utilizadas

- **Backend:** Laravel 12 (PHP 8.2)
- **Frontend:** Vue 3 (Composition API)
- **Build Tool:** Vite
- **Base de Datos:** MySQL
- **Estilos:** CSS3 (Custom)

---

## Contribución

1. Fork el proyecto
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

> **Nota:** Asegúrate de que tu rama base sea `dev` y sigue el flujo de ramas descrito en la sección correspondiente.

---

## Autor

Tienda La Moderna - Sistema de Gestión