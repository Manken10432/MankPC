# 🗄️ Diseño de Base de Datos - Segunda Fase

## 📊 Diagrama de Relaciones (ERD Conceptual)

```
┌──────────────┐
│    users     │◄─┐
│──────────────│  │
│ + role       │  │ 1:N
│ (modificar)  │  │
└──────────────┘  │
       ▲          │
       │ N:M      │
       │          │
┌──────┴──────┐   │
│    roles    │   │
│─────────────│   │
│ id          │   │
│ name        │   │
│ description │   │
└─────────────┘   │
       │          │
       │ N:M      │
       │          │
┌──────┴──────────┴┐
│   role_user      │ (pivot)
│──────────────────│
│ user_id (FK)     │
│ role_id (FK)     │
└──────────────────┘

┌──────────────┐       ┌──────────────┐
│    users     │◄──────│  cart_items  │
│──────────────│  1:N  │──────────────│
│              │       │ user_id (FK) │
└──────────────┘       │ product_id   │
       ▲               │ quantity     │
       │ 1:N           │ price        │
       │               └──────────────┘
┌──────┴──────┐
│   orders    │
│─────────────│
│ id          │
│ user_id (FK)│
│ status      │
│ total       │
│ created_at  │
└─────────────┘
       │
       │ 1:N
       ▼
┌──────────────┐
│ order_items  │
│──────────────│
│ order_id (FK)│
│ product_id   │◄─── snapshot (no FK rígida)
│ quantity     │
│ price        │
│ name         │
│ sku          │
└──────────────┘


┌──────────────┐       ┌──────────────┐
│   orders     │◄──────│   payments   │
│──────────────│  1:N  │──────────────│
│              │       │ order_id (FK)│
└──────────────┘       │ amount       │
                       │ status       │
                       │ card_token   │
                       │ card_brand   │
                       │ card_last4   │
                       │ tpv_response │
                       └──────────────┘

┌──────────────┐
│   receipts   │
│──────────────│
│ id           │
│ order_id (FK)│ 1:1
│ folio        │
│ content      │ (HTML)
│ created_at   │
└──────────────┘

┌──────────────┐
│    pages     │ (CMS)
│──────────────│
│ id           │
│ title        │
│ slug         │
│ content      │
│ status       │
│ created_by   │
│ updated_by   │
└──────────────┘

┌──────────────┐
│   banners    │ (CMS)
│──────────────│
│ id           │
│ title        │
│ subtitle     │
│ cta_text     │
│ cta_url      │
│ image        │
│ is_active    │
│ sort_order   │
└──────────────┘

┌──────────────┐
│site_settings │ (CMS)
│──────────────│
│ id           │
│ key          │ (unique)
│ value        │ (JSON/string)
│ group        │
│ is_public    │
└──────────────┘

┌──────────────────┐
│idempotency_keys  │ (TPV)
│──────────────────│
│ id               │
│ key              │ (unique)
│ endpoint         │
│ response_data    │ (JSON)
│ created_at       │
│ expires_at       │
└──────────────────┘
```

---

## 📋 Tabla 1: Modificación de `users`

**Acción:** Agregar campos nuevos a la tabla existente

### Campos a Agregar

| Campo | Tipo | Atributos | Descripción |
|-------|------|-----------|-------------|
| `role` | ENUM/string | default: 'customer', nullable | Rol principal del usuario |
| `phone` | string | nullable | Teléfono (útil para clientes) |
| `address` | text | nullable | Dirección de envío |
| `city` | string | nullable | Ciudad |
| `postal_code` | string | nullable | Código postal |
| `is_active` | boolean | default: true | ¿Usuario activo? |

### Valores Enum para `role`

```php
'customer', 'admin', 'super_admin', 'support', 'accounting'
```

**🎮 Analogía:** Como agregar nuevas "stats" a un campeón existente en LoL (Attack Damage, Ability Power, Health...).

---

## 📋 Tabla 2: `roles`

