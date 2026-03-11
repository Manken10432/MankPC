# 🎯 Cómo Usar Este Sistema de Aprendizaje

## 📖 Para Ti, Estudiante

Este sistema está diseñado para que aprendas desarrollo web profesional paso a paso, incluso sin experiencia previa en desarrollo corporativo.

## 🎮 Piensa en Esto Como un Juego

### El Proyecto = Tu Partida Principal
- Cada sesión es como continuar tu partida guardada
- La documentación es tu guía de estrategia
- Los comandos son tus habilidades/spells
- Los tests son tu "verificación de build"

### Tu Progreso = Level Up
```
Level 1: Planificación y Base de Datos ✅
Level 2: Autenticación (Login/Registro)
Level 3: Frontend Público
Level 4: Catálogo Interactivo
Level 5: Panel de Administración
Level 6: Testing y Optimización
Level 7: Despliegue (Producción)
```

## 🚀 Cómo Empezar en una Nueva Sesión

### 1. Abrir el Proyecto en VS Code

```bash
# En WSL2/Ubuntu
cd /home/siste/mankpc
code .
```

### 2. Verificar Estado del Sistema

```bash
# Ver en qué rama Git estás (si usas Git)
git status

# Ver qué migraciones están aplicadas
php artisan migrate:status

# Verificar que el servidor funciona
php artisan serve
```

Deberías ver: `Starting development server: http://127.0.0.1:8000`

### 3. Revisar Documentación

Abre `docs/README.md` para ver:
- ✅ Qué fases completaste
- 📍 Dónde te quedaste
- ➡️ Cuál es el siguiente paso

### 4. Continuar Aprendiendo

Lee el documento correspondiente a tu nivel actual y ejecuta los comandos que te indique.

## 📂 Estructura del Proyecto

```
mankpc/
├── docs/                          ← 📚 TU GUÍA DE APRENDIZAJE
│   ├── README.md                  ← Índice principal
│   ├── 00-INTRODUCCION.md         ← Empieza aquí
│   ├── 01-PLANIFICACION.md        ← Diseño del sistema
│   ├── 02-BASE-DATOS.md           ← Modelos y migraciones
│   ├── ...                        ← Más fases
│   └── COMO-USAR-ESTE-SISTEMA.md  ← Estás aquí
│
├── app/
│   ├── Models/                    ← Tus "campeones" (entidades)
│   ├── Http/Controllers/          ← Lógica de negocio
│   └── Livewire/                  ← Componentes reactivos
│
├── database/
│   ├── migrations/                ← "Parches" de la BD
│   ├── factories/                 ← Generadores de datos falsos
│   └── seeders/                   ← Datos iniciales
│
├── resources/
│   └── views/                     ← Lo que ve el usuario (HTML)
│
├── routes/
│   └── web.php                    ← URLs del sitio
│
├── tests/                         ← Pruebas automáticas
│
├── CLAUDE.md                      ← Reglas para el asistente IA
├── README.md                      ← Info del proyecto
└── Reglas.md                      ← Metodología de enseñanza
```

## 🔧 Comandos Más Comunes

### Gestión del Servidor

```bash
# Iniciar servidor de desarrollo
php artisan serve

# Iniciar compilación de assets (CSS/JS) en tiempo real
npm run dev

# O usar composer para ambos
composer run dev
```

**Analogía Gaming:** Como abrir tu launcher antes de jugar.

### Base de Datos

```bash
# Aplicar migraciones (crear/actualizar tablas)
php artisan migrate

# Rehacer BD desde cero + poblar con datos
php artisan migrate:fresh --seed

# Ver estado de migraciones
php artisan migrate:status
```

**Analogía Gaming:**
- `migrate` = Instalar nuevo parche
- `migrate:fresh --seed` = Reinstalar juego + DLC

### Crear Archivos

```bash
# Crear modelo con migración, factory y seeder
php artisan make:model NombreModelo -mfs

# Crear componente Livewire
php artisan make:livewire NombreComponente

# Crear test
php artisan make:test NombreTest
```

**Analogía Gaming:** Crafting de nuevos items/herramientas.

### Testing

```bash
# Correr todos los tests
php artisan test

# Correr test específico
php artisan test --filter=nombre_test

# Formato compacto
php artisan test --compact
```

**Analogía Gaming:** Como probar tu build en modo práctica antes de ranked.

### Formateo de Código

```bash
# Formatear archivos modificados
vendor/bin/pint --dirty

# Formatear todo
vendor/bin/pint
```

**Analogía Gaming:** Auto-formato como tener un aimbot legal que organiza tu código.

### Depuración Interactiva

```bash
# Abrir consola interactiva (Tinker)
php artisan tinker
```

Dentro de tinker puedes ejecutar código PHP:
```php
User::count();              // Contar usuarios
Product::all();             // Ver todos los productos
$product = Product::find(1); // Buscar producto por ID
```

