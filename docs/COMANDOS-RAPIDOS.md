# ⚡ Guía Rápida de Comandos

## 🎮 Referencia Rápida - Tus "Keybindings" de Laravel

Esta es tu hoja de trucos. Guárdala como favorito.

---

## 🚀 Inicio de Sesión

```bash
# 1. Navegar al proyecto
cd /home/siste/mankpc

# 2. Abrir en VS Code
code .

# 3. Verificar estado
php artisan --version
php -v

# 4. Iniciar servidor de desarrollo
php artisan serve
# Abre: http://127.0.0.1:8000

# 5. Compilar assets (en otra terminal)
npm run dev
```

---

## 🗄️ Base de Datos

### Migraciones (Modificar Estructura)

```bash
# Aplicar nuevas migraciones
php artisan migrate

# Ver estado de migraciones
php artisan migrate:status

# Revertir última migración
php artisan migrate:rollback

# Resetear BD + Ejecutar seeders
php artisan migrate:fresh --seed

# ⚠️ PELIGRO: Borra TODOS los datos
# Solo usar en desarrollo
```

**Analogía:** Como actualizar/parchar tu juego.

### Seeders (Poblar Datos)

```bash
# Ejecutar todos los seeders
php artisan db:seed

# Ejecutar seeder específico
php artisan db:seed --class=CategorySeeder
```

**Analogía:** Llenar el juego con NPCs y objetos predefinidos.

---

## 🏗️ Crear Archivos (Artisan Make)

### Modelos

```bash
# Modelo simple
php artisan make:model Product

# Modelo + Migración
php artisan make:model Product -m

# Modelo + Migración + Factory + Seeder (RECOMENDADO)
php artisan make:model Product -mfs

# Con todo (Controller, Policy, FormRequest)
php artisan make:model Product -a
```

**Flags:**
- `-m` = migration
- `-f` = factory
- `-s` = seeder
- `-c` = controller
- `-a` = all (todo)

### Componentes Livewire

```bash
# Crear componente Livewire
php artisan make:livewire ProductCatalog

# Crea:
# - app/Livewire/ProductCatalog.php
# - resources/views/livewire/product-catalog.blade.php
```

### Controladores

```bash
# Controlador básico
php artisan make:controller ProductController

# Controlador con métodos RESTful
php artisan make:controller ProductController --resource
```

### Form Requests (Validación)

```bash
php artisan make:request StoreProductRequest
```

### Tests

```bash
# Feature test (recomendado)
php artisan make:test ProductTest

# Unit test
php artisan make:test ProductTest --unit
```

---

## 🧪 Testing

```bash
# Todos los tests
php artisan test

# Test específico por nombre
php artisan test --filter=test_can_create_product

# Tests de un archivo
php artisan test tests/Feature/ProductTest.php

# Modo compacto (menos verbose)
php artisan test --compact

# Con coverage (requiere xdebug)
php artisan test --coverage
```

**Analogía:** Como modo práctica/entrenamiento antes de ranked.

---

## 🎨 Assets (CSS/JS)

```bash
# Desarrollo (watch mode)
npm run dev

# Producción (optimizado)
npm run build

# Instalar dependencias
npm install
```

---

## 🧹 Limpieza/Cache

```bash
# Limpiar caché de configuración
php artisan config:clear

# Limpiar caché de rutas
php artisan route:clear

# Limpiar caché de vistas
php artisan view:clear

# Limpiar todo
php artisan optimize:clear

# Recrear caché (producción)
php artisan optimize
```

**Analogía:** Como "verify integrity of game files".

---

## 🐛 Debugging

### Tinker (Consola Interactiva)

```bash
php artisan tinker
```

Dentro de tinker:
```php
// Contar registros
User::count();
Product::count();

// Ver todos
Product::all();

// Buscar por ID
$product = Product::find(1);

// Acceder a relaciones
$product->category->name;

// Crear registro
Product::create([
    'name' => 'Test',
    'slug' => 'test',
    'price' => 99.99,
    'stock' => 10
]);

// Salir
exit; // o Ctrl+D
```

### Ver Logs

```bash
# Últimas 50 líneas
tail -n 50 storage/logs/laravel.log

# Seguir en tiempo real
tail -f storage/logs/laravel.log
```

### Ver Rutas

```bash
# Todas las rutas
php artisan route:list

# Filtrar por método
php artisan route:list --method=GET

# Filtrar por nombre
php artisan route:list --name=product
```