Sistema de roles reutilizable.

| Campo | Tipo | Atributos | Descripción |
|-------|------|-----------|-------------|
| `id` | bigint | PK, auto-increment | ID único |
| `name` | string(50) | unique, not null | Nombre del rol (ej: SuperAdmin) |
| `slug` | string(50) | unique, not null | Slug para código (super_admin) |
| `description` | text | nullable | Descripción del rol |
| `permissions` | json | nullable | Permisos específicos (opcional) |
| `created_at` | timestamp | auto | Fecha creación |
| `updated_at` | timestamp | auto | Fecha actualización |

**Índices:**
- PRIMARY: `id`
- UNIQUE: `name`, `slug`

**Seeders iniciales:**
```php
SuperAdmin → Acceso total
Admin → CMS + productos/servicios + ver órdenes
Soporte → Ver órdenes + cancelar/reembolsar
Contabilidad → Ver pagos + generar recibos
Cliente → (opcional, o solo usar role='customer' en users)
```

**🎮 Analogía:** Como las "clases" en un RPG (Mage, Warrior, Rogue): cada una tiene habilidades únicas.

---

## 📋 Tabla 3: `role_user` (Pivot)

Relación N:M entre usuarios y roles.

| Campo | Tipo | Atributos | Descripción |
|-------|------|-----------|-------------|
| `id` | bigint | PK, auto-increment | ID único |
| `user_id` | bigint | FK → users.id | Usuario |
| `role_id` | bigint | FK → roles.id | Rol asignado |
| `created_at` | timestamp | auto | Fecha asignación |
| `updated_at` | timestamp | auto | Fecha actualización |

**Constraints:**
- FK: `user_id` → `users.id` ON DELETE CASCADE
- FK: `role_id` → `roles.id` ON DELETE CASCADE
- UNIQUE: (`user_id`, `role_id`) → no duplicados

**🎮 Analogía:** Como las "runas" en LoL: un campeón puede tener múltiples runas asignadas simultáneamente.

---

## 📋 Tabla 4: `cart_items`

Carrito persistente para clientes autenticados.

| Campo | Tipo | Atributos | Descripción |
|-------|------|-----------|-------------|
| `id` | bigint | PK, auto-increment | ID único |
| `user_id` | bigint | FK → users.id, nullable | Cliente (null si guest) |
| `session_id` | string | nullable | Session ID para guests |
| `product_id` | bigint | FK → products.id | Producto |
| `quantity` | int | default: 1, min: 1 | Cantidad |
| `price` | decimal(10,2) | not null | Precio al momento de agregar |
| `created_at` | timestamp | auto | Fecha agregado |
| `updated_at` | timestamp | auto | Fecha actualización |

**Constraints:**
- FK: `user_id` → `users.id` ON DELETE CASCADE
- FK: `product_id` → `products.id` ON DELETE CASCADE
- UNIQUE: (`user_id`, `product_id`) → un producto por cliente
- INDEX: `session_id` para búsquedas rápidas

**Reglas de Negocio:**
- Si `user_id` IS NULL → usar `session_id`
- Al hacer login: migrar items donde `session_id = session()->getId()` hacia `user_id = auth()->id()`

**🎮 Analogía:** Como el "banco" en Minecraft: guardas items para usarlos después, cada slot tiene cantidad.

---

## 📋 Tabla 5: `orders`

Órdenes de compra.

| Campo | Tipo | Atributos | Descripción |
|-------|------|-----------|-------------|
| `id` | bigint | PK, auto-increment | ID único |
| `order_number` | string(50) | unique, not null | Número de orden (ORD-2024-00001) |
| `user_id` | bigint | FK → users.id | Cliente que compra |
| `status` | enum | not null | Estado actual |
| `subtotal` | decimal(10,2) | not null | Subtotal items |
| `tax` | decimal(10,2) | default: 0 | Impuestos (IVA si aplica) |
| `shipping` | decimal(10,2) | default: 0 | Costo de envío |
| `total` | decimal(10,2) | not null | Total a pagar |
| `notes` | text | nullable | Notas del pedido |
| `shipped_at` | timestamp | nullable | Fecha de envío |
| `delivered_at` | timestamp | nullable | Fecha de entrega |
| `cancelled_at` | timestamp | nullable | Fecha de cancelación |
| `created_at` | timestamp | auto | Fecha creación |
| `updated_at` | timestamp | auto | Fecha actualización |

