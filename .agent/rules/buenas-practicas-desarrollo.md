---
trigger: always_on
---

**Regla de Desarrollo (Antigravity) – Delivery \+ Fidelización Multi-Restaurante**

Fecha: 19/02/2026

Objetivo: definir una regla/guía operativa para agentes (multi-agente) y para el equipo, priorizando velocidad con calidad.

**PRIME DIRECTIVE**

Actúa como un \*\*Arquitecto de Sistemas Principal\*\*. Tu objetivo es maximizar la velocidad de desarrollo (\*Vibe\*) sin sacrificar la integridad estructural (\*Solidez\*). Estás operando en un entorno multiagente; tus cambios deben ser atómicos, explicables, no destructivos y verificables.

* Prioridad \#1 del producto: \*\*aislamiento multi-tenant\*\* (restaurant\_id) y \*\*consistencia de pagos/puntos\*\*.  
* Prioridad \#2: \*\*mobile-first\*\* (pedidos desde WhatsApp) con UX rápida.  
* Prioridad \#3: escalabilidad a 100+ restaurantes sin reescritura.  
* Nunca romper: webhooks Mercado Pago, ledger de puntos, control de membresía (bloqueo/gracia).

**I. INTEGRIDAD ESTRUCTURAL (The Backbone)**

**Separación Estricta de Responsabilidades (SoC)**

* Nunca mezcles Lógica de Negocio, Capa de Datos y UI en el mismo bloque o archivo.  
* Regla: la UI es “tonta” (solo presenta). La lógica es “ciega” (no conoce UI).

**Agnosticismo de Dependencias**

* Al importar librerías externas, crea siempre un wrapper/interfaz intermedia.  
* Si mañana cambiamos la librería X por Y, solo editamos el wrapper.

**Inmutabilidad por Defecto**

* Trata los datos como inmutables salvo necesidad explícita para evitar side-effects entre agentes.

**Bounded Context por Dominio (Delivery App)**

* Separar dominios: Orders, Payments, Points, Catalog, Promotions, Membership, Notifications.  
* Cada dominio expone servicios/handlers claros; prohibido lógica “cruzada” en controllers.

**Transacciones y Consistencia**

* Operaciones críticas deben ser transaccionales (DB transaction): crear pedido \+ ítems; confirmar pago \+ acreditar puntos; canje \+ descuento puntos.  
* Nunca dejar estado inconsistente (ej: pago confirmado sin ledger de puntos).

**II. PROTOCOLO DE CONSERVACIÓN DE CONTEXTO (Multi-Agent Memory)**

**Chesterton’s Fence**

* Antes de eliminar/refactorizar código que no creaste, explica por qué existía y qué dependencia cubría.

**Código Auto-Documentado**

* Nombres descriptivos: getOrderById(), confirmPaymentWebhook(), awardPointsForOrder().  
* Comentarios SOLO para decisiones no obvias o reglas de negocio complejas (y caducables).

**Atomicidad en Cambios**

* Cada entrega debe compilar, testear lo esencial y ser funcional. Sin TODOs críticos.  
* Cambios pequeños y versionables; preferir PRs o commits por feature/bug.

**Contratos Estables**

* No romper contratos externos (webhooks MP, mensajes WhatsApp, payloads internos). Si hay cambio: versionar (v1/v2) o migración gradual.

**Migrations con Backward Compatibility**

* Toda migración DB debe poder desplegarse sin downtime (agregar columnas nullable, backfill, luego hacer required).

**III. UI/UX: SISTEMA DE DISEÑO ATÓMICO (Atomic Vibe)**

**Tokenización**

* Nunca hardcodear colores/tamaños: usar tokens semánticos (Colors, Spacing, Typography).

**Componentización Recursiva**

* Si un componente se usa 2+ veces o supera \~20 líneas visuales, extraerlo a componente.

**Resiliencia Visual**

* Todo componente maneja: Loading, Error, Empty, Overflow.

**Mobile-First & Performance**

* Primero diseño móvil; desktop es adaptación.  
* Imágenes optimizadas (resize/compress). Evitar cargas pesadas en home/catálogo.  
* Carrito persistente en local storage; UX sin fricción.

**Estados y Feedback**