---

## 🔧 Formateo de Código

```bash
# Formatear archivos modificados
vendor/bin/pint --dirty

# Formatear todo
vendor/bin/pint

# Ver qué cambiaría (sin aplicar)
vendor/bin/pint --test
```

**Analogía:** Auto-format como control de calidad automático.

---

## 📦 Dependencias

### Composer (PHP)

```bash
# Instalar todas las dependencias
composer install

# Actualizar dependencias
composer update

# Agregar paquete
composer require vendor/package

# Remover paquete
composer remove vendor/package

# Ver paquetes instalados
composer show
```

### NPM (JavaScript)

```bash
# Instalar dependencias
npm install

# Actualizar paquetes
npm update

# Agregar paquete
npm install package-name

# Remover paquete
npm uninstall package-name
```

---

## 🔐 Autenticación (Fortify)

```bash
# Publicar configuración de Fortify
php artisan vendor:publish --provider="Laravel\Fortify\FortifyServiceProvider"

# Crear usuario desde tinker
User::factory()->create([
    'name' => 'Admin',
    'email' => 'admin@example.com',
    'password' => bcrypt('password')
]);
```

---

## 📊 Base de Datos - Consultas Directas

```bash
# SQLite (nuestro proyecto)
sqlite3 database/database.sqlite

# Dentro de SQLite:
.tables              # Ver tablas
.schema products     # Ver estructura de tabla
SELECT * FROM users; # Consulta SQL
.exit                # Salir
```

---

## 🎯 Comandos para Cada Fase del Proyecto

### Fase 1: Base de Datos
```bash
php artisan make:model Category -mfs
php artisan make:model Product -mfs
php artisan make:model Service -mfs
php artisan make:model Inquiry -mfs
php artisan migrate
php artisan db:seed
```

### Fase 2: Autenticación
```bash
php artisan vendor:publish --tag=fortify-config
php artisan vendor:publish --tag=fortify-views
```

### Fase 3: Frontend
```bash
php artisan make:livewire ProductCatalog
php artisan make:livewire ContactForm
```

### Fase 4: Admin
```bash
php artisan make:livewire Admin/ProductManager
php artisan make:livewire Admin/CategoryManager
```

---

## 🆘 Comandos de Emergencia

### "Nada Funciona"
```bash
composer install
npm install
php artisan key:generate
php artisan migrate:fresh --seed
php artisan optimize:clear
npm run build
```

### "Resetear Todo"
```bash
# Limpiar caché
php artisan optimize:clear

# Resetear BD
php artisan migrate:fresh --seed

# Reinstalar dependencias
rm -rf vendor node_modules
composer install
npm install
npm run build
```

---

## 📚 Ayuda

```bash
# Ver ayuda de cualquier comando
php artisan help migrate
php artisan help make:model

# Listar todos los comandos disponibles
php artisan list
```

---

## 🎮 Atajos de Teclado en Terminal

```bash
Ctrl + C  # Detener proceso actual
Ctrl + D  # Salir/EOF
Ctrl + L  # Limpiar pantalla
Ctrl + R  # Buscar en historial de comandos
Tab       # Autocompletar
↑ / ↓     # Navegar historial de comandos
```

---

## 💡 Tips Pro

### Aliases Útiles

Agrega estos a tu `~/.bashrc` o `~/.zshrc`:

```bash
# Laravel shortcuts
alias pa='php artisan'
alias pas='php artisan serve'
alias pam='php artisan migrate'
alias pat='php artisan test'
alias tinker='php artisan tinker'

# Composer
alias ci='composer install'
alias cu='composer update'

# NPM
alias nrd='npm run dev'
alias nrb='npm run build'

# Git
alias gs='git status'
alias ga='git add'
alias gc='git commit -m'
alias gp='git push'

# Luego puedes usar:
pa serve
pam
pat --filter=ProductTest
```

Para activar:
```bash
source ~/.bashrc
```

---

## 📖 Documentación Oficial

- [Laravel Docs](https://laravel.com/docs/12.x)
- [Livewire Docs](https://livewire.laravel.com/docs)
- [Flux UI](https://fluxui.dev/)
- [Fortify](https://laravel.com/docs/12.x/fortify)

---

**Guarda este archivo en favoritos y consúltalo cada vez que necesites recordar un comando!** 🔖