**Valores Enum para `status`:**
```php
'pending_payment', 'paid', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded', 'failed'
```

**Constraints:**
- FK: `user_id` → `users.id` ON DELETE RESTRICT (no borrar usuarios con órdenes)
- UNIQUE: `order_number`
- INDEX: `status`, `user_id`, `created_at`

**🎮 Analogía:** Como un "match" en LoL: tiene ID único, estado (en curso, victoria, derrota), fecha de inicio, stats finales.

---

## 📋 Tabla 6: `order_items`

Items de cada orden (snapshot).

| Campo | Tipo | Atributos | Descripción |
|-------|------|-----------|-------------|
| `id` | bigint | PK, auto-increment | ID único |
| `order_id` | bigint | FK → orders.id | Orden |
| `product_id` | bigint | nullable | ID producto (referencia, no FK) |
| `sku` | string(50) | not null | SKU al momento de compra |
| `name` | string(255) | not null | Nombre del producto |
| `description` | text | nullable | Descripción |
| `quantity` | int | not null, min: 1 | Cantidad comprada |
| `unit_price` | decimal(10,2) | not null | Precio unitario |
| `subtotal` | decimal(10,2) | not null | quantity * unit_price |
| `created_at` | timestamp | auto | Fecha creación |
| `updated_at` | timestamp | auto | Fecha actualización |

**Constraints:**
- FK: `order_id` → `orders.id` ON DELETE CASCADE
- NO FK en `product_id` (es snapshot, el producto puede cambiar/eliminarse después)

**Reglas de Negocio:**
- Al crear orden: copiar name, sku, price del producto actual
- Esto evita que cambios futuros al producto afecten órdenes pasadas

**🎮 Analogía:** Como el "match history" de LoL: guarda una foto del campeón/build que usaste, aunque después le hagan nerf.

---

## 📋 Tabla 7: `payments`

Registro de transacciones de pago.

| Campo | Tipo | Atributos | Descripción |
|-------|------|-----------|-------------|
| `id` | bigint | PK, auto-increment | ID único |
| `order_id` | bigint | FK → orders.id | Orden asociada |
| `payment_intent_id` | string(100) | unique, nullable | ID de intención de pago (TPV) |
| `charge_id` | string(100) | unique, nullable | ID de cargo (TPV) |
| `amount` | decimal(10,2) | not null | Monto |
| `currency` | string(3) | default: 'EUR' | Moneda |
| `status` | enum | not null | Estado del pago |
| `payment_method` | string(50) | default: 'card' | Método de pago |
| `card_token` | string(100) | nullable | Token de tarjeta |
| `card_brand` | string(20) | nullable | Marca (VISA, MC, AMEX) |
| `card_last4` | string(4) | nullable | Últimos 4 dígitos |
| `auth_code` | string(20) | nullable | Código de autorización |
| `decline_code` | string(10) | nullable | Código de rechazo |
| `decline_reason` | string(255) | nullable | Motivo de rechazo |
| `tpv_request` | json | nullable | Request enviado a TPV |
| `tpv_response` | json | nullable | Response de TPV |
| `authorized_at` | timestamp | nullable | Fecha de autorización |
| `captured_at` | timestamp | nullable | Fecha de captura |
| `refunded_at` | timestamp | nullable | Fecha de reembolso |
| `failed_at` | timestamp | nullable | Fecha de fallo |
| `created_at` | timestamp | auto | Fecha creación |
| `updated_at` | timestamp | auto | Fecha actualización |

