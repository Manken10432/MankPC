# 03 - Autenticación con Laravel Fortify

## 🎯 Objetivo de esta Fase

Implementar un sistema completo de autenticación (login, registro, logout) usando Laravel Fortify y Flux UI. Los administradores podrán acceder al panel de control mientras que los visitantes verán solo las páginas públicas.

## 📚 Teoría: ¿Qué es Laravel Fortify?

### Fortify = Motor de Autenticación Sin Vistas

**Laravel Fortify** es un paquete "headless" (sin interfaz) que provee:
- Rutas de autenticación (/login, /register, /logout)
- Controladores que procesan login/registro
- Lógica de validación de credenciales
- Gestión de sesiones

**TÚ solo necesitas crear las vistas** (formularios) - Fortify hace todo el trabajo pesado.

### 🎮 Analogía Gaming

Piensa en Fortify como el **sistema de cuenta de Riot Games**:
- Fortify = Backend de Riot (valida credenciales, crea sesiones)
- Tus Vistas = Cliente del juego (formulario de login que ves)
- Middleware `auth` = Verificación de nivel (necesitas nivel 30 para ranked)

## 🔐 ¿Qué Vamos a Construir?

### Páginas de Autenticación

1. **/login** - Formulario de inicio de sesión
2. **/register** - Formulario de registro (opcional, puedes desactivarlo)
3. **/logout** - Cerrar sesión (POST)

### Protección de Rutas

```php
// Rutas públicas (cualquiera puede verlas)
Route::get('/', HomeController::class);
Route::get('/products', [ProductController::class, 'index']);

// Rutas protegidas (solo usuarios autenticados)
Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index']);
});
```

### 🎮 Analogía: Sistema de Ranked

- **Sin auth** = Modo normal (todos pueden jugar)
- **Con `auth` middleware** = Ranked (necesitas estar logueado)

## 🛠️ Proceso de Implementación

### Paso 1: Verificar que Fortify está Instalado

Fortify ya viene instalado en tu proyecto. Vamos a verificar:

```bash
# Ver configuración de Fortify
php artisan vendor:publish --tag=fortify-config

# Esto crea: config/fortify.php
```

### Paso 2: Configurar Features de Fortify

En `config/fortify.php` puedes activar/desactivar funcionalidades:

```php
'features' => [
    Features::registration(),           // Permite registro de nuevos usuarios
    Features::resetPasswords(),         // Reseteo de contraseña
    // Features::emailVerification(),   // Verificación de email (opcional)
    Features::updateProfileInformation(),
    Features::updatePasswords(),
    Features::twoFactorAuthentication(), // 2FA (opcional)
],
```

Para MankPC, **solo necesitamos login**. El registro puede desactivarse si solo quieres que admins creen cuentas manualmente.

### Paso 3: Crear Vistas de Login y Registro

Laravel no incluye vistas por defecto con Fortify (es headless). Necesitamos crearlas usando Flux UI.

**Estructura de vistas:**
```
resources/views/
├── auth/
│   ├── login.blade.php       ← Formulario de login
│   └── register.blade.php    ← Formulario de registro
└── layouts/
    ├── app.blade.php         ← Layout principal
    └── guest.blade.php       ← Layout para invitados (sin auth)
```

### Paso 4: Configurar Redirecciones

Después de login/logout, Laravel redirige a rutas predefinidas:

```php
// config/fortify.php

'home' => '/admin/dashboard',  // Después de login
```

## 🎨 Diseño de las Vistas con Flux UI

### Layout para Invitados (guest.blade.php)

```blade
<!DOCTYPE html>
<html>
<head>
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxStyles
</head>
<body>
    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        {{ $slot }}
    </div>

    @fluxScripts
</body>
</html>
```

### Vista de Login (auth/login.blade.php)

```blade
<x-guest-layout>
    <div class="w-full max-w-md bg-white p-8 rounded-lg shadow">
        <h1 class="text-2xl font-bold mb-6">Iniciar Sesión</h1>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <flux:input
                label="Email"
                name="email"
                type="email"
                required
                autofocus
            />

            <flux:input
                label="Contraseña"
                name="password"
                type="password"
                required
                class="mt-4"
            />

            <flux:checkbox
                name="remember"
                label="Recordarme"
                class="mt-4"
            />

            <flux:button
                type="submit"
                variant="primary"
                class="w-full mt-6"
            >
                Iniciar Sesión
            </flux:button>
        </form>

        @if (Route::has('register'))
            <p class="mt-4 text-center text-sm">
                ¿No tienes cuenta?
                <a href="{{ route('register') }}" class="text-blue-600">
                    Regístrate
                </a>
            </p>
        @endif
    </div>
</x-guest-layout>
```

