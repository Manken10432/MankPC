# 01 - Planificación del Sistema MankPC

## 🎯 Objetivo de esta Fase

Antes de escribir código, necesitamos **planificar** qué vamos a construir. Esta es la fase más importante porque un buen plan evita rehacer trabajo después.

## 📋 Análisis de Requisitos

### ¿Qué necesita MankPC?

Según el README, el proyecto necesita:

#### Frontend Público (Sin autenticación)
- ✅ Página de inicio
- ✅ Sección de servicios
- ✅ Catálogo de productos con filtros
- ✅ Página de contacto

#### Backend Administrativo (Con autenticación)
- ✅ Panel de administración
- ✅ Gestión de productos
- ✅ Gestión de servicios
- ✅ Ver consultas de clientes

## 🗄️ Diseño de Base de Datos

### Entidades Principales

Vamos a crear 4 tablas principales:

#### 1. **users** (Usuarios/Administradores)
```sql
- id (identificador único)
- name (nombre completo)
- email (correo electrónico, único)
- password (contraseña encriptada)
- email_verified_at (fecha de verificación)
- timestamps (created_at, updated_at)
```

**¿Por qué?** Fortify necesita usuarios para autenticación.

---

#### 2. **categories** (Categorías de Productos)
```sql
- id
- name (ej: "Laptops", "Periféricos")
- slug (URL amigable: "laptops", "perifericos")
- description (texto descriptivo)
- is_active (activo/inactivo)
- timestamps
```

**¿Por qué?** Los productos necesitan organizarse por categorías.

---

#### 3. **products** (Productos)
```sql
- id
- category_id (relación con categories)
- name (nombre del producto)
- slug (URL amigable)
- description (descripción detallada)
- price (precio en decimal)
- stock (cantidad disponible)
- image (ruta de la imagen)
- is_active (visible/oculto)
- timestamps
```

**¿Por qué?** Es el catálogo principal del negocio.

---

#### 4. **services** (Servicios Ofrecidos)
```sql
- id
- name (ej: "Soporte técnico", "Mantenimiento")
- slug
- description
- icon (nombre del ícono para mostrar)
- is_active
- display_order (orden de visualización)
- timestamps
```

**¿Por qué?** MankPC ofrece servicios además de productos.

---

#### 5. **inquiries** (Consultas de Clientes)
```sql
- id
- name (nombre del cliente)
- email (email del cliente)
- phone (teléfono opcional)
- subject (asunto)
- message (mensaje completo)
- status (nuevo/en_proceso/resuelto)
- timestamps
```

**¿Por qué?** Para capturar consultas del formulario de contacto.

---

### Relaciones Entre Tablas

```
categories (1) ←→ (muchos) products
     ↓
Una categoría puede tener muchos productos
Un producto pertenece a una categoría
```

## 🎨 Estructura de Rutas

### Rutas Públicas (sin autenticación)

```php
GET  /              → Página de inicio
GET  /services      → Lista de servicios
GET  /products      → Catálogo de productos
GET  /contact       → Formulario de contacto
POST /contact       → Enviar consulta
```

### Rutas de Autenticación (Fortify)

```php
GET  /login         → Formulario de login
POST /login         → Procesar login
POST /logout        → Cerrar sesión
GET  /register      → Formulario de registro (opcional)
POST /register      → Procesar registro
```

### Rutas Administrativas (requieren autenticación)

```php
GET  /admin/dashboard          → Panel principal
GET  /admin/products           → Lista de productos
GET  /admin/products/create    → Crear producto
GET  /admin/products/{id}/edit → Editar producto
GET  /admin/categories         → Gestión de categorías
GET  /admin/services           → Gestión de servicios
GET  /admin/inquiries          → Ver consultas
```

## 🧩 Componentes Livewire a Crear

### Frontend Público

1. **ProductCatalog** - Catálogo con filtros en tiempo real
   - Búsqueda por nombre
   - Filtro por categoría
   - Filtro por rango de precio
   - Paginación

2. **ContactForm** - Formulario de contacto reactivo
   - Validación en tiempo real
   - Mensaje de éxito/error
   - Limpieza del formulario

### Backend Administrativo

3. **ProductManager** - CRUD de productos
4. **CategoryManager** - CRUD de categorías
5. **ServiceManager** - CRUD de servicios
6. **InquiryList** - Lista de consultas con cambio de estado

## 🎭 Diseño de Vistas (Páginas)

### Layout Principal (plantilla base)

```
┌─────────────────────────────────────┐
│  Header (Logo, Menú de navegación)  │
├─────────────────────────────────────┤
│                                     │
│        Contenido de la página       │
│                                     │
├─────────────────────────────────────┤
│  Footer (Contacto, Redes sociales)  │
└─────────────────────────────────────┘
```

