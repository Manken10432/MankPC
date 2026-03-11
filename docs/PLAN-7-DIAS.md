# 📅 PLAN DE 7 DÍAS - MankPC

**Objetivo:** Llevar el proyecto del 35% al 80% de completación  
**Metodología:** Iterativo, testeable, documentado  
**Horario sugerido:** 3-4 horas diarias

---

## 📋 DÍA 1: FRONTEND PÚBLICO - ESTRUCTURA

### 🎯 Objetivo
Crear las 4 páginas públicas principales con diseño responsive

### ⏱️ Duración: 3-4 horas

### 📝 Tareas

#### Tarea 1.1: Página de Inicio (home.blade.php)
**Tiempo:** 1 hora

```blade
<!-- Lo que crearás -->
- Hero section con título y descripción
- Sección de servicios (cards)
- Sección de productos destacados
- CTA (Call To Action)
```

**Archivo:** `resources/views/home.blade.php`

#### Tarea 1.2: Página de Servicios
**Tiempo:** 45 min

```blade
- Listado de servicios con icons
- Descripción de cada servicio
- Diseño en grid responsive
```

**Archivo:** `resources/views/services/index.blade.php`

#### Tarea 1.3: Listado de Productos
**Tiempo:** 45 min

```blade
- Grid de productos
- Mostrar nombre, precio, categoría
- Link a detalles (próximamente)
```

**Archivo:** `resources/views/products/index.blade.php`

#### Tarea 1.4: Formulario de Contacto (básico)
**Tiempo:** 30 min

```blade
- Campos: nombre, email, asunto, mensaje
- Validación básica HTML
- Botón enviar
```

**Archivo:** `resources/views/contact/index.blade.php`

### ✅ Verificación
```bash
# Ver que todas las páginas cargan
php artisan serve

# Visitar en navegador:
# http://localhost:8000/
# http://localhost:8000/servicios
# http://localhost:8000/productos
# http://localhost:8000/contacto
```

### 🎓 Aprendizaje del día
- Estructuras Blade (@foreach, @if)
- Componentes Flux UI básicos
- Tailwind CSS para layout
- Responsive design

---

## 📅 DÍA 2: FRONTEND PÚBLICO - INTERACTIVIDAD

### 🎯 Objetivo
Mejorar diseño visual y agregar estilos

### ⏱️ Duración: 3-4 horas

### 📝 Tareas

#### Tarea 2.1: Mejorar Hero Section
**Tiempo:** 1 hora
- Diseño atractivo con imagen de fondo
- Typography mejorada
- Botones CTA destacados

#### Tarea 2.2: Cards de Servicios
**Tiempo:** 1 hora
- Diseño con Flux components
- Icons de servicios
- Hover effects

#### Tarea 2.3: Grid de Productos
**Tiempo:** 1 hora
- Diseño responsive (mobile, tablet, desktop)
- Mostrar imagen, nombre, precio
- Badge de categoría

#### Tarea 2.4: Footer
**Tiempo:** 30 min
- Navegación rápida
- Info de contacto
- Links sociales

### ✅ Verificación
```bash
# Verificar en navegador que se vea bien
# Probar responsive en DevTools (F12)
```

### 🎓 Aprendizaje del día
- Diseño UX/UI
- Tailwind avanzado
- Responsive utilities (@sm, @md, @lg)

---

## 📅 DÍA 3: CONTACTO INTERACTIVO

### 🎯 Objetivo
Implementar formulario de contacto funcional con validación

### ⏱️ Duración: 3-4 horas

### 📝 Tareas

#### Tarea 3.1: Crear componente Livewire ContactForm
**Tiempo:** 1.5 horas

```php
php artisan make:livewire ContactForm

// Lo que implementarás:
- Propiedades: name, email, subject, message
- wire:model para binding
- Validación con $this->validate()
- Envío a base de datos
```

#### Tarea 3.2: Actualizar vista de contacto
**Tiempo:** 1 hora

```blade
<!-- Usar el componente Livewire -->
<livewire:contact-form />
```

#### Tarea 3.3: Tests del componente
**Tiempo:** 1 hora

```php
// tests/Feature/ContactTest.php
public function test_can_submit_contact_form() { ... }
public function test_validates_required_fields() { ... }
```

