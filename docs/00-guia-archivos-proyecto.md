# Guía Completa: ¿Qué es cada archivo del proyecto?

## 🎯 Objetivo de esta Guía

Esta guía explica **línea por línea** qué hace cada archivo de configuración en la raíz del proyecto Laravel. No daremos nada por sentado y usaremos analogías gaming para hacerlo más claro.

---

## 📚 Índice por Categorías

1. [Gestión de Dependencias PHP](#1-gestión-de-dependencias-php)
2. [Gestión de Dependencias JavaScript](#2-gestión-de-dependencias-javascript)
3. [Configuración del Entorno](#3-configuración-del-entorno)
4. [Testing y Calidad de Código](#4-testing-y-calidad-de-código)
5. [Control de Versiones Git](#5-control-de-versiones-git)
6. [Herramientas de Desarrollo](#6-herramientas-de-desarrollo)
7. [Laravel y Artisan](#7-laravel-y-artisan)
8. [Documentación del Proyecto](#8-documentación-del-proyecto)

---

## 1. Gestión de Dependencias PHP

### 🎮 Analogía: Mod Manager de Minecraft

En Minecraft, cuando instalas mods, necesitas un launcher que gestione qué mods descargar, sus versiones compatibles, y sus dependencias. **Composer** es exactamente eso para PHP.

---

### 📄 `composer.json`

**¿Qué es?**    
El archivo de **configuración** de Composer. Define qué "mods" (paquetes) necesita tu proyecto.

**¿Para qué sirve?**
- Lista las dependencias que tu proyecto necesita (Laravel, Livewire, etc.)
- Define versiones compatibles (para evitar conflictos)
- Configura scripts automatizados (comandos personalizados)
- Define el autoloading (cómo PHP encuentra tus clases)

**Analogía Gaming:**
Es como el archivo `mods.txt` que dice: "necesito mod X versión 1.2 o superior, compatible con Forge 1.20".

**Secciones importantes:**

```json
{
    "name": "laravel/laravel",  // Nombre del proyecto
    "type": "project",           // Tipo (project, library, plugin)
    "description": "...",        // Descripción

    "require": {
        // Dependencias OBLIGATORIAS para producción
        "php": "^8.4",           // Requiere PHP 8.4 o superior
        "laravel/framework": "^12.0",  // Laravel 12.x
        "livewire/livewire": "^4.0"    // Livewire 4.x
    },

    "require-dev": {
        // Dependencias SOLO para desarrollo (no se suben a producción)
        "phpunit/phpunit": "^11.0",    // Testing
        "laravel/pint": "^1.0"         // Code formatter
    },

    "autoload": {
        // Cómo PHP encuentra tus clases automáticamente
        "psr-4": {
            "App\\": "app/",  // Namespace App\ apunta a carpeta app/
            "Database\\Seeders\\": "database/seeders/"
        }
    },

    "scripts": {
        // Comandos personalizados que puedes ejecutar
        "post-install-cmd": [...],  // Se ejecuta después de `composer install`
        "test": "phpunit"            // Puedes hacer `composer test`
    }
}
```

**¿Cuándo lo editas?**
- Cuando quieres instalar un nuevo paquete (añadir línea en `require`)
- Cuando quieres crear un comando personalizado (en `scripts`)
- Raramente editarás el resto manualmente

**Comando típico:**
```bash
composer require livewire/livewire  # Añade Livewire al proyecto
```

---

### 🔒 `composer.lock`

**¿Qué es?**
El archivo de **versiones exactas** que Composer instaló en tu máquina.

**¿Para qué sirve?**
- Garantiza que TODO el equipo use las MISMAS versiones exactas de cada paquete
- Evita el famoso "en mi máquina funciona" (porque todos tienen las mismas versiones)
- Se genera automáticamente cuando ejecutas `composer install` o `composer update`

**Analogía Gaming:**
Es como una captura de pantalla de tu carpeta `mods/` con el hash SHA256 de cada archivo. Si otro jugador usa ese mismo lock file, tendrá exactamente los mismos mods con las mismas versiones.

**¿Por qué existe?**

Imagina:
- `composer.json` dice: "necesito Laravel ^12.0" (cualquier versión 12.x)
- Hoy instalas Laravel 12.0.1
- Mañana sale Laravel 12.0.2
- Tu compañero instala y le toca la 12.0.2
- ❌ **PROBLEMA:** tienen versiones diferentes, bugs diferentes

**Solución:**
- `composer.lock` dice: "Laravel exactamente 12.0.1, Livewire exactamente 4.0.3..."
- Tu compañero hace `composer install` (no `update`)
- Lee el `composer.lock` y descarga las mismas versiones exactas
- ✅ **TODOS tienen el mismo código**

**¿Cuándo se modifica?**
- Automáticamente cuando ejecutas `composer install` (primera vez)
- Automáticamente cuando ejecutas `composer update` (actualizar paquetes)
- **NUNCA lo edites manualmente**

**¿Se sube a Git?**
✅ **SÍ**, siempre. Es crítico para trabajo en equipo.

---

## 2. Gestión de Dependencias JavaScript

### 🎮 Analogía: Riot Client descargando actualizaciones

Al igual que el cliente de League of Legends descarga parches y assets, **npm** descarga librerías JavaScript para tu frontend.

---

### 📄 `package.json`

**¿Qué es?**
El equivalente de `composer.json` pero para JavaScript/Node.js.

**¿Para qué sirve?**
- Define dependencias JavaScript (Alpine.js, Axios, etc.)
- Define scripts de compilación (Vite)
- Configura herramientas de build

**Secciones importantes:**

```json
{
    "name": "mankpc",
    "type": "module",
    "private": true,  // No se puede publicar en npm (es tu proyecto privado)

    "scripts": {
        // Comandos que puedes ejecutar con `npm run <nombre>`
        "dev": "vite",              // Servidor desarrollo con hot-reload
        "build": "vite build"       // Compilar para producción
    },

    "devDependencies": {
        // Dependencias de desarrollo (no se usan en producción)
        "axios": "^1.7.4",          // Cliente HTTP
        "laravel-vite-plugin": "^1.1.1",  // Integración Vite + Laravel
        "vite": "^6.0.0"            // Bundler moderno (reemplazo de Webpack)
    }
}
```

**¿Cuándo lo editas?**
- Cuando instalas una librería JavaScript: `npm install alpine.js`
- Cuando creas un script personalizado

**Comando típico:**
```bash
npm install          # Instala dependencias del package.json
npm run dev          # Ejecuta script "dev" (Vite en modo desarrollo)
npm run build        # Ejecuta script "build" (compilar CSS/JS)
```

---

### 🔒 `package-lock.json`

**¿Qué es?**
El equivalente de `composer.lock` pero para npm.

**¿Para qué sirve?**
- Versiones exactas de dependencias JavaScript
- Garantiza mismo build en todo el equipo
- Se genera automáticamente con `npm install`

**¿Se sube a Git?**
✅ **SÍ**, siempre.

---

## 3. Configuración del Entorno

### 🎮 Analogía: Opciones de Minecraft (settings)

Así como Minecraft tiene `options.txt` con configuración personal (volumen, teclas, render distance), Laravel tiene `.env` con configuración del servidor, base de datos, etc.

---

### 🔐 `.env`

**¿Qué es?**
Archivo de **variables de entorno** con configuración específica de TU máquina.

**¿Para qué sirve?**
- Configurar conexión a base de datos
- API keys y secretos
- Configuración que cambia según entorno (desarrollo, producción)

**Contenido típico:**

```bash
# ===== APLICACIÓN =====
APP_NAME=MankPC              # Nombre de tu app
APP_ENV=local                # Entorno: local, production, staging
APP_KEY=base64:xxx...        # Clave de encriptación (CRÍTICO)
APP_DEBUG=true               # Mostrar errores detallados (solo en dev)
APP_URL=http://localhost     # URL base de tu app

# ===== BASE DE DATOS =====
DB_CONNECTION=mysql          # Tipo: mysql, pgsql, sqlite
DB_HOST=127.0.0.1            # Servidor de BD
DB_PORT=3306                 # Puerto de BD
DB_DATABASE=mankpc           # Nombre de la base de datos
DB_USERNAME=root             # Usuario de BD
DB_PASSWORD=                 # Contraseña de BD

# ===== CACHÉ Y SESIONES =====
CACHE_STORE=database         # Dónde guardar caché (file, database, redis)
SESSION_DRIVER=database      # Dónde guardar sesiones (file, cookie, database)

# ===== EMAIL =====
MAIL_MAILER=smtp             # Servicio de email (smtp, mailgun, ses)
MAIL_HOST=smtp.gmail.com     # Servidor SMTP
MAIL_PORT=587                # Puerto SMTP
MAIL_USERNAME=tu@email.com   # Usuario
MAIL_PASSWORD=secret         # Contraseña (NUNCA subir a Git)

# ===== SERVICIOS EXTERNOS =====
STRIPE_KEY=pk_test_xxx       # API key de Stripe (ejemplo)
```

**🔴 CRÍTICO - Seguridad:**
- **NUNCA** subas `.env` a Git (contiene contraseñas y secretos)
- Cada desarrollador tiene su propio `.env` con sus credenciales

**Analogía Gaming:**
Es como tener tu carpeta de saves local de Minecraft. Cada jugador tiene la suya, no se comparte.

**¿Se sube a Git?**
❌ **NO**, está en `.gitignore`.

---

### 📄 `.env.example`

**¿Qué es?**
Plantilla de ejemplo de cómo debe verse un `.env`.

**¿Para qué sirve?**
- Mostrar qué variables se necesitan (sin valores reales)
- Nuevos desarrolladores copian `.env.example` a `.env` y llenan sus valores

**Contenido típico:**
    
```bash
APP_NAME=Laravel
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=nombre_bd
MAIL_PASSWORD=         # Vacío, cada dev pone el suyo
```

**¿Se sube a Git?**
✅ **SÍ**, es un template sin secretos.

---

## 4. Testing y Calidad de Código

### 🎮 Analogía: Test Server de League of Legends

Riot tiene un servidor de pruebas (PBE) donde testean nuevos campeones antes de sacarlos a producción. Laravel tiene **PHPUnit** para testear tu código antes de desplegarlo.

---

### 🧪 `phpunit.xml`

**¿Qué es?**
Archivo de configuración de **PHPUnit** (framework de testing para PHP).

**¿Para qué sirve?**
- Define cómo se ejecutan los tests
- Configura base de datos de pruebas (separada de la real)
- Define variables de entorno para testing

**Contenido explicado:**

```xml
<?xml version="1.0" encoding="UTF-8"?>
<phpunit
    bootstrap="vendor/autoload.php"  <!-- Archivo que carga antes de tests -->
    colors="true"                     <!-- Colorear output en terminal -->
>
    <!-- ===== TESTSUITES ===== -->
    <testsuites>
        <testsuite name="Unit">
            <!-- Tests unitarios (funciones individuales) -->
            <directory>tests/Unit</directory>
        </testsuite>
        <testsuite name="Feature">
            <!-- Tests de características completas (endpoints, flujos) -->
            <directory>tests/Feature</directory>
        </testsuite>
    </testsuites>

    <!-- ===== CÓDIGO A ANALIZAR (coverage) ===== -->
    <source>
        <include>
            <directory>app</directory>  <!-- Solo analizar carpeta app/ -->
        </include>
    </source>

    <!-- ===== VARIABLES DE ENTORNO PARA TESTS ===== -->
    <php>
        <env name="APP_ENV" value="testing"/>  <!-- Entorno = testing -->

        <!-- Base de datos EN MEMORIA (no toca tu BD real) -->
        <env name="DB_CONNECTION" value="sqlite"/>
        <env name="DB_DATABASE" value=":memory:"/>

        <!-- Caché en memoria (no persistente) -->
        <env name="CACHE_STORE" value="array"/>

        <!-- Sesiones en memoria -->
        <env name="SESSION_DRIVER" value="array"/>

        <!-- Email falso (no envía emails reales) -->
        <env name="MAIL_MAILER" value="array"/>

        <!-- Sin colas (ejecución sincrónica) -->
        <env name="QUEUE_CONNECTION" value="sync"/>

        <!-- Bcrypt rápido (4 rounds en vez de 10) -->
        <env name="BCRYPT_ROUNDS" value="4"/>
    </php>
</phpunit>
```

**¿Por qué usar BD en memoria?**
- Tests son rápidos (SQLite en RAM es instantáneo)
- No contamina tu base de datos real
- Cada test empieza con BD limpia

**Analogía Gaming:**
Es como jugar en el PBE de League: tienes una cuenta separada, puedes romper todo, y no afecta a tu cuenta real.

**¿Se sube a Git?**
✅ **SÍ**, todos los devs deben usar la misma configuración de tests.

---

### 📄 `.phpunit.result.cache`

**¿Qué es?**
Caché de resultados de tests anteriores.

**¿Para qué sirve?**
- PHPUnit recuerda qué tests pasaron/fallaron
- Puede ejecutar solo los que fallaron (`--filter`)
- Optimiza velocidad de re-ejecución

**¿Se sube a Git?**
❌ **NO**, es temporal y personal.

---

### 🎨 `pint.json`

**¿Qué es?**
Configuración de **Laravel Pint** (formateador de código PHP).

**¿Para qué sirve?**
- Define estilo de código (PSR-12, Laravel, custom)
- Formatea automáticamente tu código
- Mantiene consistencia en el equipo

**Contenido típico:**

```json
{
    "preset": "laravel"  // Usar estilo oficial de Laravel
}
```

**Comando:**
```bash
vendor/bin/pint           # Formatear todo el código
vendor/bin/pint --dirty   # Formatear solo archivos modificados
```

**Analogía Gaming:**
Es como tener un mod de Minecraft que auto-organiza tu inventario según un patrón específico.

**¿Se sube a Git?**
✅ **SÍ**, para que todos usen el mismo estilo.

---

## 5. Control de Versiones Git

### 🎮 Analogía: Sistema de Guardado de Minecraft

Git es como un sistema de guardado avanzado: puedes crear "checkpoints" (commits), volver a versiones anteriores, y sincronizar con otros jugadores (GitHub).

---

### 📄 `.gitignore`

**¿Qué es?**
Lista de archivos/carpetas que Git debe **ignorar** (no versionar).

**¿Para qué sirve?**
- No subir archivos temporales
- No subir secretos (`.env`)
- No subir dependencias (se instalan con `composer install`)

**Contenido típico:**

```
# ===== DEPENDENCIAS (se reinstalan) =====
/vendor/              # Paquetes PHP (Composer)
/node_modules/        # Paquetes JS (npm)

# ===== ARCHIVOS DE ENTORNO =====
.env                  # CRÍTICO: contiene secretos
.env.backup

# ===== ARCHIVOS TEMPORALES =====
/storage/*.key        # Claves temporales
*.log                 # Logs
.phpunit.result.cache # Caché de tests

# ===== BUILD =====
/public/build/        # Archivos compilados (Vite)
/public/hot           # Archivo temporal de Vite hot-reload

# ===== IDE =====
.idea/                # Configuración de PhpStorm
.vscode/              # Configuración de VS Code
*.swp                 # Archivos temporales de Vim
```

**¿Por qué no subir `/vendor/`?**
- Ocupa cientos de MB
- Se puede regenerar con `composer install`
- Diferentes sistemas operativos pueden tener binarios diferentes

**Analogía Gaming:**
Es como decirle a tu sistema de backup de Minecraft: "no guardes la carpeta de mods (se descargan después), solo guarda mi mundo y configs".

**¿Se sube a Git?**
✅ **SÍ**, define qué NO subir.

---

### 📄 `.gitattributes`

**¿Qué es?**
Configuración de cómo Git debe manejar ciertos archivos.

**¿Para qué sirve?**
- Normalizar saltos de línea (LF vs CRLF entre Windows/Linux)
- Marcar archivos binarios
- Configurar merge strategies

**Contenido típico:**

```
* text=auto eol=lf   # Todos los archivos: auto-detectar y usar LF

*.blade.php diff=html  # Archivos Blade: usar diff de HTML
*.css diff=css         # CSS: usar diff específico
*.js diff=js           # JavaScript: usar diff específico

*.png binary           # Imágenes: tratar como binario (no diff)
*.jpg binary
```

**¿Por qué es importante?**
- Windows usa CRLF (`\r\n`) para saltos de línea
- Linux/Mac usan LF (`\n`)
- Sin `.gitattributes`, tendrías conflictos constantes

**Analogía Gaming:**
Es como configurar que los saves de Minecraft se guarden en formato UTF-8 sin importar si estás en Windows o Linux.

**¿Se sube a Git?**
✅ **SÍ**.

---

### 📄 `.editorconfig`

**¿Qué es?**
Configuración de editor de código (VS Code, PhpStorm, etc.).

**¿Para qué sirve?**
- Estandarizar indentación (espacios vs tabs)
- Estandarizar charset (UTF-8)
- Estandarizar saltos de línea

**Contenido típico:**

```ini
root = true   # Este es el archivo raíz (no buscar más arriba)

[*]   # Para TODOS los archivos
charset = utf-8              # Usar UTF-8
end_of_line = lf             # Saltos de línea estilo Unix (LF)
insert_final_newline = true  # Añadir línea vacía al final del archivo
indent_style = space         # Indentar con espacios (no tabs)
indent_size = 4              # 4 espacios por nivel
trim_trailing_whitespace = true  # Quitar espacios al final de líneas

[*.md]   # Excepciones para Markdown
trim_trailing_whitespace = false  # Markdown usa espacios al final

[*.yml]  # YAML requiere 2 espacios
indent_size = 2
```

**¿Por qué es útil?**
- Tu equipo usa diferentes editores (VS Code, PhpStorm, Sublime)
- Con `.editorconfig`, todos tienen el mismo formato automáticamente

**Analogía Gaming:**
Es como configurar que todos los jugadores de tu servidor de Minecraft tengan el mismo FOV y sensibilidad del ratón.

**¿Se sube a Git?**
✅ **SÍ**, para estandarizar el equipo.

---

## 6. Herramientas de Desarrollo

### 📄 `vite.config.js`

**¿Qué es?**
Configuración de **Vite** (bundler moderno para JavaScript/CSS).

**¿Para qué sirve?**
- Compilar assets (CSS, JS) para producción
- Hot Module Replacement (HMR) en desarrollo (cambios en vivo)
- Integración con Laravel

**Contenido típico:**

```javascript
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            // Archivos de entrada que Vite debe procesar
            input: [
                'resources/css/app.css',
                'resources/js/app.js'
            ],
            // Actualización en caliente (hot-reload)
            refresh: true,
        }),
    ],
});
```

**¿Qué hace Vite?**
1. Lee `resources/css/app.css` y `resources/js/app.js`
2. Compila, minifica, optimiza
3. Genera archivos finales en `/public/build/`
4. Laravel los carga con `@vite(['resources/css/app.css'])`

**Analogía Gaming:**
Es como un mod de Minecraft que toma tus texturas en alta resolución y las optimiza para que corran bien en el juego.

**¿Se sube a Git?**
✅ **SÍ**.

---

### 📄 `boost.json`

**¿Qué es?**
Configuración de **Laravel Boost** (herramienta de MCP que estás usando).

**¿Para qué sirve?**
- Habilitar/deshabilitar funcionalidades de Boost
- Configurar skills (Livewire, Fortify, Flux UI)
- Configurar agentes de IA

**Contenido explicado:**

```json
{
    "agents": [
        "claude_code",  // Habilitar agente Claude Code
        "copilot"       // Habilitar GitHub Copilot (si aplica)
    ],

    "guidelines": true,  // Usar guidelines de Laravel Boost

    "mcp": true,  // Habilitar MCP (Model Context Protocol)

    "packages": [
        "laravel/fortify"  // Paquetes específicos para docs contextuales
    ],

    "sail": false,  // No usar Laravel Sail (Docker)

    "skills": [
        "fluxui-development",      // Skill para Flux UI
        "livewire-development",    // Skill para Livewire
        "developing-with-fortify"  // Skill para Fortify
    ]
}
```

**¿Se sube a Git?**
✅ **SÍ**, para que el equipo tenga las mismas tools.

---

### 📄 `.mcp.json`

**¿Qué es?**
Configuración de **MCP (Model Context Protocol)** para integraciones.

**¿Para qué sirve?**
- Configurar servidores MCP (Laravel Boost, IDE, etc.)
- Habilitar herramientas contextuales

**¿Se sube a Git?**
🤔 Depende del equipo (puede tener configuración local).

---

## 7. Laravel y Artisan

### 🎮 Analogía: Consola de Comandos de Minecraft

`/give`, `/tp`, `/gamemode`... Laravel tiene su propia consola de comandos llamada **Artisan**.

---

### 📄 `artisan`

**¿Qué es?**
Archivo ejecutable PHP que lanza la **consola Artisan** de Laravel.

**¿Para qué sirve?**
- Ejecutar comandos de Laravel
- Generar código (modelos, controladores, migraciones)
- Gestionar base de datos (migrate, seed)
- Limpiar cachés

**Comandos más usados:**

```bash
# ===== DESARROLLO =====
php artisan serve                    # Levantar servidor local
php artisan migrate                  # Ejecutar migraciones (crear tablas)
php artisan db:seed                  # Poblar BD con datos de prueba
php artisan migrate:fresh --seed    # Reset BD + seeders

# ===== GENERAR CÓDIGO =====
php artisan make:model Product      # Crear modelo Product
php artisan make:controller ProductController  # Crear controlador
php artisan make:migration create_products_table  # Crear migración
php artisan make:request StoreProductRequest     # Crear Form Request

# ===== CACHE =====
php artisan cache:clear              # Limpiar caché
php artisan config:clear             # Limpiar caché de config
php artisan route:clear              # Limpiar caché de rutas

# ===== TESTS =====
php artisan test                     # Ejecutar tests
php artisan test --filter=testName  # Ejecutar test específico

# ===== INFO =====
php artisan route:list               # Ver todas las rutas
php artisan tinker                   # REPL interactivo de PHP
```

**Analogía Gaming:**
Es como la consola de comandos de Minecraft (`/`), pero para tu proyecto Laravel.

**¿Se sube a Git?**
✅ **SÍ**, todos lo necesitan.

---

## 8. Documentación del Proyecto

### 📄 `README.md`

**¿Qué es?**
Archivo de **documentación principal** del proyecto (Markdown).

**¿Para qué sirve?**
- Explicar qué hace el proyecto
- Instrucciones de instalación
- Créditos y licencia

**Contenido típico:**

```markdown
# MankPC

E-commerce de componentes de PC.

## Instalación

1. Clonar repositorio
2. `composer install`
3. `npm install`
4. `cp .env.example .env`
5. `php artisan key:generate`
6. `php artisan migrate --seed`

## Uso

- `php artisan serve` → abrir http://localhost:8000
- `npm run dev` → compilar assets

## Tecnologías

- Laravel 12
- Livewire 4
- Flux UI
```

**¿Se sube a Git?**
✅ **SÍ**, es la carta de presentación del proyecto.

---

### 📄 `CLAUDE.md`

**¿Qué es?**
Instrucciones específicas para **Claude Code** (la IA que estás usando).

**¿Para qué sirve?**
- Definir metodología de trabajo
- Establecer rol pedagógico
- Configurar analogías gaming
- Reglas de comunicación

**¿Se sube a Git?**
✅ **SÍ**, si trabajas con Claude en equipo.

---

### 📄 `Reglas.md`

**¿Qué es?**
Documento de reglas adicionales del proyecto.

**¿Para qué sirve?**
- Convenciones de código
- Reglas de negocio
- Políticas del equipo

**¿Se sube a Git?**
✅ **SÍ**.

---

## 📊 Resumen Visual

### Archivos que SÍ se suben a Git ✅

```
composer.json          → Dependencias PHP
composer.lock          → Versiones exactas PHP
package.json           → Dependencias JS
package-lock.json      → Versiones exactas JS
phpunit.xml            → Config de tests
pint.json              → Config de formatter
.gitignore             → Qué NO versionar
.gitattributes         → Cómo versionar
.editorconfig          → Estilo de código
vite.config.js         → Config de Vite
boost.json             → Config de Boost
artisan                → CLI de Laravel
README.md              → Documentación
CLAUDE.md              → Instrucciones IA
Reglas.md              → Reglas del proyecto
.env.example           → Template de .env
```

### Archivos que NO se suben a Git ❌

```
.env                   → Secretos locales
.phpunit.result.cache  → Caché temporal
/vendor/               → Dependencias PHP (se instalan)
/node_modules/         → Dependencias JS (se instalan)
/public/build/         → Assets compilados (se generan)
```

---

## 🎯 Flujo de Trabajo Típico

### Nuevo Desarrollador se Une al Proyecto

```bash
# 1. Clonar repositorio
git clone https://github.com/tu-usuario/mankpc.git
cd mankpc

# 2. Instalar dependencias PHP
composer install

# 3. Instalar dependencias JS
npm install

# 4. Configurar entorno
cp .env.example .env
# Editar .env con tus credenciales de BD

# 5. Generar app key
php artisan key:generate

# 6. Crear base de datos (en tu gestor de BD)

# 7. Ejecutar migraciones y seeders
php artisan migrate:fresh --seed

# 8. Compilar assets
npm run dev

# 9. Levantar servidor
php artisan serve

# 10. Abrir navegador
# http://localhost:8000
```

---

## ❓ Preguntas Frecuentes

### P1: ¿Por qué hay tanto archivo de configuración?

**R:** Cada herramienta necesita saber cómo trabajar:
- Composer → `composer.json`
- PHPUnit → `phpunit.xml`
- Vite → `vite.config.js`
- Git → `.gitignore`, `.gitattributes`
- Editor → `.editorconfig`

Es como en Minecraft: tienes `options.txt`, `servers.dat`, `mods.json`, etc.

### P2: ¿Puedo borrar alguno?

**R:** NO borres ninguno, todos tienen un propósito. Si lo haces, algo dejará de funcionar.

### P3: ¿Cuál es el más importante?

**R:** Depende:
- **Desarrollando:** `.env` (sin esto, nada funciona)
- **Instalando:** `composer.json` (define qué instalar)
- **Compartiendo:** `.gitignore` (evita subir secretos)

### P4: ¿Qué pasa si pierdo el `.env`?

**R:** Copia `.env.example`, renombra a `.env`, y llena tus valores.

### P5: ¿Qué es "vendor" y por qué pesa tanto?

**R:** Es la carpeta donde Composer descarga todos los paquetes PHP (Laravel, Livewire, etc.). Pesa ~100-300MB. Se regenera con `composer install`.

---

## 🎓 Ejercicio Práctico

Para consolidar el aprendizaje, intenta:

1. ✅ **Abrir cada archivo** en VS Code y leerlo completo
2. ✅ **Modificar `.env`** cambia `APP_NAME=MankPC` a `APP_NAME=MiTienda`
3. ✅ **Ver el cambio** ejecuta `php artisan about` y verás el nuevo nombre
4. ✅ **Ejecutar** `php artisan route:list` para ver todas las rutas
5. ✅ **Ejecutar** `vendor/bin/pint --test` para ver si tu código está bien formateado
6. ✅ **Ejecutar** `php artisan test` para ver si los tests pasan

---

## 🚀 Siguiente Paso

Cuando te sientas cómodo con estos archivos, podemos explorar:

1. 📁 **Estructura de carpetas** (`app/`, `resources/`, `routes/`, etc.)
2. 🗃️ **Base de datos** (modelos, migraciones, relaciones)
3. 🎨 **Frontend** (Blade, Livewire, Flux UI)
4. 🧪 **Testing** (cómo escribir tests)

**Pregúntame lo que necesites, no hay prisa** 🎯

---

**Actualizado:** 2026-02-05
**Nivel:** Principiante/Intermedio
**Tiempo de lectura:** ~30 minutos