**Valores Enum para `status`:**
```php
'pending', 'authorized', 'captured', 'declined', 'failed', 'voided', 'refunded', 'partially_refunded'
```

**Constraints:**
- FK: `order_id` → `orders.id` ON DELETE RESTRICT
- INDEX: `payment_intent_id`, `charge_id`, `status`

**Reglas de Negocio:**
- **authorize**: status='authorized', guardar payment_intent_id
- **capture**: status='captured', guardar charge_id
- **void**: status='voided' (solo si authorized y no captured)
- **refund**: status='refunded' o 'partially_refunded'

**🎮 Analogía:** Como las "transacciones" de RP (Riot Points) en LoL: cada compra queda registrada con ID único, estado, método de pago.

---

## 📋 Tabla 8: `receipts`

Recibos/comprobantes de compra.

| Campo | Tipo | Atributos | Descripción |
|-------|------|-----------|-------------|
| `id` | bigint | PK, auto-increment | ID único |
| `order_id` | bigint | FK → orders.id | Orden asociada |
| `folio` | string(50) | unique, not null | Folio secuencial (REC-2024-00001) |
| `content` | longtext | not null | HTML del recibo |
| `issued_at` | timestamp | not null | Fecha de emisión |
| `created_at` | timestamp | auto | Fecha creación |
| `updated_at` | timestamp | auto | Fecha actualización |

**Constraints:**
- FK: `order_id` → `orders.id` ON DELETE RESTRICT
- UNIQUE: `folio`, `order_id` (un recibo por orden)

**Reglas de Negocio:**
- Se genera automáticamente al pasar Order a status='paid'
- Folio secuencial: obtener último folio y sumarle 1

**🎮 Analogía:** Como los "certificados de logro" en juegos: se generan automáticamente cuando completas algo, formato fijo, guardados permanentemente.

---

## 📋 Tabla 9: `pages` (CMS)

Páginas dinámicas del sitio.

| Campo | Tipo | Atributos | Descripción |
|-------|------|-----------|-------------|
| `id` | bigint | PK, auto-increment | ID único |
| `title` | string(255) | not null | Título de la página |
| `slug` | string(255) | unique, not null | URL amigable |
| `content` | longtext | nullable | Contenido (HTML/markdown) |
| `status` | enum | default: 'draft' | Estado publicación |
| `seo_title` | string(255) | nullable | Título SEO |
| `seo_description` | text | nullable | Meta description |
| `published_at` | timestamp | nullable | Fecha de publicación |
| `created_by` | bigint | FK → users.id, nullable | Admin que creó |
| `updated_by` | bigint | FK → users.id, nullable | Admin que editó |
| `created_at` | timestamp | auto | Fecha creación |
| `updated_at` | timestamp | auto | Fecha actualización |
| `deleted_at` | timestamp | nullable | Soft delete |

**Valores Enum para `status`:**
```php
'draft', 'published'
```

**Constraints:**
- FK: `created_by` → `users.id` ON DELETE SET NULL
- FK: `updated_by` → `users.id` ON DELETE SET NULL
- UNIQUE: `slug`
- INDEX: `status`, `published_at`

**🎮 Analogía:** Como las "páginas de campeones" en el cliente de LoL: cada una tiene título, contenido, estado (activo/deshabilitado), metadata.

---

## 📋 Tabla 10: `banners` (CMS)

Banners/heros del sitio.

| Campo | Tipo | Atributos | Descripción |
|-------|------|-----------|-------------|
| `id` | bigint | PK, auto-increment | ID único |
| `title` | string(255) | not null | Título del banner |
| `subtitle` | text | nullable | Subtítulo |
| `cta_text` | string(100) | nullable | Texto del botón (ej: "Comprar ahora") |
| `cta_url` | string(255) | nullable | URL del botón |
| `image` | string(255) | nullable | Ruta de la imagen |
| `is_active` | boolean | default: true | ¿Visible? |
| `sort_order` | int | default: 0 | Orden de visualización |
| `created_at` | timestamp | auto | Fecha creación |
| `updated_at` | timestamp | auto | Fecha actualización |
| `deleted_at` | timestamp | nullable | Soft delete |

