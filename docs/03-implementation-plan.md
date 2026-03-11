# 📅 Plan de Implementación - Segunda Fase

## 🎮 Metodología de Trabajo

Este plan sigue la metodología del archivo `CLAUDE.md`:
- **IA define** el paso a seguir
- **IA proporciona** comandos específicos
- **Usuario ejecuta** y retroalimenta
- **IA verifica** logs/errores y propone soluciones
- **Avanzamos** al siguiente paso solo cuando el anterior funciona

---

## 🗺️ Fases de Implementación

```
FASE 1: RBAC (Roles y Permisos)
   ↓
FASE 2: CMS Básico
   ↓
FASE 3: E-commerce (Clientes + Carrito)
   ↓
FASE 4: TPV Simulator API
   ↓
FASE 5: Checkout + Órdenes + Pagos
   ↓
FASE 6: Backoffice TPV + Recibos
   ↓
FASE 7: Notificaciones + Testing Final
```

**🎮 Analogía:** Como las "temporadas" de LoL: cada una introduce mecánicas nuevas que se construyen sobre las anteriores.

---

## 📦 FASE 1: RBAC y Gestión de Administradores

**Objetivo:** Implementar sistema de roles y permisos para proteger el panel admin.

### Tareas

#### 1.1 Migraciones de BD
- [ ] Modificar tabla `users` (agregar campos: role, phone, address, city, postal_code, is_active)
- [ ] Crear tabla `roles`
- [ ] Crear tabla pivot `role_user`
- [ ] Ejecutar migrations

#### 1.2 Seeders
- [ ] Crear seeder de roles (SuperAdmin, Admin, Soporte, Contabilidad)
- [ ] Crear seeder de admin demo con cada rol
- [ ] Ejecutar seeders

#### 1.3 Modelos y Relaciones
- [ ] Actualizar `User` model (relación `roles()`)
- [ ] Crear `Role` model (relación `users()`)
- [ ] Agregar helper methods: `hasRole()`, `hasAnyRole()`, `can()`

#### 1.4 Middleware
- [ ] Crear `CheckRole` middleware
- [ ] Crear `CheckPermission` middleware (opcional)
- [ ] Registrar en `bootstrap/app.php`

#### 1.5 Policies
- [ ] Crear `ProductPolicy` (autorización por rol)
- [ ] Crear `ServicePolicy`
- [ ] Crear `InquiryPolicy`
- [ ] Crear `UserPolicy` (para gestión de admins)
- [ ] Registrar policies en `AuthServiceProvider` (si existe) o `AppServiceProvider`

#### 1.6 CRUD de Administradores
- [ ] Controller: `Admin\AdminUserController`
- [ ] Routes: `admin.users.*` (index, create, store, edit, update, destroy)
- [ ] Form Requests: `StoreAdminUserRequest`, `UpdateAdminUserRequest`
- [ ] Views: Listado, crear, editar (Flux UI + Livewire)
- [ ] Asignación de roles en formulario

#### 1.7 Aplicar Authorization en Controladores Existentes
- [ ] `ProductController` → autorizar con policy
- [ ] `ServiceController` → autorizar con policy
- [ ] `InquiryController` → autorizar con policy
- [ ] Actualizar vistas para ocultar botones según permisos

### Checkpoint de Verificación (FASE 1)

✅ **Criterios de Éxito:**
1. Ejecutar `php artisan migrate` sin errores
2. Ejecutar `php artisan db:seed --class=RoleSeeder` sin errores
3. Login como SuperAdmin → ver CRUD de admins
4. Login como Admin → NO ver CRUD de admins
5. Login como Soporte → NO poder crear productos
6. Feature test: `RoleAuthorizationTest` pasa (autorizaciones funcionan)

**Comandos de Verificación:**
```bash
php artisan migrate --pretend
php artisan db:seed --class=RoleSeeder
php artisan test --filter=RoleAuthorizationTest
php artisan route:list --name=admin
```

**🎮 Analogía:** Como desbloquear "ranked mode" en LoL: necesitas niveles específicos (roles) para acceder a ciertas funciones.

---

## 📦 FASE 2: CMS Ampliado

**Objetivo:** Permitir gestionar contenido dinámico del sitio (páginas, banners, configuraciones).

### Tareas

#### 2.1 Migraciones de BD
- [ ] Crear tabla `pages`
- [ ] Crear tabla `banners`
- [ ] Crear tabla `site_settings`
- [ ] Ejecutar migrations