**Analogía Gaming:** Como abrir la consola de comandos en un juego (~ en Source games).

## 🎓 Metodología de Aprendizaje

### Ciclo de Trabajo en Cada Fase

```
1. Leer Teoría → Entender conceptos
2. Ver Práctica → Ejemplo de código
3. Ejecutar Comandos → Tú haces los cambios
4. Verificar → Comprobar que funciona
5. Ejercicio → Practicar por tu cuenta
```

### ¿Cómo Pedir Ayuda al Asistente IA?

**✅ Buenos ejemplos:**
```
"No entiendo qué hace foreignId()"
"El comando migrate me da error, aquí está el mensaje: [pegar error]"
"¿Puedes explicar las relaciones con una analogía de LoL?"
"Quiero experimentar agregando un campo nuevo, ¿cómo?"
```

**❌ Evita:**
```
"No funciona" (sin detalles)
"Hazlo tú" (sin intentarlo primero)
```

## 🐛 Qué Hacer Si Algo Sale Mal

### 1. No Entres en Pánico
Los errores son **normales** y **esperados**. Son parte del aprendizaje.

### 2. Lee el Mensaje de Error
Aunque parezca críptico, siempre hay información útil:
```
SQLSTATE[42S02]: Base table or view not found: 1146 Table 'mankpc.products' doesn't exist
                                                              ↑
                                        Problema: tabla no existe
                                        Solución: correr migraciones
```

### 3. Copia el Error Completo
Pégalo en el chat con el asistente IA para obtener ayuda específica.

### 4. Verifica lo Básico
```bash
# ¿Está el servidor corriendo?
php artisan serve

# ¿Están las migraciones aplicadas?
php artisan migrate:status

# ¿Están los paquetes instalados?
composer install
npm install
```

### 5. Resetear (Último Recurso)
```bash
# Resetear base de datos
php artisan migrate:fresh --seed

# Limpiar caché
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

**Analogía Gaming:** Como hacer "verify game files" en Steam.

## 🛠️ Extensiones Recomendadas para VS Code

### Esenciales

1. **Laravel Extension Pack** (`onecentlin.laravel-extension-pack`)
   - Todo lo necesario para Laravel

2. **PHP Intelephense** (`bmewburn.vscode-intelephense-client`)
   - Autocompletado inteligente de PHP

3. **Laravel Blade Snippets** (`onecentlin.laravel-blade`)
   - Snippets para plantillas Blade

4. **Livewire Language Support** (`cierra.livewire-vscode`)
   - Syntax highlighting para Livewire

### Utilidades

5. **GitLens** (`eamodio.gitlens`)
   - Superpoderes para Git

6. **Error Lens** (`usernamehw.errorlens`)
   - Muestra errores inline (muy útil)

7. **Better Comments** (`aaron-bond.better-comments`)
   - Comentarios coloridos y organizados

8. **Todo Tree** (`gruntfuggly.todo-tree`)
   - Busca TODOs en tu código

### Cómo Instalar

1. Abre VS Code
2. Presiona `Ctrl+Shift+X` (abrir extensiones)
3. Busca el nombre de la extensión
4. Click en "Install"

**O desde terminal:**
```bash
code --install-extension onecentlin.laravel-extension-pack
```

## 💡 Tips Pro para WSL2 + VS Code

### 1. Abre VS Code desde WSL
```bash
# Dentro de WSL2, en la carpeta del proyecto
code .
```
Esto asegura que VS Code trabaje nativamente con WSL.

### 2. Configurar Terminal Integrada
En VS Code settings (`Ctrl+,`), busca "terminal default profile" y selecciona "WSL".

### 3. Performance
Si el proyecto va lento, considera:
- Excluir `vendor/` y `node_modules/` del file watcher
- Agregar `.gitignore` al explorador de archivos

```json
// settings.json en VS Code
{
  "files.watcherExclude": {
    "**/vendor/**": true,
    "**/node_modules/**": true
  }
}
```

## 📊 Checklist de Sesión

Antes de terminar cada sesión de trabajo:

- [ ] Código formateado con `vendor/bin/pint --dirty`
- [ ] Tests corriendo y pasando
- [ ] Servidor funcionando sin errores
- [ ] Documentación actualizada con lo que aprendiste
- [ ] Notas personales sobre lo que no quedó claro
- [ ] Commit de cambios (si usas Git)

## 🎯 Próximo Paso

Si es tu primera vez, ve a **docs/00-INTRODUCCION.md** y empieza tu aventura.

Si ya comenzaste, revisa **docs/README.md** para continuar donde te quedaste.

---

**Recuerda:** La programación es como aprender a jugar un nuevo juego. Al principio es confuso, pero con práctica se vuelve natural. ¡Disfruta el proceso! 🚀

**¿Tienes dudas?** Pregunta en cualquier momento. No hay preguntas tontas, solo oportunidades de aprender.
