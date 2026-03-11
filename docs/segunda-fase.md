# Segunda Fase - Extensión del Proyecto

## Rol y Contexto

Actúa como arquitecto y desarrollador senior en **Laravel 12 + Livewire 4 + Flux UI**. Vas a **EXTENDER** un proyecto ya existente (NO rehacerlo). Debes respetar el avance actual y entregar una implementación incremental, con pasos verificables y sin romper funcionalidades existentes.

---

## Contexto Actual (Ya Implementado)

### Frontend Público
- **Home**: Hero + destacados
- **Catálogo de productos**: filtros en tiempo real (Livewire: `ProductFilter`)
- **Lista de servicios**: cards
- **Formulario de contacto**: Livewire: `ContactForm` con validación
- **Navegación**: responsive + footer

### Panel Administrativo
- **CRUD Products**: Create, Read, Update, Delete + imágenes
- **CRUD Services**: + ordenamiento
- **Gestión de consultas (Inquiry)**: lectura + cambio de estado
- **Dashboard**: estadísticas
- **Autenticación**: Fortify, rutas protegidas con middleware

### Base de Datos
- **Modelos existentes**: User, Category, Product, Service, Inquiry
- **Migraciones**: 5 tablas (ya pobladas con seeders/factories)
- **Endpoints/rutas**: aproximadamente 25 funcionando

---

## Definición Didáctica

**CRUD** = Create, Read, Update, Delete: crear, consultar/listar, actualizar y eliminar registros. En sistemas reales incluye validación, paginación, filtros/búsqueda, autorización/permisos y manejo de errores.

---

## Objetivo de Esta Fase (Incremental)

### A) RBAC y Gestión de Administradores

Implementar roles y permisos (RBAC) para administradores:

#### Roles Definidos
- **SuperAdmin**: acceso total
- **Admin**: CMS + productos/servicios + ver órdenes/pagos
- **Soporte**: ver órdenes/pagos + ejecutar cancelaciones/reembolsos según reglas
- **Contabilidad**: ver pagos/recibos + emitir/consultar documentos

#### Tareas
- [ ] Crear CRUD de administradores (usuarios internos) y asignación de roles
- [ ] Aplicar Policies/Gates y middleware por rol para proteger TODO el panel admin existente y lo nuevo

---

### B) CMS Ampliado (Administrar Secciones del Sitio)

Agregar entidades CMS mínimas (CRUD completo):

#### Entidades
- **Page**: title, slug, content (rich text), status (draft/published), published_at, seo_title, seo_description
- **Banner/Hero**: title, subtitle, cta_text, cta_url, image, is_active, sort_order
- **SiteSetting**: key, value (string/json), group, is_public (si aplica)

#### Reglas
- Slugs únicos por entidad
- Ordenamiento para banners
- Soft deletes donde aplique
- Auditoría: `created_by`, `updated_by` (admin) en entidades admin

#### UI Admin
- Implementar pantallas en Blade/Livewire con Flux UI coherentes con estilo actual
- No introducir otro stack de UI

---

### C) E-commerce con TPV Simulada (Sin Pasarelas Reales)

#### Clientes
- Registro, login, logout y "Mi cuenta"
- Separar claramente Admin vs Cliente (decide y documenta: guard separado o roles en la misma tabla users)
- No mezclar permisos

#### Carrito
- Agregar/quitar productos
- Actualizar cantidades
- Calcular totales
- Persistencia: session para invitado + migración a cliente al loguearse, o solo clientes (decide y documenta)

#### Órdenes
- **Tablas**: orders, order_items
- **OrderItem**: snapshot de precio, nombre, sku al momento de comprar
- **Estados mínimos**: pending_payment, paid, cancelled, refunded, failed

#### Pagos
- **Tabla**: payments relacionada a orders
- **Seguridad**: NO guardar PAN; usar token simulado + brand + last4 (simulados)
- **Auditoría**: guardar request/response sanitizado de la TPV

#### Flujo de Compra (Cliente)
```
Carrito → Checkout → Crear Order (pending_payment) 
    → Autorizar/Capturar con TPV Simulator 
    → si OK: Order=paid, generar recibo/documento, notificación
    → si falla: Order=failed o pending_payment (decide y documenta)
```

#### Cancelaciones y Reembolsos
- Si solo hay autorización (no capturada): **void**
- Si ya está capturada: **refund** (permitir parcial opcional)
- Registrar: motivo, usuario que ejecuta (admin/cliente si aplica), timestamps y estados coherentes
- Validar: no reembolsar más de lo capturado

---

### D) TPV Simulator API (Para Pruebas con Control Total)

Simular respuestas realistas de una TPV/host emisor con resultados deterministas. El alumno debe poder forzar: aprobada, rechazada por host, tarjeta bloqueada, fondos insuficientes, etc.

#### Endpoints Internos (API REST JSON, `/api/v1`)

```http
POST /api/v1/tpv/authorize
POST /api/v1/tpv/capture
POST /api/v1/tpv/void
POST /api/v1/tpv/refund
```

#### Parámetros

**Authorize**
```json
{
    "amount": 1000,
    "currency": "EUR",
    "order_ref": "ORD-001",
    "card_token": "token_...",
    "card_brand": "VISA",
    "card_last4": "4242",
    "scenario": "approved",
    "idempotency_key": "key_..."
}
```

**Capture**
```json
{
    "payment_intent_id": "pi_...",
    "amount": 1000,
    "scenario": "approved",
    "idempotency_key": "key_..."
}
```