#### 2.2 Modelos
- [ ] Crear `Page` model (soft deletes, relaciones created_by/updated_by)
- [ ] Crear `Banner` model (soft deletes)
- [ ] Crear `SiteSetting` model
- [ ] Factories para testing

#### 2.3 CRUD Pages
- [ ] Controller: `Admin\PageController`
- [ ] Routes: `admin.pages.*`
- [ ] Form Requests: `StorePageRequest`, `UpdatePageRequest`
- [ ] Views: index, create, edit (editor de texto enriquecido opcional)
- [ ] Policy: `PagePolicy` (solo Admin y SuperAdmin)

#### 2.4 CRUD Banners
- [ ] Controller: `Admin\BannerController`
- [ ] Routes: `admin.banners.*`
- [ ] Form Requests: `StoreBannerRequest`, `UpdateBannerRequest`
- [ ] Views: index, create, edit (con upload de imagen)
- [ ] Policy: `BannerPolicy`
- [ ] Ordenamiento drag-and-drop opcional (o campo manual)

#### 2.5 CRUD Site Settings
- [ ] Controller: `Admin\SiteSettingController`
- [ ] Routes: `admin.settings.*`
- [ ] Form Requests: `StoreSiteSettingRequest`, `UpdateSiteSettingRequest`
- [ ] Views: index (listado agrupado), edit
- [ ] Policy: `SiteSettingPolicy` (solo SuperAdmin)

#### 2.6 Frontend: Mostrar Contenido CMS
- [ ] Ruta pública: `/pages/{slug}` → `PageController@show`
- [ ] Componente Livewire: `PublicBanners` (muestra banners activos en home)
- [ ] Helper global: `setting('key')` para acceder a site_settings

#### 2.7 Seeders
- [ ] Seeder de páginas demo (Términos, Privacidad, Acerca de)
- [ ] Seeder de banners demo
- [ ] Seeder de site_settings demo

### Checkpoint de Verificación (FASE 2)

✅ **Criterios de Éxito:**
1. Login como Admin → crear página "Términos y Condiciones" → guardar → ver en `/pages/terminos`
2. Subir banner → marcar activo → ver en home
3. Cambiar site setting `site_name` → reflejarse en frontend
4. Login como Soporte → NO poder editar site_settings
5. Feature test: `CmsContentTest` pasa

**Comandos de Verificación:**
```bash
php artisan migrate
php artisan db:seed --class=CmsSeeder
php artisan route:list --name=admin.pages
curl http://localhost/pages/terminos
php artisan test --filter=CmsContentTest
```

**🎮 Analogía:** Como el "editor de mapas" en Minecraft: puedes crear y modificar el terreno (contenido) sin cambiar el código.

---

## 📦 FASE 3: E-commerce (Clientes + Carrito)

**Objetivo:** Permitir que clientes se registren, naveguen productos y agreguen al carrito.

### Tareas

#### 3.1 Migraciones de BD
- [ ] Crear tabla `cart_items`
- [ ] Ejecutar migrations

#### 3.2 Configuración Fortify para Clientes
- [ ] Modificar `config/fortify.php`: habilitar registro público
- [ ] Customizar `FortifyServiceProvider`: asignar role='customer' al registrarse
- [ ] Separar rutas: `/admin/*` (middleware auth + role check) vs `/account/*` (solo auth)

#### 3.3 Modelos
- [ ] Crear `CartItem` model
- [ ] Relación en `User`: `cartItems()`
- [ ] Relación en `Product`: `cartItems()`

#### 3.4 Autenticación de Clientes (Frontend)
- [ ] Vista: `auth/register.blade.php` (Flux UI)
- [ ] Vista: `auth/login.blade.php` (ya existe, verificar)
- [ ] Redirigir clientes después de login a `/account/dashboard` (NO `/admin`)

#### 3.5 Carrito de Compras (Livewire)
- [ ] Componente: `Cart\AddToCart` (botón + modal)
- [ ] Componente: `Cart\CartSidebar` (sidebar con items)
- [ ] Componente: `Cart\CartIndex` (página completa `/cart`)
- [ ] Lógica:
  - Guest: guardar en session
  - Autenticado: guardar en DB
  - Al login: migrar session → DB

