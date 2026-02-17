# 🏪 Tienda La Moderna

Sistema POS (Point of Sale) para gestión de inventario, ventas y alertas.

**Stack:** Laravel 11 + Vue 3 + SQL Server + Pinia

---

## 🚀 Instalación Rápida

```bash
# Clonar e instalar dependencias
git clone https://github.com/AvellanaSkywalker/tndalamoderna.git
cd tndalamoderna
composer install
npm install

# Configurar entorno
cp .env.example .env
php artisan key:generate

# Configurar .env (ajustar según tu entorno)
DB_CONNECTION=sqlsrv
DB_HOST=localhost
DB_DATABASE=TiendaLaModerna
SALES_MODE=sp  # sp = Stored Procedures | eloquent = ORM

# Compilar y ejecutar
npm run build
php artisan serve
```

---

## 📚 Documentación

📖 **[Ver Documentación Completa en /docs](docs/README.md)**

Documentos principales:

- **[Refactorización Completada](docs/REFACTORIZACION_COMPLETADA.md)** - Arquitectura dual path (SP/Eloquent)
- **[Guía de Implementación](docs/GUIA_IMPLEMENTACION.md)** - Cómo agregar nuevas features
- **[Migración de Componentes](docs/GUIA_MIGRACION_COMPONENTES.md)** - Refactorizar componentes Vue
- **[Plan de Desarrollo](docs/PLAN_IMPLEMENTACION_VUE_LARAVEL.md)** - Roadmap 8 semanas

---

## 🏗️ Arquitectura

### **3 Capas + Dual Path**

```
Frontend (Vue 3)
    ↓ API calls vía Axios
Controllers (Laravel)
    ↓ Delegación
Services (Lógica de negocio)
    ↓ Abstracción
Repositories → [SP] o [Eloquent]  ← Dual Path configurable
    ↓
Database (SQL Server)
```

### **Estructura del Proyecto**

```
app/
  ├── Services/         # Lógica de negocio
  ├── Repositories/     # Acceso a datos (SP + Eloquent)
  ├── Http/Controllers/ # Thin controllers
  └── Models/           # Eloquent models

resources/js/
  ├── api/
  │   └── client.js     # Cliente Axios configurado
  └── components/       # Todos los componentes
      └── Home/         # Ejemplo: componente Home
          ├── Home.vue  # Template HTML
          ├── Home.js   # Lógica JavaScript
          └── Home.css  # Estilos CSS

docs/                   # 📚 Documentación técnica
```

---

## 🎨 Frontend con Vue 3

### **Patrón de Organización - 3 Archivos Separados**

Cada componente Vue se divide en **3 archivos**:

```
ComponentName.vue   → Template HTML
ComponentName.js    → Lógica (Composition API)
ComponentName.css   → Estilos (scoped)
```

**Estructura:**

```
components/
  └── Products/
      ├── Products.vue    # Template
      ├── Products.js     # Lógica
      └── Products.css    # Estilos
```

### **Ejemplo Simple:**

```vue
<!-- Products.vue -->
<template>
    <div class="products">
        <div v-if="loading">Cargando...</div>
        <div v-else v-for="producto in productos" :key="producto.id">
            {{ producto.Nombre_Producto }}
        </div>
    </div>
</template>

<script src="./Products.js"></script>
<style src="./Products.css" scoped></style>
```

```javascript
// Products.js
import { ref, onMounted } from "vue";
import apiClient from "@/api/client";

export default {
    setup() {
        const productos = ref([]);
        const loading = ref(false);

        const cargarProductos = async () => {
            loading.value = true;
            const response = await apiClient.get("/productos");
            productos.value = response.data;
            loading.value = false;
        };

        onMounted(() => cargarProductos());

        return { productos, loading, cargarProductos };
    },
};
```

### **Llamadas API Directas**

No usamos composables, las llamadas son directas desde el componente:

```javascript
import apiClient from "@/api/client";

// GET
const productos = await apiClient.get("/productos");

// POST
await apiClient.post("/productos", { Nombre_Producto: "Coca Cola" });

// PUT
await apiClient.put("/productos/1", { Precio: 15.5 });

// DELETE
await apiClient.delete("/productos/1");
```

📖 **Guía completa:** [GUIA_FRONTEND.md](GUIA_FRONTEND.md)

**Ejemplo incluido:** `components/Home/` - Componente completo con GET, POST, PUT, DELETE

---

## 🔄 Flujo de la Aplicación

### **Cómo Funciona Todo**

```
Usuario → http://localhost:8000
    ↓
Laravel (web.php) → welcome.blade.php
    ↓
Blade carga → @vite('app.js') + <div id="app">
    ↓
Vue (app.js) → monta componente Home
    ↓
Home.js → apiClient.get('/productos')
    ↓
Laravel (api.php) → ProductController
    ↓
Controller → Service → Repository → SQL Server
    ↓
JSON → Vue actualiza → Usuario ve datos ✅
```

### **Archivos Clave**

| Archivo                             | Función                               |
| ----------------------------------- | ------------------------------------- |
| `public/index.php`                  | Punto de entrada de Laravel           |
| `bootstrap/app.php`                 | Configura rutas (web y api)           |
| `routes/web.php`                    | Rutas que devuelven HTML (Blade)      |
| `routes/api.php`                    | Rutas que devuelven JSON (API)        |
| `resources/views/welcome.blade.php` | HTML base que carga Vue               |
| `resources/js/app.js`               | Inicializa Vue y registra componentes |
| `resources/js/api/client.js`        | Cliente Axios para llamadas HTTP      |
| `resources/js/components/Home/`     | Componente de ejemplo                 |