### Página de Inicio

```
┌─────────────────────────────────────┐
│  Hero Section (Título + Call to     │
│  Action)                             │
├─────────────────────────────────────┤
│  Servicios Destacados (3 servicios) │
├─────────────────────────────────────┤
│  Productos Destacados (grid)        │
├─────────────────────────────────────┤
│  Sección "Por qué elegirnos"        │
└─────────────────────────────────────┘
```

### Catálogo de Productos

```
┌──────────┬──────────────────────────┐
│          │  Producto 1              │
│ Filtros  ├──────────────────────────┤
│          │  Producto 2              │
│ Búsqueda ├──────────────────────────┤
│          │  Producto 3              │
│ Categoría├──────────────────────────┤
│          │  [Paginación]            │
│ Precio   │                          │
└──────────┴──────────────────────────┘
```

## 🔐 Sistema de Autenticación

### Roles y Permisos

Por ahora, **simple**:
- Usuario autenticado = Administrador (acceso total)
- Usuario no autenticado = Visitante (solo ve páginas públicas)

En el futuro podrías agregar roles como: SuperAdmin, Editor, Vendedor, etc.

### Middleware

```php
'auth'  → Requiere estar autenticado
'guest' → Solo para visitantes (no autenticados)
```

## 📦 Estructura de Archivos Laravel

```
mankpc/
├── app/
│   ├── Http/
│   │   ├── Controllers/       → Controladores
│   │   └── Requests/          → Validación de formularios
│   ├── Livewire/              → Componentes Livewire
│   └── Models/                → Modelos Eloquent
├── database/
│   ├── factories/             → Factories para testing
│   ├── migrations/            → Migraciones de BD
│   └── seeders/               → Datos de prueba
├── resources/
│   ├── views/
│   │   ├── layouts/           → Plantillas base
│   │   ├── livewire/          → Vistas de componentes
│   │   ├── pages/             → Páginas públicas
│   │   └── admin/             → Vistas del panel admin
│   └── css/                   → Estilos Tailwind
├── routes/
│   └── web.php                → Definición de rutas
├── tests/
│   ├── Feature/               → Tests de funcionalidad
│   └── Unit/                  → Tests unitarios
└── docs/                      → Esta documentación
```

## 🔄 Flujo de Trabajo de Desarrollo

### Orden de Implementación

```
1. Crear modelos y migraciones     ← Empezamos aquí
2. Crear factories y seeders       ← Datos de prueba
3. Configurar autenticación        ← Login/registro
4. Crear vistas públicas básicas   ← Frontend sin funcionalidad
5. Implementar catálogo Livewire   ← Funcionalidad interactiva
6. Crear panel de administración   ← Backend CRUD
7. Escribir tests                  ← Asegurar calidad
8. Refinar UI/UX                   ← Pulir detalles
```

## ✅ Checklist de Planificación

- [✓] Requisitos identificados
- [✓] Base de datos diseñada
- [✓] Rutas planificadas
- [✓] Componentes Livewire definidos
- [✓] Estructura de vistas diseñada
- [✓] Orden de trabajo establecido

## 🎓 Conceptos Aprendidos

### 1. **Modelado de Base de Datos**
   - Identificar entidades (sustantivos del negocio)
   - Definir relaciones (1-a-muchos, muchos-a-muchos)
   - Pensar en campos necesarios

### 2. **RESTful Routing**
   - GET → Mostrar/Leer
   - POST → Crear
   - PUT/PATCH → Actualizar
   - DELETE → Eliminar

### 3. **Separación de Responsabilidades**
   - Frontend público vs Backend administrativo
   - Rutas con/sin autenticación
   - Componentes reutilizables

### 4. **Planificación antes de Código**
   - Diseñar primero, codificar después
   - Visualizar la estructura completa
   - Evitar rehacer trabajo

## 💡 Ejercicio para Ti

**Pregunta de reflexión:**

Si MankPC quisiera agregar un sistema de "carrito de compras" en el futuro, ¿qué nuevas tablas necesitarías? Piensa en:
- ¿Dónde guardar los items del carrito?
- ¿Cómo relacionar con usuarios?
- ¿Qué información guardar de cada compra?

**No necesitas responder ahora**, solo piensa en cómo planificarías la expansión del sistema.

## 📝 Siguiente Paso

Dirígete a **02-BASE-DATOS.md** donde crearemos los modelos, migraciones y relaciones de la base de datos.

---

**Nota importante**: Esta planificación puede ajustarse según avancemos. La flexibilidad es parte del desarrollo ágil. 🔄