#### 3.6 Service Layer (Carrito)
- [ ] Crear `app/Services/CartService.php`
  - `addItem(product, quantity)`
  - `updateQuantity(cartItem, quantity)`
  - `removeItem(cartItem)`
  - `getCart()` (session o DB según auth)
  - `getTotal()`
  - `migrateSessionCart(user)` (llamar en login)

#### 3.7 Rutas y Vistas
- [ ] Ruta: `GET /cart` → `CartController@index`
- [ ] Ruta: `POST /cart/add` → Livewire maneja
- [ ] Vista: `cart/index.blade.php` (tabla de items + totales + botón checkout)

#### 3.8 Cuenta del Cliente
- [ ] Controller: `Account\DashboardController`
- [ ] Rutas: `/account/dashboard`, `/account/orders`, `/account/profile`
- [ ] Vistas: dashboard (órdenes recientes), profile (editar datos)

### Checkpoint de Verificación (FASE 3)

✅ **Criterios de Éxito:**
1. Registrar nuevo cliente → asignado role='customer'
2. Agregar producto al carrito sin login → guardar en session
3. Hacer login → carrito migrado a BD
4. Ver `/cart` → mostrar items con totales correctos
5. Actualizar cantidad → total recalculado
6. Eliminar item → removido del carrito
7. Feature test: `CartFunctionalityTest` pasa

**Comandos de Verificación:**
```bash
php artisan migrate
php artisan test --filter=CartFunctionalityTest
curl -X POST http://localhost/cart/add -d "product_id=1&quantity=2"
```

**🎮 Analogía:** Como el "inventario" en Minecraft: guardas items (productos), puedes apilarlos (cantidad), moverlos, eliminarlos.

---

## 📦 FASE 4: TPV Simulator API

**Objetivo:** Crear API interna que simule respuestas de una pasarela de pago real.

### Tareas

#### 4.1 Migraciones de BD
- [ ] Crear tabla `idempotency_keys`
- [ ] Ejecutar migrations

#### 4.2 Modelos
- [ ] Crear `IdempotencyKey` model

#### 4.3 Service Layer (TPV)
- [ ] Crear `app/Services/TpvSimulator.php`
  - `authorize(data, scenario)` → devuelve respuesta simulada
  - `capture(paymentIntentId, amount, scenario)`
  - `void(paymentIntentId, reason)`
  - `refund(chargeId, amount, reason)`
  - `checkIdempotency(key, endpoint)` → buscar respuesta cacheada
  - `storeIdempotency(key, endpoint, response)` → guardar

#### 4.4 Escenarios Deterministas
- [ ] Implementar lógica de escenarios:
  - `approved` → status: authorized, auth_code: 123456
  - `host_decline` → status: declined, decline_code: 05
  - `insufficient_funds` → status: declined, decline_code: 51
  - `expired_card` → status: declined, decline_code: 54
  - `card_blocked` → status: declined, decline_code: 57
  - `timeout` → status: error, retryable: true
  - Etc. (ver docs/segunda-fase.md)

#### 4.5 Rutas API
- [ ] Crear `routes/api.php` (si no existe)
- [ ] Grupo: `/api/v1/tpv` con middleware `api`
- [ ] Rutas:
  - `POST /authorize` → `TpvController@authorize`
  - `POST /capture` → `TpvController@capture`
  - `POST /void` → `TpvController@void`
  - `POST /refund` → `TpvController@refund`

#### 4.6 Controller API
- [ ] Crear `app/Http/Controllers/Api/V1/TpvController.php`
  - Validar request (FormRequests)
  - Llamar `TpvSimulator` service
  - Devolver JSON response

#### 4.7 Form Requests API
- [ ] `AuthorizePaymentRequest` (validar: amount, currency, order_ref, card_token, scenario, idempotency_key)
- [ ] `CapturePaymentRequest`
- [ ] `VoidPaymentRequest`
- [ ] `RefundPaymentRequest`

#### 4.8 Testing del Simulador
- [ ] Feature test: `TpvSimulatorTest`
  - Authorize con scenario='approved' → OK
  - Authorize con scenario='host_decline' → declined
  - Capture exitoso → captured
  - Void exitoso → voided
  - Refund exitoso → refunded
  - Idempotency: misma key → misma respuesta

### Checkpoint de Verificación (FASE 4)