### ✅ Verificación
```bash
# Llenar formulario en web y verificar que se guarde
# Revisar en tinker:
php artisan tinker
>>> Inquiry::latest()->first()

# Ejecutar tests
php artisan test tests/Feature/ContactTest.php --filter=submit
```

### 🎓 Aprendizaje del día
- Componentes Livewire
- Data binding (wire:model)
- Validación real-time
- Guardando datos en BD

---

## 📅 DÍA 4: CATÁLOGO INTERACTIVO

### 🎯 Objetivo
Agregar filtros y búsqueda interactiva al catálogo

### ⏱️ Duración: 3-4 horas

### 📝 Tareas

#### Tarea 4.1: Crear componente ProductFilter
**Tiempo:** 1.5 horas

```php
php artisan make:livewire ProductFilter

// Implementar:
- $search property
- $category property
- wire:model para inputs
- Query dinámico
```

#### Tarea 4.2: Actualizar vista de productos
**Tiempo:** 1 hora

```blade
<livewire:product-filter />
```

#### Tarea 4.3: Tests
**Tiempo:** 1 hora

```php
// tests/Feature/ProductFilterTest.php
public function test_can_filter_by_category() { ... }
public function test_can_search_products() { ... }
```

### ✅ Verificación
```bash
# Escribir en search en web y verificar que filtra en vivo
# Cambiar categoría y verificar

php artisan test tests/Feature/ProductFilterTest.php
```

### 🎓 Aprendizaje del día
- Scope queries en Livewire
- when() en queries
- Real-time filtering
- Query optimization

---

## 📅 DÍA 5: ADMIN - CRUDS BÁSICO

### 🎯 Objetivo
Crear interfaz de administración para gestionar productos

### ⏱️ Duración: 4-5 horas

### 📝 Tareas

#### Tarea 5.1: Crear Admin Controllers
**Tiempo:** 1.5 horas

```php
php artisan make:controller Admin/ProductController -r
php artisan make:controller Admin/ServiceController -r

// Implementar métodos:
// - index() → lista
// - create() → formulario nuevo
// - store() → guardar
// - edit() → formulario editar
// - update() → actualizar
// - destroy() → eliminar
```

#### Tarea 5.2: Crear Form Requests
**Tiempo:** 1 hora

```php
php artisan make:request StoreProductRequest
php artisan make:request UpdateProductRequest
php artisan make:request StoreServiceRequest

// Implementar validación
```

#### Tarea 5.3: Crear vistas admin
**Tiempo:** 1.5 horas

```
resources/views/admin/products/
├── index.blade.php    (lista)
├── create.blade.php   (nuevo)
└── edit.blade.php     (editar)

resources/views/admin/services/
├── index.blade.php
├── create.blade.php
└── edit.blade.php
```

#### Tarea 5.4: Tests CRUD
**Tiempo:** 1 hora

```php
// tests/Feature/ProductCrudTest.php
```

### ✅ Verificación
```bash
# Login y verificar que puedes:
# - Ver lista de productos
# - Crear nuevo producto
# - Editar producto
# - Eliminar producto

php artisan test tests/Feature/ProductCrudTest.php
```

### 🎓 Aprendizaje del día
- Resource Controllers
- Form Requests
- CRUD completo
- Validación backend

---

## 📅 DÍA 6: ADMIN - UPLOAD & FEATURES AVANZADAS

### 🎯 Objetivo
Agregar upload de imágenes y features más avanzadas

### ⏱️ Duración: 3-4 horas

### 📝 Tareas

#### Tarea 6.1: Upload de imágenes en productos
**Tiempo:** 1.5 horas

```php
// Actualizar Product::class
- Agregar columna 'image' en BD (si no existe)
- Crear migration
- Implementar upload en controller
```

#### Tarea 6.2: Admin dashboard mejorado
**Tiempo:** 1 hora

- Mostrar estadísticas reales
- Links a CRUD
- Últimos productos/consultas

#### Tarea 6.3: Gestión de consultas de contacto
**Tiempo:** 1 hora

```php
php artisan make:controller Admin/InquiryController

// Métodos:
// - index() (ver consultas)
// - show() (detalle)
// - update() (marcar como respondida)
```

#### Tarea 6.4: Tests
**Tiempo:** 30 min

```php
// tests/Feature/ImageUploadTest.php
```

### ✅ Verificación
```bash
# Verificar que puedes:
# - Subir imagen al crear producto
# - Ver imagen en lista
# - Ver estadísticas en dashboard

php artisan test tests/Feature/ImageUploadTest.php
```