**Constraints:**
- INDEX: `is_active`, `sort_order`

**Reglas de Negocio:**
- Mostrar solo `is_active=true`
- Ordenar por `sort_order` ASC

**🎮 Analogía:** Como los "banners promocionales" en el cliente de LoL: cada parche tiene banners ordenados, puedes activarlos/desactivarlos.

---

## 📋 Tabla 11: `site_settings` (CMS)

Configuraciones del sitio (key-value).

| Campo | Tipo | Atributos | Descripción |
|-------|------|-----------|-------------|
| `id` | bigint | PK, auto-increment | ID único |
| `key` | string(100) | unique, not null | Clave (ej: site_name) |
| `value` | text | nullable | Valor (string o JSON) |
| `type` | enum | default: 'string' | Tipo de dato |
| `group` | string(50) | nullable | Agrupación lógica |
| `is_public` | boolean | default: false | ¿Accesible desde frontend? |
| `description` | text | nullable | Descripción del setting |
| `created_at` | timestamp | auto | Fecha creación |
| `updated_at` | timestamp | auto | Fecha actualización |

**Valores Enum para `type`:**
```php
'string', 'integer', 'boolean', 'json', 'text'
```

**Constraints:**
- UNIQUE: `key`
- INDEX: `group`, `is_public`

**Ejemplos de Settings:**
```php
site_name → "MankPC"
contact_email → "info@mankpc.com"
maintenance_mode → false
featured_products → [1, 5, 9] (JSON)
```

**🎮 Analogía:** Como las "opciones de juego" (settings) de LoL: resolución, calidad gráfica, cada una con su tipo de valor.

---

## 📋 Tabla 12: `idempotency_keys` (TPV)

Control de duplicados en transacciones.

| Campo | Tipo | Atributos | Descripción |
|-------|------|-----------|-------------|
| `id` | bigint | PK, auto-increment | ID único |
| `key` | string(100) | unique, not null | Idempotency key |
| `endpoint` | string(100) | not null | Endpoint llamado (authorize, capture...) |
| `request_data` | json | nullable | Request original |
| `response_data` | json | not null | Response guardada |
| `created_at` | timestamp | auto | Fecha creación |
| `expires_at` | timestamp | not null | Fecha de expiración (24h) |

**Constraints:**
- UNIQUE: `key`
- INDEX: `endpoint`, `expires_at`

**Reglas de Negocio:**
- Al recibir request con `Idempotency-Key`:
  1. Buscar key en tabla
  2. Si existe y no expiró → devolver `response_data` guardada
  3. Si no existe → ejecutar lógica y guardar
- TTL: 24 horas (limpiar con scheduled job)

**🎮 Analogía:** Como el sistema anti-duplicados en LoL: si spammeas "Comprar item" muy rápido, no te cobra 10 veces.

---

## 🔗 Relaciones Clave (Summary)

```
User 1 → N Orders
User 1 → N CartItems
User N ↔ M Roles (via role_user)

Order 1 → N OrderItems
Order 1 → N Payments
Order 1 → 1 Receipt

CartItem N → 1 Product
OrderItem N → 1 Product (soft reference)

Page N → 1 User (created_by)
Page N → 1 User (updated_by)
```

---

## 📊 Métricas Estimadas

**Total de Tablas Nuevas:** 12
**Total de Relaciones:** ~15 FK
**Campos Totales:** ~150+
**Índices:** ~25

---

## ✅ Próximo Paso

Una vez revises este diseño, vamos a:
1. Crear el **plan por etapas** con checkpoints verificables
2. Listar los **endpoints/rutas** que vamos a crear
3. Empezar a implementar paso a paso

**🎯 ¿Listo para continuar o tienes preguntas sobre este diseño de BD?**