✅ **Criterios de Éxito:**
1. `POST /api/v1/tpv/authorize` con scenario='approved' → 200 OK + payment_intent_id
2. `POST /api/v1/tpv/authorize` con scenario='host_decline' → 200 OK + status: declined
3. Mismo Idempotency-Key 2 veces → misma respuesta (sin duplicar)
4. Feature test: `TpvSimulatorTest` pasa (100% coverage de escenarios)

**Comandos de Verificación:**
```bash
php artisan route:list --name=api
php artisan test --filter=TpvSimulatorTest
curl -X POST http://localhost/api/v1/tpv/authorize \
  -H "Content-Type: application/json" \
  -d '{"amount":1000,"currency":"EUR","order_ref":"ORD-001","scenario":"approved","idempotency_key":"key_123"}'
```

**🎮 Analogía:** Como el "modo entrenamiento" de LoL: simula partidas con bots predecibles para practicar combos.

---

## 📦 FASE 5: Checkout + Órdenes + Pagos

**Objetivo:** Permitir que clientes finalicen compra y paguen con la TPV simulada.

### Tareas

#### 5.1 Migraciones de BD
- [ ] Crear tabla `orders`
- [ ] Crear tabla `order_items`
- [ ] Crear tabla `payments`
- [ ] Ejecutar migrations

#### 5.2 Modelos
- [ ] Crear `Order` model (relaciones: user, items, payments, receipt)
- [ ] Crear `OrderItem` model (relación: order)
- [ ] Crear `Payment` model (relación: order)

#### 5.3 Service Layer (Orders)
- [ ] Crear `app/Services/OrderService.php`
  - `createFromCart(user, cartItems)` → Order (status: pending_payment)
  - `calculateTotals(cartItems)` → {subtotal, tax, shipping, total}
  - `generateOrderNumber()` → "ORD-2024-00001"
  - `updateStatus(order, status)` → actualizar timestamps según status

#### 5.4 Service Layer (Payments)
- [ ] Crear `app/Services/PaymentService.php`
  - `authorizePayment(order, cardData)` → Payment (status: authorized)
  - `capturePayment(payment)` → Payment (status: captured)
  - `voidPayment(payment, reason)` → Payment (status: voided)
  - `refundPayment(payment, amount, reason)` → Payment (status: refunded)
  - Internamente llama a `TpvSimulator`

#### 5.5 Checkout Flow (Livewire)
- [ ] Componente: `Checkout\CheckoutForm`
  - Paso 1: Revisar items
  - Paso 2: Datos de envío (address, city, postal_code)
  - Paso 3: Pago (simular datos de tarjeta: card_token, card_brand, card_last4, scenario)
  - Botón "Pagar" → llamar `processCheckout()`
- [ ] Método `processCheckout()`:
  1. Crear Order (OrderService)
  2. Autorizar pago (PaymentService → TPV)
  3. Si aprobado: capturar pago
  4. Si capturado: Order status=paid
  5. Vaciar carrito
  6. Redirigir a `/account/orders/{order}` (confirmación)

#### 5.6 Rutas
- [ ] `GET /checkout` → `CheckoutController@index` (middleware: auth)
- [ ] Vista: `checkout/index.blade.php` (Livewire CheckoutForm)

#### 5.7 Manejo de Errores
- [ ] Si TPV devuelve `declined` → mostrar mensaje, NO crear orden
- [ ] Si TPV devuelve `timeout` → mostrar "reintentar", NO marcar como failed
- [ ] Si authorize OK pero capture falla → Order queda pending_payment (void después)

#### 5.8 Events & Listeners
- [ ] Event: `OrderCreated`
- [ ] Event: `OrderPaid`
- [ ] Event: `PaymentDeclined`
- [ ] Event: `OrderCancelled`
- [ ] Listener: `SendOrderConfirmationNotification` (escucha OrderPaid)

### Checkpoint de Verificación (FASE 5)

✅ **Criterios de Éxito:**
1. Checkout con scenario='approved' → Order creada + Payment captured + Order status=paid
2. Checkout con scenario='host_decline' → NO se crea Order, mensaje de error
3. Checkout con scenario='timeout' → mostrar "reintentar"
4. Carrito vaciado después de pago exitoso
5. Feature test: `CheckoutProcessTest` pasa (happy path + failure paths)

**Comandos de Verificación:**
```bash
php artisan migrate
php artisan test --filter=CheckoutProcessTest
php artisan queue:work # para procesar eventos
```