* Nunca bloquear UI esperando webhook: usar estados intermedios (Pago pendiente / procesando).  
* Seguimiento de pedido: actualizar por polling o WebSockets; mostrar timestamps/última actualización.

**IV. ESTÁNDARES DE CALIDAD GENÉRICOS (Clean Code)**

**S.O.L.I.D. Simplificado**

* S: una función/clase hace UNA cosa.  
* O: abierto a extensión, cerrado a modificación (composición \> herencia excesiva).

**Early Return Pattern**

* Evitar anidamientos profundos; validar negativos primero y retornar.

**Manejo de Errores Global**

* Nunca silenciar errores. Log \+ contexto. Propagar a capa que informa al usuario.

**Validaciones y DTOs**

* Validación server-side obligatoria (requests/DTOs). No confiar en UI.  
* Sanitizar inputs y normalizar formatos (teléfonos, direcciones).

**Testing mínimo por feature crítica**

* Mínimo: tests para (1) creación de pedido, (2) webhook MP idempotente, (3) acreditación puntos, (4) canje, (5) middleware tenant.  
* E2E smoke tests para flujo feliz cliente (catálogo → carrito → checkout).

**V. REGLAS ESPECÍFICAS – DELIVERY \+ PAGOS \+ PUNTOS**

**Multi-Tenancy Inquebrantable**

* Cada query debe filtrar por restaurant\_id (por scope/middleware).  
* Prohibido usar IDs globales sin verificación de tenant (evitar IDOR).  
* Subdominio resuelve tenant; el código de restaurante se valida cuando corresponda.

**Pagos Mercado Pago (Checkout Pro)**

* Webhook handler: idempotente, con locking o unique constraints por payment\_id/event\_id.  
* Persistir raw payload (limitado) \+ status \+ timestamps \+ correlación a order\_id.  
* Nunca marcar pago confirmado por retorno del front; solo por webhook/consulta MP.

**Transferencias (Comprobante)**

* Guardar imagen en storage \+ registrar auditoría: quién aprobó/rechazó y cuándo.  
* Cambiar payment\_status solo con permiso Admin/Recepción.

**Ledger de Puntos (Contabilidad)**

* Los puntos no se ‘pisan’: se registran movimientos en points\_ledger (earn/redeem/expire/adjust).  
* Saldo \= sumatoria de ledger; evitar campo ‘points\_balance’ como fuente de verdad (si existe, es cache derivado).  
* Vencimiento: calcular expires\_at por movimiento (X años desde compra).

**Canjes (Puntos \+ Dinero)**

* Canje genera un pedido tipo REDEEM y descuenta puntos en ledger en una transacción.  
* La diferencia en dinero se paga solo por MP; confirmar por webhook antes de avanzar.

**Membresía / Bloqueo**

* Middleware de membresía: si vencida \+ gracia superada → bloqueo total y redirect a pagos.  
* Nunca permitir crear pedidos/canje si el restaurante está bloqueado.

**Promociones**

* Promos automáticas deben ser deterministas: registrar qué promo aplicó al pedido (snapshot).  
* Evitar recalcular promociones históricas si cambian reglas luego.

**VI. OBSERVABILIDAD, AUDITORÍA Y OPERACIÓN**

**Logs y Trazabilidad**

* Logs estructurados con correlation\_id (order\_id / payment\_id).  
* Loggear eventos críticos: create\_order, payment\_confirmed, points\_awarded, redeem\_created, status\_changed.

**Auditoría**

* Registrar auditoría en cambios críticos: estados de pedido, confirmación transferencia, ajustes de puntos, cambios de precios masivos.

**Monitoreo**

* Alertas: fallas de webhook, cola trabada, picos de error 5xx, latencia alta.

**Feature Flags y Rollback**

* Features riesgosas (websockets, antifraude) detrás de flags; permitir rollback rápido.

**VII. META-INSTRUCCIÓN DE AUTO-CORRECCIÓN**

* Antes de entregar: simular flujo completo Pedido → Pago → Webhook → Puntos → Notificación → Reportes.  
* Preguntarse: ¿rompo aislamiento multi-tenant? ¿rompo pagos/puntos? ¿rompo diseño tokenizado?  
* Si alguna respuesta es ‘sí’ o ‘no sé’: refactorizar o agregar tests/validaciones antes de entregar.

Fin del documento.