📖 **Guías detalladas:**

- [FLUJO_COMPLETO_APLICACION.md](FLUJO_COMPLETO_APLICACION.md) - Análisis exhaustivo de cada paso
- [GUIA_RAPIDA_FLUJO.md](GUIA_RAPIDA_FLUJO.md) - Resumen visual y casos de uso

---

## 🔄 Dual Path: SP vs Eloquent

El sistema implementa **dos caminos** para ejecutar operaciones:

### **1. Stored Procedures** (Por defecto)

```env
SALES_MODE=sp
```

- ✅ Usa SPs de SQL Server (modo producción actual)
- ✅ Lógica en base de datos
- ✅ Performance optimizado

### **2. Eloquent ORM** (Alternativo)

```env
SALES_MODE=eloquent
```

- ✅ Usa Eloquent de Laravel (modo migrado)
- ✅ Lógica en PHP, más mantenible
- ✅ Fácil de testear

💡 **Ventaja:** Cambia entre modos sin modificar código, solo `.env`

---

## 🌿 Git Flow

```
master      → Producción (solo merges desde staging)
  ↑
staging     → Pruebas pre-producción
  ↑
dev         → Desarrollo activo (rama principal)
  ↑
feature/*   → Nuevas características
```

### **Comandos comunes**

```bash
# Crear nueva feature
git checkout dev
git checkout -b feature/nueva-funcionalidad

# Trabajar y commitear
git add .
git commit -m "feat: agregar nueva funcionalidad"

# Merge a dev
git checkout dev
git merge feature/nueva-funcionalidad
git push origin dev
```

---

## 📦 Scripts NPM

```bash
npm run dev         # Desarrollo con HMR
npm run build       # Build de producción
npm run preview     # Preview del build
```

---

## 🔧 Configuración .env

```env
# App
APP_NAME="Tienda La Moderna"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database
DB_CONNECTION=sqlsrv
DB_HOST=localhost
DB_PORT=1433
DB_DATABASE=TiendaLaModerna
DB_USERNAME=sa
DB_PASSWORD=tu_password

# Modo de ventas (sp o eloquent)
SALES_MODE=sp
```

---

## 📊 Features Principales

- ✅ **Gestión de Inventario** - Productos, categorías, proveedores
- ✅ **Sistema de Ventas** - POS con cálculo automático
- ✅ **Alertas Inteligentes** - Stock bajo, productos por caducar
- ✅ **Reportes** - Corte diario, reporte semanal (JSON + PDF)
- ✅ **Dual Path** - Migración gradual SP → Eloquent
- ✅ **Arquitectura Moderna** - Services, Repositories, Composables

---

## 🛠️ Stack Tecnológico

| Categoría    | Tecnología              |
| ------------ | ----------------------- |
| **Backend**  | Laravel 11 (PHP 8.2)    |
| **Frontend** | Vue 3 (Composition API) |
| **State**    | Pinia                   |
| **Database** | SQL Server              |
| **PDF**      | DomPDF                  |
| **Build**    | Vite                    |
| **HTTP**     | Axios                   |

---

## 🌐 API Endpoints

El backend expone endpoints RESTful en `/api/*`. **Documentación completa:** [GUIA_API_ENDPOINTS.md](docs/GUIA_API_ENDPOINTS.md)

### **Endpoints Principales**

#### 🛒 Ventas

```bash
GET    /api/ventas                    # Listar ventas
POST   /api/ventas                    # Registrar venta
GET    /api/ventas/{id}               # Ver venta específica
GET    /api/ventas/reportes/corte-diario  # Corte de caja
GET    /api/ventas/{id}/pdf           # Descargar PDF
```

#### 📦 Productos

```bash
GET    /api/productos                 # Listar productos
POST   /api/productos                 # Crear producto
GET    /api/productos/buscar/{query}  # Buscar
GET    /api/productos/stock-bajo      # Stock bajo
POST   /api/productos/{id}/ajustar-stock  # Ajustar inventario
```

#### 🚨 Alertas

```bash
GET    /api/alertas-charola           # Listar alertas
GET    /api/alertas-charola/activas/todas  # Alertas activas
PATCH  /api/alertas-charola/{id}/resolver  # Marcar como resuelta
```

#### 👥 Clientes & 🏭 Proveedores

```bash
GET    /api/clientes                  # Listar clientes
GET    /api/proveedores               # Listar proveedores
# (CRUD completo disponible para ambos)
```

### **Ejemplo de uso desde Vue**

```javascript
// resources/js/composables/useSales.js
import salesApi from "../api/sales.api";

const { data } = await salesApi.getAll({ fecha: "2026-02-17" });
const sale = await salesApi.create({
    cliente_id: 1,
    detalles: [{ producto_id: 5, cantidad: 2, precio_unitario: 50 }],
    metodo_pago: "efectivo",
});
```

📖 **Ver ejemplos completos en:** [docs/GUIA_API_ENDPOINTS.md](docs/GUIA_API_ENDPOINTS.md)

---

## 📞 Soporte

- 📖 Documentación: [/docs](docs/)
- 🐛 Issues: [GitHub Issues](https://github.com/AvellanaSkywalker/tndalamoderna/issues)

---

## 📝 Licencia

Este proyecto es de uso interno para **Tienda La Moderna**.

---

**Última actualización:** Febrero 17, 2026  
**Versión:** 2.0.0 (Refactorizada)