### 🎓 Aprendizaje del día
- File uploads
- Storage en Laravel
- Estadísticas con queries
- Transacciones BD

---

## 📅 DÍA 7: POLISH & TESTING

### 🎯 Objetivo
Pulir la aplicación, mejorar UX y completar tests

### ⏱️ Duración: 3-4 horas

### 📝 Tareas

#### Tarea 7.1: Mejorar mensajes de error y validación
**Tiempo:** 1 hora

- Mensajes amigables en validación
- Toast notifications
- Feedback visual

#### Tarea 7.2: Mejorar navegación
**Tiempo:** 1 hora

- Breadcrumbs en admin
- Links consistentes
- Menú admin mejor

#### Tarea 7.3: Testing completo
**Tiempo:** 1.5 horas

```bash
# Ejecutar suite completa
php artisan test --compact

# Covertura de código
php artisan test --coverage
```

#### Tarea 7.4: Documentación final
**Tiempo:** 30 min

- README actualizado
- Instrucciones de setup
- Guía de features

### ✅ Verificación
```bash
# Todos los tests deben pasar
php artisan test --compact

# Sin errores
php artisan tinker -c "exit"
```

### 🎓 Aprendizaje del día
- Testing en profundidad
- Code coverage
- Mejores prácticas

---

## 📊 RESUMEN DEL PLAN

| Día | Tema | Progreso | Status |
|-----|------|----------|--------|
| 1 | Frontend estructura | 35% → 45% | ⏳ |
| 2 | Frontend diseño | 45% → 55% | ⏳ |
| 3 | Contacto interactivo | 55% → 60% | ⏳ |
| 4 | Catálogo filtros | 60% → 70% | ⏳ |
| 5 | Admin CRUD | 70% → 75% | ⏳ |
| 6 | Admin avanzado | 75% → 80% | ⏳ |
| 7 | Polish & Testing | 80% → 85% | ⏳ |

---

## 🎯 ESTADO FINAL ESPERADO

Después de 7 días habrás alcanzado:

```
✅ Frontend público 100%
✅ Contacto interactivo 100%
✅ Catálogo con filtros 100%
✅ Panel admin CRUD 100%
✅ Upload de imágenes 100%
✅ Testing 80%
⏳ Deployment (Fase 8)

TOTAL: 80-85% ✨
```

---

## 🚀 PRÓXIMOS PASOS DESPUÉS DE DÍA 7

1. **Día 8:** Deployment en servidor
2. **Día 9:** Optimización performance
3. **Día 10:** Documentación profesional

---

## 📚 RECURSOS POR DÍA

### Día 1-2
- Blade documentation
- Tailwind CSS utilities
- Flux UI components

### Día 3-4
- Livewire documentation
- Form validation
- Real-time updates

### Día 5-6
- Resource controllers
- Form Requests
- File uploads

### Día 7
- PHPUnit testing
- Code coverage
- Best practices

---

## 🎮 GAMIFICATION

Gana puntos por día:

| Día | Actividad | Puntos |
|-----|-----------|--------|
| 1 | Crear 4 vistas | 100 XP |
| 2 | Mejorar diseño | 100 XP |
| 3 | Livewire component | 150 XP |
| 4 | Filter component | 150 XP |
| 5 | CRUD completo | 200 XP |
| 6 | Features avanzadas | 200 XP |
| 7 | Tests & Polish | 150 XP |

**TOTAL:** 1050 XP 🏆

---

## ⚠️ NOTAS IMPORTANTES

1. **No te apresures** - Mejor ir lento y aprender bien que rápido y superficial
2. **Toma breaks** - 50 min de trabajo, 10 min de descanso
3. **Pregunta dudas** - Cada concepto debe estar 100% claro
4. **Commit a Git** - Al final de cada día
5. **Documenta** - Escribe qué aprendiste

---

## 📞 CHECKPOINTS DIARIOS

Al final de cada día:

```markdown
## Día X - Checkpoint

✅ Completado:
- Tarea 1
- Tarea 2

❌ Pendiente:
- (si hay)

🎓 Aprendí:
- Concepto 1
- Concepto 2

🐛 Problemas encontrados:
- Problema 1 (resuelto)
- Problema 2 (pendiente)

📊 Progreso: XX% → YY%
```

---

¿Estás listo para empezar el Día 1?

