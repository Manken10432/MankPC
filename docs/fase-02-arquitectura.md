# Fase 02 - Arquitectura y Diseño Detallado

## 📋 Índice
- [1. Supuestos Explícitos](#1-supuestos-explícitos)
- [2. Diseño de Base de Datos](#2-diseño-de-base-de-datos)
- [3. Plan por Etapas](#3-plan-por-etapas)
- [4. Lista de Endpoints](#4-lista-de-endpoints)
- [5. Analogías Gaming](#5-analogías-gaming)

---

## 1. Supuestos Explícitos

### 1.1 Separación de Usuarios (Administradores vs Clientes)

**Decisión:** Usaremos **roles en la misma tabla `users`** en lugar de guards separados.

**Justificación:**
- Simplifica la arquitectura inicial (mejor para aprendizaje)
- Laravel permite múltiples roles por usuario usando relaciones
- Facilita la gestión de permisos con Policies
- Un usuario podría ser admin Y cliente (ej: el dueño de MankPC que también compra)

**Implementación:**
- Campo `role` en `users`: `customer` (default), `support`, `admin`, `super_admin`, `accounting`
- Middleware `CheckRole` para proteger rutas admin
- Policies para autorización granular

### 1.2 Persistencia del Carrito

**Decisión:** Carrito persistente en **base de datos** para usuarios autenticados, **session** para invitados.

**Justificación:**
- Permite recuperar carrito después de logout/login
- Session para invitados evita obligar registro prematuro
- Al registrarse/loguearse, migramos carrito de session a BD

**Implementación:**
- Tabla `cart_items` con `user_id` nullable
- Para invitados: `session_id` generado automáticamente
- Service `CartService` maneja la lógica de migración

### 1.3 TPV Simulator - Determinismo

**Decisión:** Soportar **ambos métodos** (scenario explícito + prefijos de token).

**Justificación:**
- Scenario explícito: mejor para tests automatizados (control total)
- Prefijos: mejor para pruebas manuales (rápido, sin editar código)

**Prefijos de Token:**
```
token_approved_*    → scenario: approved
token_decline_*     → scenario: host_decline
token_blocked_*     → scenario: card_blocked
token_insufficient_* → scenario: insufficient_funds
token_fraud_*       → scenario: suspected_fraud
token_timeout_*     → scenario: timeout
```

### 1.4 Recibos/Documentos

**Decisión:** Generar **HTML persistido** en tabla `receipts`, con opción a exportar PDF.

**Justificación:**
- HTML es más simple de generar y depurar
- Permite búsquedas full-text en contenido
- PDF se genera on-demand al descargar
- Menor complejidad inicial (sin librerías pesadas)

**Implementación:**
- Tabla `receipts` con campo `html_content`
- Folio secuencial único
- Timestamps de emisión

### 1.5 Impuestos

**Decisión:** Soporte básico para **IVA configurable** en settings.

**Justificación:**
- Realista para e-commerce español/europeo
- Educativo (cálculos comerciales)
- Configurable desde admin

**Implementación:**
- `SiteSetting` con key `tax_rate` (ej: 0.21 para 21%)
- Campo `tax_amount` en orders y order_items

### 1.6 Estados de Order

**Estados mínimos:**
```
pending_payment → Estado inicial al crear order
processing → (Opcional) Entre payment y fulfillment
paid → Pago capturado exitosamente
cancelled → Cancelada antes de pago
failed → Pago rechazado
refunded → Reembolso total
partially_refunded → Reembolso parcial
```

### 1.7 Soft Deletes

**Decisión:** Aplicar soft deletes a:
- `products`, `services`, `categories` (mantener histórico de órdenes)
- `pages`, `banners` (recuperación de contenido)
- `orders` NO (auditoria requiere permanencia)

---

## 2. Diseño de Base de Datos

### 2.1 Diagrama de Relaciones

```
┌─────────────┐         ┌──────────────┐
│   users     │────┬───→│    roles     │
│             │    │    │  (opcional)  │
└─────────────┘    │    └──────────────┘
      ↓            │
┌─────────────┐    │    ┌──────────────┐
│ cart_items  │    └───→│   orders     │
└─────────────┘         └──────────────┘
                              ↓
                        ┌──────────────┐
                        │ order_items  │
                        └──────────────┘
                              ↓
                        ┌──────────────┐
                        │   payments   │
                        └──────────────┘
                              ↓
                        ┌──────────────┐
                        │   receipts   │
                        └──────────────┘
```

### 2.2 Tablas Nuevas

#### 2.2.1 RBAC: `roles` (Opcional - ver nota)

**Nota:** Inicialmente usaremos un **enum simple** en `users.role`. Esta tabla es para expansión futura.

```sql
CREATE TABLE roles (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) UNIQUE NOT NULL,
    display_name VARCHAR(100),
    description TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

**Seeders:**
```
super_admin, admin, support, accounting, customer
```

#### 2.2.2 Modificación: `users` (agregar campos RBAC)

```sql
ALTER TABLE users ADD COLUMN:
- role VARCHAR(50) DEFAULT 'customer' NOT NULL
  INDEX idx_users_role
- is_active BOOLEAN DEFAULT true
- last_login_at TIMESTAMP NULL
```

**Valores role:** `customer`, `admin`, `super_admin`, `support`, `accounting`

#### 2.2.3 CMS: `pages`

```sql
CREATE TABLE pages (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(200) UNIQUE NOT NULL,
    content LONGTEXT,
    status ENUM('draft', 'published') DEFAULT 'draft',
    published_at TIMESTAMP NULL,
    seo_title VARCHAR(200),
    seo_description TEXT,
    created_by BIGINT UNSIGNED,
    updated_by BIGINT UNSIGNED,
    deleted_at TIMESTAMP NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,

    INDEX idx_pages_slug (slug),
    INDEX idx_pages_status (status),
    FOREIGN KEY (created_by) REFERENCES users(id),
    FOREIGN KEY (updated_by) REFERENCES users(id)
);
```

#### 2.2.4 CMS: `banners`

```sql
CREATE TABLE banners (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    subtitle VARCHAR(255),
    cta_text VARCHAR(100),
    cta_url VARCHAR(255),
    image VARCHAR(255),
    is_active BOOLEAN DEFAULT true,
    sort_order INT DEFAULT 0,
    created_by BIGINT UNSIGNED,
    updated_by BIGINT UNSIGNED,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,

    INDEX idx_banners_active (is_active),
    INDEX idx_banners_sort (sort_order),
    FOREIGN KEY (created_by) REFERENCES users(id),
    FOREIGN KEY (updated_by) REFERENCES users(id)
);
```

#### 2.2.5 CMS: `site_settings`

```sql
CREATE TABLE site_settings (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    key VARCHAR(100) UNIQUE NOT NULL,
    value LONGTEXT,
    group VARCHAR(50) DEFAULT 'general',
    is_public BOOLEAN DEFAULT false,
    description TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,

    INDEX idx_settings_key (key),
    INDEX idx_settings_group (group)
);
```

**Seeders iniciales:**
```
tax_rate: 0.21 (IVA 21%)
site_name: MankPC
site_email: info@mankpc.com
currency: EUR
```

#### 2.2.6 E-commerce: `cart_items`

```sql
CREATE TABLE cart_items (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NULL,
    session_id VARCHAR(100) NULL,
    product_id BIGINT UNSIGNED NOT NULL,
    quantity INT UNSIGNED DEFAULT 1,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,

    INDEX idx_cart_user (user_id),
    INDEX idx_cart_session (session_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart_item (user_id, product_id),
    UNIQUE KEY unique_session_item (session_id, product_id)
);
```

**Restricción:** Un producto solo puede estar una vez por carrito (user o session), se actualiza quantity.

#### 2.2.7 E-commerce: `orders`

```sql
CREATE TABLE orders (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    user_id BIGINT UNSIGNED NOT NULL,
    status ENUM('pending_payment', 'processing', 'paid', 'cancelled', 'failed', 'refunded', 'partially_refunded') DEFAULT 'pending_payment',
    subtotal DECIMAL(10,2) NOT NULL,
    tax_rate DECIMAL(5,4) DEFAULT 0,
    tax_amount DECIMAL(10,2) DEFAULT 0,
    total DECIMAL(10,2) NOT NULL,
    currency VARCHAR(3) DEFAULT 'EUR',
    notes TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,

    INDEX idx_orders_user (user_id),
    INDEX idx_orders_status (status),
    INDEX idx_orders_number (order_number),
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

**order_number:** Formato `ORD-YYYYMMDD-XXXXX` (ej: ORD-20260205-00001)

#### 2.2.8 E-commerce: `order_items`

```sql
CREATE TABLE order_items (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    order_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED NOT NULL,
    product_name VARCHAR(200) NOT NULL,
    product_sku VARCHAR(100),
    quantity INT UNSIGNED NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    tax_amount DECIMAL(10,2) DEFAULT 0,
    total DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,

    INDEX idx_order_items_order (order_id),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);
```

**Snapshot:** Guardamos `product_name`, `product_sku`, `unit_price` al momento de la compra.

#### 2.2.9 Payments: `payments`

```sql
CREATE TABLE payments (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    order_id BIGINT UNSIGNED NOT NULL,
    payment_intent_id VARCHAR(100) UNIQUE,
    charge_id VARCHAR(100) NULL,
    amount DECIMAL(10,2) NOT NULL,
    currency VARCHAR(3) DEFAULT 'EUR',
    status ENUM('pending', 'authorized', 'captured', 'failed', 'voided', 'refunded', 'partially_refunded') DEFAULT 'pending',
    card_brand VARCHAR(50),
    card_last4 VARCHAR(4),
    auth_code VARCHAR(50),
    decline_code VARCHAR(10) NULL,
    decline_reason VARCHAR(255) NULL,
    is_retryable BOOLEAN DEFAULT false,
    tpv_request JSON,
    tpv_response JSON,
    idempotency_key VARCHAR(100) UNIQUE NOT NULL,
    authorized_at TIMESTAMP NULL,
    captured_at TIMESTAMP NULL,
    voided_at TIMESTAMP NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,

    INDEX idx_payments_order (order_id),
    INDEX idx_payments_status (status),
    INDEX idx_payments_intent (payment_intent_id),
    FOREIGN KEY (order_id) REFERENCES orders(id)
);
```

**Campos JSON:**
- `tpv_request`: request sanitizado enviado al TPV simulator
- `tpv_response`: respuesta completa del TPV

#### 2.2.10 Payments: `refunds`

```sql
CREATE TABLE refunds (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    payment_id BIGINT UNSIGNED NOT NULL,
    refund_id VARCHAR(100) UNIQUE,
    amount DECIMAL(10,2) NOT NULL,
    reason VARCHAR(255),
    status ENUM('pending', 'succeeded', 'failed') DEFAULT 'pending',
    executed_by BIGINT UNSIGNED,
    executed_at TIMESTAMP NULL,
    tpv_response JSON,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,

    INDEX idx_refunds_payment (payment_id),
    FOREIGN KEY (payment_id) REFERENCES payments(id),
    FOREIGN KEY (executed_by) REFERENCES users(id)
);
```

#### 2.2.11 Documents: `receipts`

```sql
CREATE TABLE receipts (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    order_id BIGINT UNSIGNED NOT NULL UNIQUE,
    folio VARCHAR(50) UNIQUE NOT NULL,
    html_content LONGTEXT NOT NULL,
    issued_at TIMESTAMP NOT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,

    INDEX idx_receipts_folio (folio),
    FOREIGN KEY (order_id) REFERENCES orders(id)
);
```

**folio:** Formato `REC-YYYYMMDD-XXXXX` (ej: REC-20260205-00001)

#### 2.2.12 Notifications: `notifications`

```sql
CREATE TABLE notifications (
    id CHAR(36) PRIMARY KEY,
    type VARCHAR(255) NOT NULL,
    notifiable_type VARCHAR(255) NOT NULL,
    notifiable_id BIGINT UNSIGNED NOT NULL,
    data JSON NOT NULL,
    read_at TIMESTAMP NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,

    INDEX idx_notifications_notifiable (notifiable_type, notifiable_id),
    INDEX idx_notifications_read (read_at)
);
```

**Uso:** Laravel Notifications estándar.

#### 2.2.13 TPV Simulator: `tpv_idempotency`

```sql
CREATE TABLE tpv_idempotency (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    idempotency_key VARCHAR(100) UNIQUE NOT NULL,
    operation VARCHAR(50) NOT NULL,
    request_hash VARCHAR(64) NOT NULL,
    response JSON NOT NULL,
    created_at TIMESTAMP,

    INDEX idx_tpv_key (idempotency_key)
);
```

**Uso:** Guardar respuestas por idempotency_key para evitar duplicados.

### 2.3 Relaciones Eloquent

```php
// User.php
public function orders(): HasMany
public function cartItems(): HasMany
public function receipts(): HasManyThrough
public function notifications(): MorphMany

// Order.php
public function user(): BelongsTo
public function items(): HasMany (OrderItem)
public function payment(): HasOne
public function receipt(): HasOne

// Payment.php
public function order(): BelongsTo
public function refunds(): HasMany

// Product.php (extender existente)
public function orderItems(): HasMany
public function cartItems(): HasMany
```

---

## 3. Plan por Etapas

### Etapa A: RBAC y Gestión de Administradores
**Duración estimada:** N/A (no damos tiempos)
**Complejidad:** ⭐⭐☆☆☆

#### Checklist
- [ ] Migración: agregar `role`, `is_active`, `last_login_at` a `users`
- [ ] Seeder: crear admin demo (super_admin, admin, support, accounting)
- [ ] Middleware: `CheckRole` para proteger rutas admin
- [ ] Policy: `UserPolicy` con métodos `viewAny`, `create`, `update`, `delete`
- [ ] CRUD Admin Users:
  - [ ] Index: listar admins con filtros por rol
  - [ ] Create: formulario con selector de rol
  - [ ] Edit: cambiar rol, desactivar usuario
  - [ ] (No delete físico, solo desactivar)
- [ ] Form Request: `StoreUserRequest`, `UpdateUserRequest`
- [ ] Tests:
  - [ ] `SuperAdminCanAccessAllAdminRoutes`
  - [ ] `SupportCannotAccessUserManagement`
  - [ ] `CustomerCannotAccessAdminPanel`

**Verificación:**
1. Login como super_admin → puede ver `/admin/users`
2. Login como support → redirigido al intentar `/admin/users`
3. Crear nuevo admin → aparece en lista
4. Desactivar admin → no puede loguearse

---

### Etapa B: CMS Ampliado
**Complejidad:** ⭐⭐⭐☆☆

#### Checklist
- [ ] Migraciones: `pages`, `banners`, `site_settings`
- [ ] Modelos: `Page`, `Banner`, `SiteSetting` con casts, fillable, relations
- [ ] Seeders: settings iniciales (tax_rate, site_name, etc.), 1 page demo, 1 banner demo
- [ ] Policies: `PagePolicy`, `BannerPolicy`, `SiteSettingPolicy`
- [ ] CRUD Pages:
  - [ ] Index: tabla con filtros por status
  - [ ] Create/Edit: formulario con WYSIWYG (Flux Editor o Trix)
  - [ ] Slugs auto-generados desde title
  - [ ] Vista pública: `/pages/{slug}`
- [ ] CRUD Banners:
  - [ ] Index: tabla con toggle `is_active`, drag-drop para `sort_order`
  - [ ] Create/Edit: formulario con upload de imagen
  - [ ] Vista pública: mostrar en home (hero carrusel)
- [ ] CRUD Site Settings:
  - [ ] Index: agrupados por `group`
  - [ ] Edit: formulario genérico según tipo (text, number, boolean)
- [ ] Form Requests para cada entidad
- [ ] Tests:
  - [ ] `AdminCanCreatePage`
  - [ ] `PublishedPageIsVisiblePublicly`
  - [ ] `DraftPageReturns404`
  - [ ] `ActiveBannersAppearInHome`

**Verificación:**
1. Crear page "Sobre Nosotros" → ver en `/pages/sobre-nosotros`
2. Crear banner → aparece en home
3. Desactivar banner → desaparece de home
4. Cambiar setting `tax_rate` → se refleja en checkout

---

### Etapa C1: E-commerce - Clientes y Carrito
**Complejidad:** ⭐⭐⭐☆☆

#### Checklist
- [ ] Migración: `cart_items`
- [ ] Modelo: `CartItem` con relations
- [ ] Service: `CartService` con métodos:
  - [ ] `addItem(product, quantity, user_or_session)`
  - [ ] `updateQuantity(item, quantity)`
  - [ ] `removeItem(item)`
  - [ ] `getCartTotal(user_or_session)`
  - [ ] `migrateSessionCartToUser(session_id, user_id)`
- [ ] Componente Livewire: `Cart\CartSummary` (sidebar flotante)
- [ ] Componente Livewire: `Cart\CartPage` (página completa)
- [ ] Rutas:
  - [ ] POST `/cart/add`
  - [ ] PUT `/cart/{item}`
  - [ ] DELETE `/cart/{item}`
  - [ ] GET `/cart` (página)
- [ ] Middleware: migrar carrito al loguearse
- [ ] Tests:
  - [ ] `GuestCanAddToCart`
  - [ ] `CartPersistedInSession`
  - [ ] `LoginMigratesSessionCart`
  - [ ] `CannotAddSameProductTwice`

**Verificación:**
1. Como invitado: agregar producto → ver en carrito
2. Cerrar navegador y volver → carrito sigue (session)
3. Registrarse → carrito de invitado se migra a cuenta

---

### Etapa C2: E-commerce - Órdenes y Checkout
**Complejidad:** ⭐⭐⭐⭐☆

#### Checklist
- [ ] Migraciones: `orders`, `order_items`
- [ ] Modelos: `Order`, `OrderItem` con casts, accessors
- [ ] Service: `OrderService` con métodos:
  - [ ] `createFromCart(user)`
  - [ ] `calculateTotals(order)`
  - [ ] `updateStatus(order, status)`
- [ ] Componente Livewire: `Checkout\CheckoutPage`
- [ ] Form Request: `CheckoutRequest`
- [ ] Rutas:
  - [ ] GET `/checkout`
  - [ ] POST `/checkout/process`
- [ ] Tests:
  - [ ] `CustomerCanCreateOrder`
  - [ ] `OrderContainsCartSnapshot`
  - [ ] `CartClearedAfterOrderCreated`

**Verificación:**
1. Con carrito lleno → ir a checkout
2. Completar form → order creada con status `pending_payment`
3. Order tiene snapshot de precios actuales
4. Carrito queda vacío

---

### Etapa D: TPV Simulator API
**Complejidad:** ⭐⭐⭐⭐⭐

#### Checklist
- [ ] Migración: `tpv_idempotency`
- [ ] Service: `TpvSimulator` con métodos:
  - [ ] `authorize(data)`
  - [ ] `capture(payment_intent_id, amount)`
  - [ ] `void(payment_intent_id)`
  - [ ] `refund(charge_id, amount, reason)`
- [ ] Helper: `TpvScenarioResolver` (inferir scenario por prefijo o explícito)
- [ ] Controller API: `Api\V1\TpvController`
- [ ] Rutas API:
  - [ ] POST `/api/v1/tpv/authorize`
  - [ ] POST `/api/v1/tpv/capture`
  - [ ] POST `/api/v1/tpv/void`
  - [ ] POST `/api/v1/tpv/refund`
- [ ] Form Requests: `AuthorizeRequest`, `CaptureRequest`, etc.
- [ ] Generadores: `PaymentIntentIdGenerator`, `ChargeIdGenerator`
- [ ] Tests:
  - [ ] `AuthorizeWithApprovedScenario`
  - [ ] `AuthorizeWithDeclinedScenario`
  - [ ] `IdempotencyKeyPreventsDoubleCharge`
  - [ ] `CannotCaptureUnauthorizedPayment`
  - [ ] `CannotVoidCapturedPayment`
  - [ ] `RefundCannotExceedCapturedAmount`

**Verificación:**
1. POST authorize con scenario=approved → recibo payment_intent_id
2. POST capture con ese ID → status=captured
3. POST authorize repetido con misma key → misma respuesta
4. POST authorize con token_decline_* → status=declined

---

### Etapa E1: Integración Payment Flow
**Complejidad:** ⭐⭐⭐⭐⭐

#### Checklist
- [ ] Migración: `payments`
- [ ] Modelo: `Payment` con casts JSON
- [ ] Service: `PaymentService` con métodos:
  - [ ] `createPaymentIntent(order, card_data)`
  - [ ] `capturePayment(payment)`
  - [ ] `voidPayment(payment, reason)`
- [ ] Componente Livewire: `Checkout\PaymentForm` (formulario tarjeta simulado)
- [ ] Controller: `PaymentController` (webhooks si aplica)
- [ ] Event: `OrderPaid` con listener `GenerateReceipt`
- [ ] Event: `PaymentDeclined` con listener `NotifyCustomer`
- [ ] Tests:
  - [ ] `SuccessfulPaymentMarksOrderAsPaid`
  - [ ] `DeclinedPaymentMarksOrderAsFailed`
  - [ ] `PaymentResponseStoredInPaymentTable`

**Verificación:**
1. Checkout → ingresar token_approved_test → order=paid
2. Ver payment con status=captured en BD
3. Order status=paid

---

### Etapa E2: Refunds y Cancelaciones
**Complejidad:** ⭐⭐⭐⭐☆

#### Checklist
- [ ] Migración: `refunds`
- [ ] Modelo: `Refund`
- [ ] Service: `RefundService` con métodos:
  - [ ] `voidAuthorization(payment, reason, admin)`
  - [ ] `refundCapture(payment, amount, reason, admin)`
  - [ ] `validateRefundAmount(payment, amount)`
- [ ] Pantalla Admin: `Payments\ManagePayment` con botones void/refund
- [ ] Form Request: `RefundRequest`
- [ ] Policy: `PaymentPolicy` (solo roles autorizados)
- [ ] Tests:
  - [ ] `AdminCanVoidAuthorizedPayment`
  - [ ] `CannotVoidCapturedPayment`
  - [ ] `AdminCanRefundCapturedPayment`
  - [ ] `CannotRefundMoreThanCaptured`
  - [ ] `SupportCanExecuteRefund`

**Verificación:**
1. Order con payment authorized → admin puede void
2. Order con payment captured → admin puede refund
3. Refund parcial → remaining visible
4. Refund total → order status=refunded

---

### Etapa E3: Recibos y Notificaciones
**Complejidad:** ⭐⭐⭐☆☆

#### Checklist
- [ ] Migración: `receipts`
- [ ] Modelo: `Receipt`
- [ ] Service: `ReceiptService` con métodos:
  - [ ] `generateForOrder(order)`
  - [ ] `getFolioNumber()`
  - [ ] `renderHtml(order)`
  - [ ] `exportPdf(receipt)` (opcional)
- [ ] Blade: `receipts.template` (HTML plantilla)
- [ ] Listener: `GenerateReceipt` (escucha `OrderPaid`)
- [ ] Rutas:
  - [ ] GET `/orders/{order}/receipt`
  - [ ] GET `/orders/{order}/receipt/download` (PDF)
- [ ] Notificaciones:
  - [ ] `OrderPaidNotification`
  - [ ] `PaymentDeclinedNotification`
  - [ ] `OrderCancelledNotification`
  - [ ] `RefundIssuedNotification`
- [ ] Componente Livewire: `Notifications\NotificationBell`
- [ ] Tests:
  - [ ] `ReceiptGeneratedWhenOrderPaid`
  - [ ] `FolioIsSequential`
  - [ ] `CustomerReceivesOrderPaidNotification`

**Verificación:**
1. Order paid → receipt generado automáticamente
2. Ver recibo en `/orders/{id}/receipt`
3. Descargar PDF (si implementado)
4. Notificación in-app visible

---

### Etapa F: Backoffice Admin TPV
**Complejidad:** ⭐⭐⭐☆☆

#### Checklist
- [ ] Pantalla: `Admin\Orders\Index` (tabla con filtros)
- [ ] Pantalla: `Admin\Orders\Show` (detalle order + items)
- [ ] Pantalla: `Admin\Payments\Index` (TPV console)
- [ ] Pantalla: `Admin\Payments\Show` (detalle payment + actions)
- [ ] Componente Livewire: `Admin\TpvSimulator` (selector scenarios para testing)
- [ ] Policy: autorizar por rol (admin, support, accounting)
- [ ] Tests:
  - [ ] `AdminCanViewAllOrders`
  - [ ] `SupportCanViewPaymentConsole`
  - [ ] `AccountingCanViewReceipts`

**Verificación:**
1. Login como admin → ver `/admin/orders`
2. Click order → ver items y payment
3. TPV Console → cambiar scenario → probar authorize

---

## 4. Lista de Endpoints

### 4.1 Frontend Público (Clientes)

#### Carrito

```http
POST /cart/add
Request:
{
    "product_id": 1,
    "quantity": 2
}
Response:
{
    "success": true,
    "cart_total": 159.98,
    "item_count": 3
}
```

```http
GET /cart
Response: HTML con Livewire CartPage component
```

```http
PUT /cart/{item}
Request:
{
    "quantity": 5
}
Response:
{
    "success": true,
    "cart_total": 399.95
}
```

```http
DELETE /cart/{item}
Response:
{
    "success": true,
    "cart_total": 159.98
}
```

#### Checkout y Órdenes

```http
GET /checkout
Response: HTML con Livewire CheckoutPage component
```

```http
POST /checkout/process
Request:
{
    "card_token": "token_approved_12345",
    "card_brand": "VISA",
    "card_last4": "4242"
}
Response:
{
    "success": true,
    "order_id": 42,
    "order_number": "ORD-20260205-00042",
    "redirect": "/orders/42/confirmation"
}
```

```http
GET /orders/{order}
Response: HTML página "Gracias por tu compra" + resumen
```

```http
GET /orders/{order}/receipt
Response: HTML recibo completo
```

```http
GET /orders/{order}/receipt/download
Response: PDF download
```

#### Mi Cuenta

```http
GET /account
Response: HTML dashboard cliente
```

```http
GET /account/orders
Response: HTML tabla mis órdenes
```

```http
GET /account/notifications
Response: HTML mis notificaciones
```

#### CMS Público

```http
GET /pages/{slug}
Response: HTML página CMS
```

```http
GET /
Response: HTML home con banners activos
```

---

### 4.2 API TPV Simulator (Interno)

#### Authorize

```http
POST /api/v1/tpv/authorize
Headers:
Content-Type: application/json

Request:
{
    "amount": 159.98,
    "currency": "EUR",
    "order_ref": "ORD-20260205-00042",
    "card_token": "token_approved_12345",
    "card_brand": "VISA",
    "card_last4": "4242",
    "scenario": "approved",
    "idempotency_key": "key_abc123"
}

Response (Success):
{
    "status": "authorized",
    "payment_intent_id": "pi_1a2b3c4d5e",
    "auth_code": "654321",
    "amount": 159.98,
    "currency": "EUR",
    "created_at": "2026-02-05T12:30:00Z"
}

Response (Declined):
{
    "status": "declined",
    "error": {
        "type": "host_decline",
        "decline_code": "05",
        "reason": "DO_NOT_HONOR",
        "retryable": false,
        "host_reference": "ref_host_12345"
    }
}
```

#### Capture

```http
POST /api/v1/tpv/capture
Request:
{
    "payment_intent_id": "pi_1a2b3c4d5e",
    "amount": 159.98,
    "idempotency_key": "key_def456"
}

Response:
{
    "status": "captured",
    "charge_id": "ch_9z8y7x6w",
    "captured_at": "2026-02-05T12:31:00Z"
}
```

#### Void

```http
POST /api/v1/tpv/void
Request:
{
    "payment_intent_id": "pi_1a2b3c4d5e",
    "reason": "customer_request",
    "idempotency_key": "key_ghi789"
}

Response:
{
    "status": "voided",
    "voided_at": "2026-02-05T12:32:00Z"
}
```

#### Refund

```http
POST /api/v1/tpv/refund
Request:
{
    "charge_id": "ch_9z8y7x6w",
    "amount": 79.99,
    "reason": "defective_product",
    "idempotency_key": "key_jkl012"
}

Response:
{
    "status": "refunded",
    "refund_id": "rf_5t4r3e2w",
    "amount": 79.99,
    "refunded_at": "2026-02-05T12:33:00Z"
}
```

---

### 4.3 Panel Admin

#### Gestión Usuarios/Admins

```http
GET /admin/users
Response: HTML tabla usuarios con rol
```

```http
GET /admin/users/create
Response: HTML formulario crear admin
```

```http
POST /admin/users
Request:
{
    "name": "Juan Pérez",
    "email": "juan@mankpc.com",
    "password": "secret123",
    "role": "support",
    "is_active": true
}
Response: Redirect a /admin/users con mensaje success
```

```http
GET /admin/users/{user}/edit
Response: HTML formulario editar
```

```http
PUT /admin/users/{user}
Request:
{
    "role": "admin",
    "is_active": false
}
Response: Redirect con mensaje
```

#### CMS

```http
GET /admin/pages
Response: HTML tabla pages
```

```http
POST /admin/pages
Request:
{
    "title": "Sobre Nosotros",
    "content": "<p>Contenido...</p>",
    "status": "published",
    "seo_title": "Sobre Nosotros - MankPC"
}
Response: Redirect a /admin/pages
```

```http
GET /admin/banners
Response: HTML tabla banners con drag-drop
```

```http
GET /admin/settings
Response: HTML formulario settings agrupados
```

#### Órdenes y Pagos

```http
GET /admin/orders
Query params:
?status=paid&search=ORD-123

Response: HTML tabla órdenes
```

```http
GET /admin/orders/{order}
Response: HTML detalle order + items + payment + actions
```

```http
GET /admin/payments
Response: HTML TPV Console
```

```http
GET /admin/payments/{payment}
Response: HTML detalle payment + botones void/refund
```

```http
POST /admin/payments/{payment}/void
Request:
{
    "reason": "customer_cancelled"
}
Response: Redirect con mensaje
```

```http
POST /admin/payments/{payment}/refund
Request:
{
    "amount": 79.99,
    "reason": "defective_product"
}
Response: Redirect con mensaje
```

---

## 5. Analogías Gaming

### 🎮 League of Legends

**RBAC (Roles):**
- `SuperAdmin` = Desarrollador de Riot con acceso a todo el código
- `Admin` = Game Master que puede moderar partidas y jugadores
- `Support` = Agente de soporte que solo ve tickets y puede ayudar
- `Customer` = Jugador normal

**Órdenes (Orders):**
- `Order` = Una partida registrada
- `OrderItem` = Cada campeón/objeto usado en la partida (snapshot histórico)
- `Status` = Como el estado de la partida (en progreso, terminada, cancelada)

**Carrito:**
- `CartItem` = Objetos en tu inventario antes de comprarlos
- `addToCart()` = Añadir item al inventario
- `checkout()` = Comprar todos los items acumulados

**Payments/TPV:**
- `authorize` = Reservar RP (Riot Points) para una compra
- `capture` = Confirmar la compra y descontar RP
- `void` = Cancelar reserva de RP antes de confirmar
- `refund` = Devolver RP después de confirmar compra

**Idempotency Key:**
- Como cuando haces doble-click en "Comprar Skin" pero solo se compra una vez
- El sistema detecta que es la misma acción y devuelve el mismo resultado

### 🧱 Minecraft

**Base de Datos:**
- `Tabla` = Un cofre con slots específicos
- `Columna` = Tipo de item permitido en cada slot
- `Foreign Key` = Receta de crafteo (necesitas otro item primero)
- `Migration` = Actualizar mod que agrega nuevos cofres/items

**CMS:**
- `Page` = Libro escrito con contenido
- `Banner` = Cartel en spawn que se puede activar/desactivar
- `SiteSetting` = Configuración del servidor (gamerules)

**Soft Delete:**
- Como poner items en un cofre de "papelera" en lugar de tirarlos
- Puedes recuperarlos más tarde si te equivocaste

**Seeders:**
- Como usar comando `/give` para llenar cofres con items iniciales
- Útil para empezar mundo nuevo con recursos de prueba

---

## 6. Siguientes Pasos

Una vez revisado este documento:

1. ✅ **Aprobar arquitectura**: Confirmar que el diseño cumple requisitos
2. ✅ **Resolver dudas**: Preguntar cualquier concepto no claro
3. ✅ **Comenzar Etapa A**: Implementar RBAC paso a paso
4. ✅ **Tests continuos**: Cada checkpoint debe tener tests pasando

**Recuerda:** No hay prisa. Es mejor entender bien cada etapa que avanzar rápido y equivocarse.

---

**Siguiente comando:** Espera instrucciones para comenzar con la Etapa A 🚀