**Void**
```json
{
    "payment_intent_id": "pi_...",
    "reason": "customer_request",
    "idempotency_key": "key_..."
}
```

**Refund**
```json
{
    "charge_id": "ch_...",
    "amount": 1000,
    "reason": "customer_request",
    "idempotency_key": "key_..."
}
```

#### Selección de Escenario (Determinista)

Soportar ambas opciones:
- **A)** scenario explícito en request (recomendado en local/testing)
- **B)** Inferencia por prefijo del card_token (documentar prefijos)

Si viene scenario, domina. Si no, usar prefijo.

#### Escenarios Mínimos Soportados

- `approved`
- `host_decline` (con decline_code y reason)
- `card_blocked`
- `insufficient_funds`
- `invalid_cvv`
- `expired_card`
- `invalid_card`
- `suspected_fraud`
- `processing_error` (retryable)
- `timeout` (retryable)

#### Respuestas Consistentes

**Exitosa (authorize)**
```json
{
    "status": "authorized",
    "payment_intent_id": "pi_...",
    "auth_code": "123456",
    "amount": 1000,
    "currency": "EUR",
    "created_at": "2024-01-15T10:30:00Z"
}
```

**Exitosa (capture)**
```json
{
    "status": "captured",
    "charge_id": "ch_...",
    "captured_at": "2024-01-15T10:31:00Z"
}
```

**Rechazo**
```json
{
    "status": "declined",
    "error": {
        "type": "host_decline",
        "decline_code": "05",
        "reason": "DO_NOT_HONOR",
        "retryable": false,
        "host_reference": "ref_..."
    }
}
```

**Error Técnico**
```json
{
    "status": "error",
    "error": {
        "type": "processing_error",
        "message": "Unable to process transaction",
        "retryable": true
    }
}
```

#### Catálogo Mínimo de Decline Codes

| Código | Motivo | Tipo |
|--------|--------|------|
| 05 | DO_NOT_HONOR | host_decline |
| 51 | INSUFFICIENT_FUNDS | insufficient_funds |
| 54 | EXPIRED_CARD | expired_card |
| 57 | TRANSACTION_NOT_PERMITTED | card_blocked / reglas |
| 91 | ISSUER_UNAVAILABLE | timeout / host_unavailable (retryable) |

#### Reglas de Negocio TPV

- **void**: solo si está authorized y no captured
- **refund**: solo si está captured
- Soportar refund parcial (opcional) y total
- **Idempotency-Key**: obligatorio en authorize y capture
    - Si se repite la misma key para la misma operación, devolver el mismo resultado sin duplicar cargos
    - Persistir el resultado por key

---

### E) Backoffice TPV + Recibos/Documentos + Notificaciones

#### Backoffice TPV (Admin)

- **Pantalla "Órdenes"**: listar, filtrar por estado, ver detalle y líneas
- **Pantalla "Pagos/TPV Console"**: ver payments, authorize/capture/void/refund (según estado), selector de scenario para pruebas
- Mostrar request/response sanitizado del simulador

#### Recibos/Documentos

- Al pasar a paid: generar recibo con folio secuencial, fecha, cliente, items, subtotal, impuestos (si aplica), total
- Guardar como HTML persistido o PDF (elige y justifica)

#### Notificaciones

- **In-app**: tabla notifications con eventos: OrderPaid, PaymentDeclined, OrderCancelled, RefundIssued
- **Opcional**: email (mailable) pero al menos in-app + registro en bitácora

---

## Restricciones y Calidad

- ✅ No romper rutas existentes. No refactors masivos.
- ✅ Entregar en pasos pequeños y verificables.
- ✅ Todo lo nuevo debe incluir:
    - Migraciones
    - Modelos y relaciones
    - Form Requests (validación)
    - Policies/authorization
    - Seeders mínimos (roles, admin demo, escenarios de TPV si aplica)
    - Feature tests críticos

---

## Antes de Escribir Código: Entrega Requerida

1. **Supuestos explícitos**: lo que no está definido
2. **Diseño de BD**: tablas + relaciones + campos clave
3. **Plan por etapas**: checkpoints (qué debe funcionar al finalizar cada etapa)
4. **Lista de endpoints**: request/response ejemplo y pantallas admin a crear

---

## Entrega Final (Obligatorio)

### Código Propuesto
- Lista de archivos y snippets completos por cada módulo
    - Migraciones
    - Modelos
    - Controllers
    - Livewire components (si aplica)
    - Requests
    - Policies
    - Services
    - Events/Listeners

### Instrucciones para Ejecutar
- migrate, seed, storage:link, etc.

### Tests (Feature) Mínimos
- [ ] Acceso por roles al panel (RBAC)
- [ ] Checkout exitoso (authorize+capture) → Order=paid + recibo + notificación
- [ ] Cobro rechazado (host_decline/card_blocked) → estado coherente + notificación + sin recibo
- [ ] Cancelación: void si no capturado; refund si capturado
- [ ] Idempotencia: misma Idempotency-Key no duplica cargos/capturas

---

## Forma de Trabajo (Importante)

- 🎯 Si falta información, no preguntes primero: propone supuestos razonables y continúa.
- 🎯 Prioriza consistencia con **Laravel 12**, **Livewire 4**, **Flux UI** y el estilo del proyecto existente.
- 🎯 Mantén el código didáctico: comentarios breves, nombres claros, y explica decisiones técnicas al final de cada etapa.