**🎮 Analogía:** Como comprar RP en LoL: seleccionas cantidad → método de pago → procesa → si OK te dan los RP, si falla ves mensaje de error.

---

## 📦 FASE 6: Backoffice TPV + Recibos

**Objetivo:** Panel admin para gestionar órdenes, pagos, y generar recibos.

### Tareas

#### 6.1 Migraciones de BD
- [ ] Crear tabla `receipts`
- [ ] Ejecutar migrations

#### 6.2 Modelos
- [ ] Crear `Receipt` model (relación: order)

#### 6.3 Service Layer (Receipts)
- [ ] Crear `app/Services/ReceiptService.php`
  - `generate(order)` → Receipt (renderiza Blade template a HTML)
  - `generateFolio()` → "REC-2024-00001"
  - Template: `receipts/template.blade.php` (con logo, datos orden, items, totales)

#### 6.4 CRUD Órdenes (Admin)
- [ ] Controller: `Admin\OrderController`
- [ ] Routes: `admin.orders.*` (index, show)
- [ ] Views:
  - index: tabla con filtros (status, date range, customer)
  - show: detalle orden (items, totales, pagos, timeline de estados)
- [ ] Policy: `OrderPolicy` (Admin y Soporte pueden ver)

#### 6.5 CRUD Pagos (Admin)
- [ ] Controller: `Admin\PaymentController`
- [ ] Routes: `admin.payments.*` (index, show)
- [ ] Views:
  - index: tabla de pagos con filtros (status, order, date)
  - show: detalle pago (request/response TPV sanitizado, timeline)
- [ ] Policy: `PaymentPolicy` (Admin y Contabilidad pueden ver)

#### 6.6 Acciones sobre Pagos (Admin)
- [ ] En `PaymentController`:
  - Acción: `capture()` (si status=authorized)
  - Acción: `void()` (si status=authorized)
  - Acción: `refund()` (si status=captured)
- [ ] Selector de scenario en vista (para forzar pruebas)
- [ ] Validar permisos: solo Soporte y SuperAdmin pueden void/refund

#### 6.7 Generación Automática de Recibos
- [ ] Listener: `GenerateReceiptListener` (escucha `OrderPaid`)
- [ ] Al activarse: llamar `ReceiptService::generate(order)`
- [ ] Guardar en tabla `receipts`

#### 6.8 Visualización de Recibos
- [ ] Ruta: `GET /account/orders/{order}/receipt` (cliente)
- [ ] Ruta: `GET /admin/orders/{order}/receipt` (admin)
- [ ] Vista: renderizar HTML del recibo
- [ ] Opcional: botón "Descargar PDF" (usar DomPDF)

### Checkpoint de Verificación (FASE 6)

✅ **Criterios de Éxito:**
1. Orden pagada → recibo generado automáticamente
2. Admin ve listado de órdenes con filtros funcionando
3. Admin ve detalle de orden con timeline de estados
4. Soporte puede void payment (si authorized)
5. Soporte puede refund payment (si captured)
6. Cliente ve su recibo en `/account/orders/{order}/receipt`
7. Feature test: `BackofficeOrdersTest` pasa

**Comandos de Verificación:**
```bash
php artisan migrate
php artisan test --filter=BackofficeOrdersTest
php artisan route:list --name=admin.orders
```

**🎮 Analogía:** Como el "panel de control" de un servidor de Minecraft: ves jugadores (clientes), logs (pagos), puedes ejecutar comandos (void, refund).

---

## 📦 FASE 7: Notificaciones + Testing Final

**Objetivo:** Sistema de notificaciones in-app + emails opcionales + suite completa de tests.

### Tareas

#### 7.1 Notificaciones In-App
- [ ] Usar tabla `notifications` de Laravel (ya existe si migraste)
- [ ] Crear Notification: `OrderPaidNotification` (User + Admin)
- [ ] Crear Notification: `PaymentDeclinedNotification` (User)
- [ ] Crear Notification: `OrderCancelledNotification` (User)
- [ ] Crear Notification: `RefundIssuedNotification` (User)

#### 7.2 Listeners para Notificaciones
- [ ] Listener: `SendOrderPaidNotification` (escucha `OrderPaid`)
- [ ] Listener: `SendPaymentDeclinedNotification` (escucha `PaymentDeclined`)
- [ ] Listener: `SendOrderCancelledNotification` (escucha `OrderCancelled`)
- [ ] Listener: `SendRefundIssuedNotification` (escucha refund event)

