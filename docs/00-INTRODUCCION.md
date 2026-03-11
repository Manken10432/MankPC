# MankPC - Guía de Desarrollo Completa

## Bienvenido

Esta documentación es tu compañero de aprendizaje para construir **MankPC**, un proyecto real de sitio web empresarial con catálogo de productos.

## 🎯 Objetivos de Aprendizaje

Al completar este proyecto, habrás aprendido:

1. **Arquitectura Laravel 12** - Estructura moderna de aplicaciones web
2. **Livewire 4** - Desarrollo reactivo sin JavaScript complejo
3. **Flux UI** - Componentes de interfaz profesionales
4. **Autenticación con Fortify** - Sistema de login/registro seguro
5. **Base de datos relacional** - Diseño de esquemas y relaciones
6. **Testing con PHPUnit** - Pruebas automatizadas para calidad
7. **Buenas prácticas** - Código limpio, seguro y mantenible

## 📚 Estructura de la Documentación

Cada documento corresponde a una fase del desarrollo:

- **00-INTRODUCCION.md** ← Estás aquí
- **01-PLANIFICACION.md** - Análisis y diseño del sistema
- **02-BASE-DATOS.md** - Modelos, migraciones y relaciones
- **03-AUTENTICACION.md** - Sistema de login y registro
- **04-FRONTEND-PUBLICO.md** - Páginas públicas del sitio
- **05-CATALOGO-PRODUCTOS.md** - Catálogo interactivo con Livewire
- **06-PANEL-ADMIN.md** - Panel de administración
- **07-TESTING.md** - Pruebas automatizadas
- **08-DEPLOYMENT.md** - Preparación para producción

## 🛠️ Stack Tecnológico

```
PHP 8.4.1          → Lenguaje de programación backend
Laravel 12.49.0    → Framework web principal
Livewire 4.1.0     → Componentes reactivos del lado del servidor
Flux UI 2.11.1     → Biblioteca de componentes UI
Fortify 1.34.0     → Sistema de autenticación
SQLite             → Base de datos (fácil para desarrollo)
Tailwind CSS 4     → Framework CSS para diseño
PHPUnit 11         → Framework de testing
```

## 🚀 Metodología de Trabajo

### Cada paso incluirá:

1. **Contexto** - Por qué hacemos esto
2. **Teoría** - Conceptos que necesitas entender
3. **Práctica** - Comandos y código a ejecutar
4. **Verificación** - Cómo comprobar que funciona
5. **Ejercicio** - Algo para que practiques por tu cuenta

### Flujo de Desarrollo

```
Planificar → Diseñar → Codificar → Probar → Documentar → Repetir
```

## 💡 Cómo Usar Claude Code

### Claude Code es tu asistente de desarrollo que puede:

✅ **Leer y analizar** código existente
✅ **Crear archivos** (modelos, controladores, vistas, etc.)
✅ **Ejecutar comandos** (artisan, composer, npm, tests)
✅ **Buscar documentación** actualizada de Laravel y sus paquetes
✅ **Escribir tests** automatizados
✅ **Revisar y formatear** código con Pint
✅ **Explicar conceptos** y mejores prácticas

### Comandos útiles que usaremos:

```bash
# Crear archivos Laravel
php artisan make:model NombreModelo -mfs
php artisan make:livewire NombreComponente
php artisan make:test NombreTest

# Ver información
php artisan route:list
php artisan list

# Ejecutar tests
php artisan test --filter=nombre_test

# Formatear código
vendor/bin/pint --dirty

# Correr servidor de desarrollo
php artisan serve
```

## 📖 Conceptos Clave de Laravel

### MVC (Modelo-Vista-Controlador)

```
Modelo      → Representa datos (tablas de BD)
Vista       → Lo que el usuario ve (Blade templates)
Controlador → Lógica que conecta modelo y vista
```

### Livewire (Componentes Reactivos)

```
Clase PHP + Vista Blade = Componente Interactivo
Sin necesidad de escribir JavaScript
```

### Eloquent ORM

```
$product = Product::find(1);        // Buscar por ID
$products = Product::all();         // Obtener todos
$product->category->name;           // Relaciones
```
u
## 🎓 Consejos para Aprender

1. **No copies y pegues sin entender** - Lee cada línea de código
2. **Experimenta** - Cambia cosas y ve qué pasa
3. **Usa los tests** - Te dirán si algo se rompió
4. **Lee los errores** - Son tus mejores maestros
5. **Pregunta** - Si algo no tiene sentido, pide explicación
6. **Practica** - Repite conceptos en diferentes contextos

## 🔄 Estado Actual del Proyecto

```
[✓] Laravel 12 instalado
[✓] Livewire configurado
[✓] Flux UI disponible
[✓] Fortify instalado
[✓] Base de datos SQLite lista
[ ] Modelos y migraciones
[ ] Autenticación configurada
[ ] Vistas públicas
[ ] Catálogo de productos
[ ] Panel de administración
[ ] Tests completos
```

## 📝 Siguiente Paso

Ve al documento **01-PLANIFICACION.md** donde diseñaremos la estructura completa de la aplicación.

---

**Recuerda**: La programación es 20% escribir código y 80% pensar en cómo resolverlo. Tómate tu tiempo para entender cada concepto.

¿Listo para empezar? 🚀