### 🎮 Analogía: Formulario de Login

Los componentes Flux (`flux:input`, `flux:button`) son como **skins personalizadas**:
- Puedes usar HTML básico (skin default)
- O usar Flux UI (skins premium gratis)
- Flux maneja estilos, validación y accesibilidad

## 🔒 Middleware de Autenticación

### ¿Qué es un Middleware?

Un **middleware** es un "filtro" que se ejecuta antes de llegar a tu controlador.

### 🎮 Analogía: Bouncer de Discoteca

```
Usuario intenta acceder → Middleware 'auth' → ¿Tiene sesión?
                              ↓                    ↓
                           SÍ → Pasa          NO → Login
```

Es como el bouncer que verifica tu ID:
- ✅ ID válido = Entras a la discoteca (ruta protegida)
- ❌ Sin ID = Te manda a la entrada (login)

### Proteger Rutas en routes/web.php

```php
// Rutas públicas
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');

// Rutas de autenticación (Fortify las maneja automáticamente)
// Ya están registradas, solo necesitas las vistas

// Rutas administrativas (requieren autenticación)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/products', [AdminProductController::class, 'index'])->name('products');
    // ... más rutas admin
});
```

## 🧪 Testing de Autenticación

### Test de Login

```php
public function test_user_can_login(): void
{
    $user = User::factory()->create([
        'email' => 'test@example.com',
        'password' => bcrypt('password'),
    ]);

    $response = $this->post('/login', [
        'email' => 'test@example.com',
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect('/admin/dashboard');
}

public function test_user_cannot_login_with_invalid_credentials(): void
{
    $user = User::factory()->create();

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
}
```

### 🎮 Analogía: Test = Modo Práctica

Los tests son como **jugar contra bots** para verificar que tu "build" funciona antes de ir a ranked.

## 🔧 Configuración de Redirecciones

### En app/Providers/FortifyServiceProvider.php

```php
use Laravel\Fortify\Fortify;

public function boot(): void
{
    // Vista de login personalizada
    Fortify::loginView(function () {
        return view('auth.login');
    });

    // Vista de registro personalizada
    Fortify::registerView(function () {
        return view('auth.register');
    });
}
```

### En app/Http/Middleware/RedirectIfAuthenticated.php

Define dónde redirigir si el usuario YA está autenticado:

```php
if (Auth::guard($guard)->check()) {
    return redirect('/admin/dashboard');
}
```

## 📝 Checklist de Implementación

- [ ] Publicar configuración de Fortify
- [ ] Configurar features en `config/fortify.php`
- [ ] Crear layout `guest.blade.php`
- [ ] Crear vista `auth/login.blade.php`
- [ ] Crear vista `auth/register.blade.php` (opcional)
- [ ] Configurar vistas en `FortifyServiceProvider`
- [ ] Definir rutas protegidas con middleware `auth`
- [ ] Crear tests de autenticación
- [ ] Verificar flujo completo de login/logout

## 🎓 Conceptos Aprendidos

### 1. **Headless Authentication**
   - Backend separado del frontend
   - Flexibilidad para personalizar vistas

### 2. **Middleware**
   - Filtros de requests
   - Protección de rutas

### 3. **Sesiones**
   - Laravel guarda sesión en cookies
   - Persiste entre requests

### 4. **CSRF Protection**
   - Token `@csrf` en formularios
   - Previene ataques cross-site

### 5. **Validation**
   - Fortify valida automáticamente
   - Puedes personalizar reglas

## 💡 Ejercicio para Ti

**Desafío:** Agrega un campo "Recordarme" funcional

1. Investiga cómo funciona `remember` en Laravel
2. Agrega el checkbox en el formulario
3. Verifica que funcione cerrando y abriendo el navegador

**Pista:** Laravel lo maneja automáticamente si el campo se llama `remember`.

## 🐛 Problemas Comunes

### 1. "Route [login] not defined"
**Solución:** Fortify registra rutas automáticamente. Verifica que Fortify esté en `config/app.php`.

### 2. "View [auth.login] not found"
**Solución:** Asegúrate de haber creado el archivo y configurado `FortifyServiceProvider`.

### 3. Redirección infinita
**Solución:** Verifica que `home` en `config/fortify.php` sea una ruta que NO requiera auth.

## 📝 Siguiente Paso

Dirígete a **04-FRONTEND-PUBLICO.md** donde crearemos las páginas públicas del sitio (home, servicios, productos, contacto).

---

**¡La autenticación es el guardián de tu aplicación!** 🔒 Tómate tu tiempo para entenderla bien.