#### 7.3 UI de Notificaciones
- [ ] Componente Livewire: `Notifications\NotificationBell`
  - Icono con badge (count de no leídas)
  - Dropdown con últimas 5 notificaciones
  - Botón "Marcar como leída"
- [ ] Ruta: `GET /notifications` → `NotificationController@index`
- [ ] Vista: listado completo de notificaciones

#### 7.4 Emails Opcionales
- [ ] Mailable: `OrderPaidMail`
- [ ] Mailable: `PaymentDeclinedMail`
- [ ] Template Blade: `emails/order-paid.blade.php`
- [ ] Configurar SMTP en `.env` (opcional, usar Mailtrap para testing)

#### 7.5 Suite Completa de Tests
- [ ] Feature tests:
  - `RoleAuthorizationTest` (RBAC)
  - `CmsContentTest` (Pages, Banners, Settings)
  - `CartFunctionalityTest` (agregar, actualizar, eliminar)
  - `TpvSimulatorTest` (todos los escenarios)
  - `CheckoutProcessTest` (happy path + failures)
  - `BackofficeOrdersTest` (admin CRUD)
  - `IdempotencyTest` (no duplicar cargos)
  - `NotificationTest` (eventos disparan notificaciones)

#### 7.6 Documentación Final
- [ ] Actualizar `README.md` con instrucciones de instalación
- [ ] Crear `docs/04-api-tpv-reference.md` (endpoints, ejemplos)
- [ ] Crear `docs/05-user-guide.md` (guía de uso para cliente y admin)
- [ ] Crear `docs/06-testing-guide.md` (cómo ejecutar tests, escenarios)

### Checkpoint de Verificación (FASE 7)

✅ **Criterios de Éxito:**
1. Orden pagada → notificación in-app recibida por cliente
2. Pago rechazado → notificación in-app recibida
3. Click en campana → dropdown con notificaciones
4. Ejecutar `php artisan test` → todos los tests pasan (100%)
5. README actualizado con instrucciones completas

**Comandos de Verificación:**
```bash
php artisan test --coverage
php artisan route:list
php artisan event:list
```

**🎮 Analogía:** Como recibir "misiones completadas" en un RPG: cada acción importante genera una notificación en tu quest log.

---

## 📊 Resumen de Fases

| Fase | Descripción | Checkpoints | Duración Estimada |
|------|-------------|-------------|-------------------|
| 1 | RBAC y Admins | Roles funcionan, authorization OK | ~2-3 sesiones |
| 2 | CMS Básico | Pages, Banners, Settings CRUD | ~2-3 sesiones |
| 3 | Clientes + Carrito | Registro, carrito funcional | ~3-4 sesiones |
| 4 | TPV Simulator | API con escenarios OK | ~2-3 sesiones |
| 5 | Checkout + Órdenes | Compra completa funcional | ~3-4 sesiones |
| 6 | Backoffice + Recibos | Admin gestiona órdenes/pagos | ~2-3 sesiones |
| 7 | Notificaciones + Tests | Sistema completo testado | ~2-3 sesiones |

**Total Estimado:** ~16-23 sesiones de trabajo (dependiendo del ritmo)

---

## 🎯 Metodología de Avance

### Por cada fase:

1. **IA propone** comandos específicos (artisan make, migrations, etc.)
2. **Usuario ejecuta** y copia el output
3. **IA revisa** errores/warnings
4. **IA genera** código (controllers, models, views)
5. **Usuario prueba** manualmente
6. **IA crea** tests feature
7. **Usuario ejecuta** tests → deben pasar
8. **Checkpoint completado** → avanzar a siguiente fase

### Reglas de Oro

- ✅ **NO avanzar** hasta que el checkpoint actual pase
- ✅ **NO modificar** código de fases anteriores sin justificación
- ✅ **NO saltar** pasos (migraciones → modelos → controllers → views → tests)
- ✅ **SIEMPRE** ejecutar `php artisan test` antes de dar por completada una fase

---

## 🚀 Próximo Paso

**¿Listo para empezar con la FASE 1 (RBAC)?**

Cuando estés listo, te voy a dar los primeros comandos para:
1. Crear las migraciones de roles
2. Crear el seeder de roles
3. Ejecutar y verificar

**🎮 ¡Es hora de empezar la raid!** 💪
