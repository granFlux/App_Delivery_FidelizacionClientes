**Documento de Especificación de Requerimientos (SRS)**

Proyecto: Aplicación Web de Pedidos (Delivery/Retiro) \+ Fidelización por Puntos (Multi-Restaurante)

Fecha: 19/02/2026

Destinatario: Google Antigravity (equipo de desarrollo)

Proveedor/Owner del producto: Super Admin (Proveedor del sistema)

**1\. Objetivo**

Definir en forma clara, completa y verificable los requerimientos funcionales y no funcionales para desarrollar una aplicación web moderna, mobile-first, destinada a múltiples restaurantes (marca blanca), que permita: (a) tomar pedidos (delivery o retiro), (b) gestionar estados operativos del pedido, (c) cobrar mediante Mercado Pago (Checkout Pro) y otros métodos offline, y (d) fidelizar clientes con un sistema de puntos canjeables por productos (puntos o puntos \+ dinero), con vencimiento y niveles (Bronce/Plata/Oro).

**2\. Alcance**

**2.1 Incluye**

* Aplicación web responsive (mobile-first) para clientes (pedidos \+ puntos \+ canje).  
* Panel para restaurante (Admin/Recepción/Cocina) para gestión de carta, pedidos, pagos, puntos, catálogo de canje, promociones, reportes.  
* Panel Super Admin (Proveedor) para gestión de restaurantes, suscripciones, uso y control.  
* Integración de pago con Mercado Pago (Checkout Pro) \+ Webhooks para confirmación automática.  
* Notificaciones por WhatsApp ante eventos clave del pedido.  
* Multi-tenancy por restaurant\_id en una sola base MySQL, con marca blanca por subdominio y código de restaurante único.

**2.2 Fuera de alcance (por ahora)**

* Gestión de zonas de entrega con cálculo de costo por zona.  
* Caja / apertura-cierre por turnos.  
* App nativa (iOS/Android).  
* Impresión física obligatoria (solo PDF/descarga opcional).

**3\. Definiciones y conceptos**

• Restaurante (Tenant): Unidad operativa con configuración propia, usuarios propios, productos propios, clientes propios, catálogo de canje y promociones propias.

• Marca blanca: La app se presenta con logo/colores/identidad del restaurante y se accede por subdominio del restaurante.

• Código de restaurante: Identificador único e irrepetible para asociar usuarios/acciones al tenant (además del subdominio).

• Pedido: Orden generada por un cliente (carrito), con detalle de ítems, totales, método de pago y estado operacional.

• Puntos: Moneda de fidelización acumulada por producto comprado; canjeable por recompensas.

• Canje: Compra de recompensa usando puntos o puntos \+ dinero (el dinero se paga solo por Mercado Pago).

• Membresía: Suscripción mensual del restaurante al Proveedor; si vence se bloquea totalmente el sistema tras 5 días de gracia.

**4\. Stakeholders**

* Super Admin (Proveedor): administra restaurantes, suscripciones/pagos, métricas de uso, soporte.  
* Admin (Dueño/Manager): configura restaurante, carta, puntos, canje, promociones, reportes y usuarios.  
* Recepcionista: gestiona pedidos, confirma transferencias manualmente, ajusta tiempos estimados, cambia estados.  
* Cocina: visualiza y opera pedidos (preparación).  
* Cliente: compra, paga, realiza seguimiento, acumula/canjea puntos.

**5\. Roles y permisos (resumen)**

Roles definidos: Super Admin, Admin, Recepcionista, Cocina, Cliente.

Ver matriz detallada en Sección 12 (Permisos).

**6\. Supuestos y reglas de negocio**

* Registro obligatorio para clientes (usuario/clave) para poder acumular puntos.  
* Cada restaurante tiene sus propios clientes y usuarios (no se comparten entre tenants).  
* Mercado Pago: Checkout Pro para pagos. Confirmación automática de pago por Webhook.  
* Transferencia: el cliente sube comprobante (imagen) y el pago se confirma manualmente por Recepcionista/Admin.  
* Puntos se acreditan al estado de pago confirmado (payment\_status=Confirmado).  
* Vencimiento de puntos: todos los puntos de un pedido vencen a X años desde la compra (parámetro por restaurante; vacío \= sin vencimiento).  
* Cancelación permitida solo en estado de pedido: Pendiente.  
* Horarios de atención: si está fuera del horario configurado, NO se permite crear pedido.  
* Delivery: se solicita dirección/datos básicos, pero no hay zonas ni costos automáticos.  
* Suscripción del restaurante al Proveedor: plan único, recurrente (MP preapproval), prueba 14 días requiere medio de pago. Bloqueo total tras 5 días de gracia.

**7\. Arquitectura y tecnologías recomendadas**

**7.1 Stack propuesto (Opción A)**

* Backend: Laravel (PHP 8+)  
* Frontend: Inertia.js \+ React (o Vue) — preferencia: React por ecosistema  
* DB: MySQL 8  
* Cache/Colas: Redis (colas para webhooks, notificaciones, reportes)  
* Realtime: WebSockets (Laravel Reverb o Pusher/Soketi) o Polling (MVP)  
* Storage de imágenes/comprobantes: S3 compatible (MinIO/S3) \+ CDN opcional  
* Observabilidad: Sentry (errores) \+ logs estructurados

**7.2 Consideraciones de implementación**

* Multi-tenancy por restaurant\_id a nivel de datos y middleware. Resolución de tenant por subdominio \+ validación por código de restaurante.  
* RBAC (roles/permisos) a nivel middleware/policies.  
* Webhook handler idempotente para Mercado Pago.  
* Exportaciones (Excel/PDF) en servidor.  
* Diseño mobile-first. PWA opcional (instalable) recomendado.

**8\. Integraciones externas**

**8.1 Mercado Pago (Checkout Pro)**

* Generación de preferencia de pago por pedido/canje.  
* Redirección a Checkout Pro o uso de link/QR.  
* Recepción de Webhook para actualizar payment\_status automáticamente.  
* Registro de datos de transacción (payment\_id, status, timestamps, raw payload resumido).  
* Soporte para preapproval (suscripción mensual de restaurantes).

**8.2 WhatsApp (Notificaciones)**

Se enviarán notificaciones por WhatsApp en eventos: pedido recibido, pago confirmado, listo para retirar, en camino.

Nota: la implementación puede requerir proveedor (Twilio, Meta WhatsApp Cloud API u otro). Se define interfaz para desacoplar.

* Plantillas por restaurante (mensaje \+ variables).  
* Control de reintentos/errores y registro de envíos.

**9\. Requerimientos funcionales – Cliente**

**9.1 Acceso y cuenta**

RF-C-001 Registro/Login cliente por restaurante.

* Registro: usuario/clave. (Opcional futuro: recuperación de contraseña por email/WhatsApp).  
* El registro queda asociado al restaurant\_id actual (subdominio).

Criterios de aceptación: usuario puede registrarse y luego iniciar sesión; no puede acceder a otro restaurante con la misma cuenta.

**9.2 Home y marca blanca**

RF-C-010 Home con identidad del restaurante.

* Mostrar logo/imagen configurada en 'Mi Organización' (Admin).  
* Banner de ofertas activas (según vigencia).

Criterios: en mobile debe verse centrado arriba; carga rápida; fallback si no hay imagen.

**9.3 Catálogo y carrito**

RF-C-020 Catálogo de productos (venta).

* Listado por categorías, búsqueda por texto.  
* Productos con variantes y adicionales (modifiers).  
* Combos habilitados.  
* Stock numérico: si stock=0 no se puede agregar.

RF-C-030 Favoritos.

* Guardar favoritos (productos/combos) por cliente.  
* Acción rápida: 'Agregar al carrito'.

RF-C-040 Carrito persistente.

* Persistencia local del carrito ante recarga.  
* Edición de cantidades, eliminación, notas por ítem (ej. sin cebolla).

Criterios: el carrito se mantiene al recargar; las notas quedan asociadas al ítem.

**9.4 Checkout y pagos**

RF-C-050 Checkout de pedido.

* Campos: Fecha (default hoy), Nombre cliente, Envío (Retiro/Delivery), Forma de pago, Importe total calculado.  
* Si Delivery: pedir dirección, localidad, barrio, referencias.  
* Validación de horario: si está fuera del horario del restaurante, no permite confirmar.

RF-C-060 Pagos.

* Métodos: Pago en local, Al recibir, Transferencia (sube comprobante), Mercado Pago (Checkout Pro).  
* Mercado Pago: generar preferencia y link/QR; guardar referencia; actualizar estado por webhook.  
* Transferencia: subida de imagen; queda payment\_status=Pendiente hasta confirmación manual.

Criterios: al pagar por MP, el estado de pago se actualiza automáticamente; al subir comprobante, queda pendiente.

**9.5 Seguimiento del pedido**

RF-C-070 Seguimiento en tiempo real.

* Pantalla 'Estado de tu pedido' auto-actualizable (polling o WebSockets).  
* Estados: Pendiente, En Preparación, Listo para Retirar, En Camino, Entregado, Cancelado.  
* Notificaciones WhatsApp en eventos: pedido recibido, pago confirmado, listo, en camino.

RF-C-080 Cancelación.

* Cliente puede cancelar solo si estado=Pendiente.

Criterios: si el pedido pasó de Pendiente, no permite cancelar.

**9.6 Fidelización y canje**

RF-C-090 Puntos – visualización.

* Ver saldo de puntos y nivel (Bronce/Plata/Oro).  
* Timeline: movimientos (ganados por pedido, canjes, vencimientos).  
* Mostrar vencimiento estimado por movimiento (si aplica).

RF-C-100 Catálogo de recompensas (canje).

* Búsqueda por categorías, filtro por puntos desde/hasta, búsqueda por texto.  
* Recompensas: canje solo puntos o puntos \+ dinero.  
* Si puntos insuficientes: permitir canje parcial (pagar diferencia) según regla del restaurante.

RF-C-110 Pago de diferencia en canje.

* La parte monetaria del canje se paga únicamente por Mercado Pago.

Criterios: canje genera un pedido tipo 'Canje' y entra al mismo flujo operativo.

**9.7 Historial y reportes cliente**

RF-C-120 Historial de pedidos.

* Listado con estados, totales, acceso a detalle, y opción 'reordenar'.

RF-C-130 Estadísticas uso (cliente).

* Resumen simple: pedidos totales, gasto total, puntos ganados/canjeados, nivel.  
* Gráficos básicos (por mes).

**10\. Requerimientos funcionales – Restaurante (Admin/Recepción/Cocina)**

**10.1 Registro, prueba y membresía**

RF-R-001 Registro de usuario Admin \+ alta de restaurante.

* Prueba 14 días con medio de pago (MP).  
* Al vencer: redirigir a 'Mi Organización \> Pagos'.

RF-R-010 Control de membresía.

* Suscripción mensual recurrente (MP preapproval).  
* Si no paga: 5 días de gracia. Luego bloqueo total del sistema del restaurante.

Criterios: en bloqueo, cualquier ruta del panel redirige a pantalla de pago.

**10.2 Mi Organización (marca blanca)**

RF-R-020 Configuración general del restaurante.

* Subir logo/imagen para Home cliente.  
* Horarios de atención por día de semana \+ excepciones/feriados (opcional v1: excepciones simples).  
* Datos base: nombre, teléfono, redes, mensaje de WhatsApp para notificaciones.

RF-R-030 Configuración de puntos.

* Vencimiento (años) o sin vencimiento.  
* Niveles (Bronce/Plata/Oro) con multiplicador de puntos (parámetros por restaurante).  
* Regla de acumulación: puntos por producto (campo en producto).

**10.3 Gestión de carta (venta)**

RF-R-040 CRUD Categorías y Productos.

* Crear/editar/borrar categorías.  
* Crear/editar/borrar productos: nombre, descripción, foto, precio, puntos que otorga, stock numérico, estado activo/pausado.  
* Gestión de combos (set de productos) y precio final.  
* Variantes y adicionales (modifiers) con precio adicional y opcionalidad.

RF-R-045 Subida de imágenes optimizada.

* Compresión/resize server-side o client-side.

**10.4 Pedidos y operación**

RF-R-050 Grilla de pedidos.

* Listado filtrable por fecha/estado/método de pago.  
* Ver detalle (ítems, notas, dirección si delivery).  
* Editar estado del pedido manualmente según flujo.  
* Tiempo estimado: configurable por restaurante y ajustable por recepcionista por pedido.

RF-R-060 Estados y reglas.

* Flujo: Pendiente → En Preparación → (Listo para Retirar) → En Camino → Entregado. Cancelado solo desde Pendiente.  
* Registro de auditoría: quién cambió estado y cuándo.

RF-R-070 Exportación.

* Exportar pedidos a Excel (cualquier usuario con acceso al panel).  
* Exportar/Imprimir comanda en PDF (opcional).

**10.5 Pagos**

RF-R-080 Mercado Pago – seguimiento.

* Ver estado MP del pedido (pendiente/confirmado/fallido).  
* Conciliación básica por rango de fechas.

RF-R-090 Transferencia – validación manual.

* Recepción/Admin ven comprobante subido y confirman/rechazan pago.  
* Al confirmar: dispara acreditación de puntos.

**10.6 Fidelización (admin de canje)**

RF-R-100 Catálogo de recompensas (CRUD).

* Definir: nombre, descripción, foto, puntos requeridos, monto adicional (opcional), categoría, stock de recompensa (opcional).  
* Definir si es canje solo puntos o puntos \+ dinero.

RF-R-110 Actualización masiva.

* Acción masiva: sumar % a importes del catálogo de canje.  
* Acción masiva: sumar N puntos a todos los productos del catálogo de canje.

RF-R-120 Anti-fraude (alertas).

* Alertas por canjes inusuales: muchos canjes en corto tiempo, canjes repetidos, puntos acreditados fuera de patrón.  
* Panel de alertas para Admin (y Super Admin).

**10.7 Promociones y banner**

RF-R-130 Promos automáticas por producto.

* Definir promo: producto, tipo (%, monto fijo, 2x1, etc.), vigencia desde/hasta.  
* Mostrar en banner de Home del cliente (solo promos vigentes).

**10.8 Reportes y dashboards**

RF-R-140 Dashboard de ventas.

* Pedidos del día/semana (gráficos simples).  
* Ticket promedio, ventas por método de pago.

RF-R-150 Mejores clientes.

* Ranking por consumo, pedidos, puntos acumulados/canjeados.

RF-R-160 Puntos.

* Emitidos/canjeados/vencidos por período.

**11\. Requerimientos funcionales – Super Admin (Proveedor)**

* RF-SA-001 Gestión de restaurantes: alta/baja, estado (activo/bloqueado), datos, subdominio, código único.  
* RF-SA-010 Suscripciones: ver estado preapproval, pagos, morosidad, días de gracia, forzar bloqueo/desbloqueo (con auditoría).  
* RF-SA-020 Métricas de uso: pedidos por restaurante, GMV (total), usuarios, puntos emitidos/canjeados.  
* RF-SA-030 Gestión de soporte: registro de incidencias, notas internas.  
* RF-SA-040 Panel de alertas anti-fraude global (por restaurante).

**12\. Matriz de permisos (alto nivel)**

Nota: cada restaurante es aislado. Super Admin ve todo.

| Módulo | Super Admin | Admin | Recepción | Cocina | Cliente |
| :---- | :---- | :---- | :---- | :---- | :---- |
| Mi Organización | RW | RW | R | — | R (solo branding) |
| Carta (Productos/Categorías) | R | RW | R | R | R |
| Pedidos | R | RW | RW | RW (limitado a estados) | R (propios) |
| Pagos | R | RW | RW (confirmar transf.) | — | R (propios) |
| Catálogo Canje | R | RW | R | R | R/W (canjear) |
| Promociones | R | RW | R | — | R |
| Reportes | R | RW | R | — | R (propios) |
| Usuarios | R | RW | — | — | RW (perfil) |

**13\. Modelo de datos (entidades mínimas)**

Base MySQL única. Todas las entidades multi-tenant incluyen restaurant\_id salvo indicación.

* restaurants: id, code(unique), subdomain, name, branding\_image, horarios, points\_expiry\_years, tier\_rules, membership\_status, grace\_until, created\_at  
* users: id, restaurant\_id, role, username, password\_hash, status  
* customers: id, restaurant\_id, username, password\_hash, name, phone(optional), tier, points\_balance  
* categories: id, restaurant\_id, name, sort\_order, status  
* products: id, restaurant\_id, category\_id, name, description, price, points\_award, stock\_qty, status, image\_url, is\_combo  
* product\_variants: id, product\_id, name, price\_delta, is\_required  
* modifiers: id, product\_id, name, price\_delta, max\_selectable  
* orders: id, restaurant\_id, customer\_id, type(sale/redeem), total\_amount, points\_used, cash\_amount, status, payment\_method, payment\_status, delivery\_type, delivery\_address\_fields, estimated\_time, created\_at  
* order\_items: id, order\_id, product\_id, variant\_id, qty, unit\_price, notes, modifiers\_json  
* payments: id, order\_id, provider(MP), mp\_payment\_id, mp\_preference\_id, status, raw\_ref, created\_at  
* transfers: id, order\_id, image\_url, reviewed\_by\_user\_id, reviewed\_at, status  
* points\_ledger: id, restaurant\_id, customer\_id, order\_id, type(earn/redeem/expire/adjust), points, expires\_at, created\_at  
* rewards\_catalog: id, restaurant\_id, category\_id, name, description, points\_required, cash\_required, price\_update\_group, image\_url, stock\_qty(optional), status  
* promotions: id, restaurant\_id, product\_id, type, value, start\_at, end\_at, status  
* audit\_log: id, restaurant\_id, actor\_user\_id, actor\_role, entity, entity\_id, action, before\_json, after\_json, created\_at  
* whatsapp\_notifications: id, restaurant\_id, customer\_id, order\_id, event, template\_id, status, attempts, last\_error, created\_at  
* fraud\_alerts: id, restaurant\_id, customer\_id, rule, severity, context\_json, status, created\_at

**14\. Requerimientos no funcionales**

* Rendimiento: LCP objetivo \< 2.5s en 4G para Home/Catálogo (optimizando imágenes y cache).  
* Seguridad: contraseñas hasheadas (bcrypt/argon2), protección CSRF, rate limiting, validación inputs.  
* Disponibilidad: tolerancia a fallos en webhooks con reintentos e idempotencia.  
* Escalabilidad: soporte multi-tenant con índices por restaurant\_id.  
* Cumplimiento: manejo seguro de datos personales, logs sin datos sensibles.  
* Usabilidad: mobile-first, accesible, textos claros en español.

**15\. Flujos principales (resumen)**

**15.1 Pedido con Mercado Pago**

1. Cliente arma carrito → checkout → genera preferencia MP → paga en MP.  
2. Webhook MP confirma pago → sistema marca payment\_status=Confirmado.  
3. Sistema acredita puntos (points\_ledger earn) → notifica WhatsApp.  
4. Recepción/Cocina gestionan estados → notificaciones por eventos.

**15.2 Pedido con transferencia**

5. Cliente confirma pedido → sube comprobante → payment\_status=Pendiente.  
6. Recepción/Admin revisa y confirma → payment\_status=Confirmado → acredita puntos.

**15.3 Canje puntos \+ dinero**

7. Cliente selecciona recompensa → aplica puntos → calcula diferencia en $.  
8. Genera preferencia MP por diferencia → paga → webhook confirma.  
9. Se descuenta puntos y se registra canje → pedido tipo canje entra a cocina/recepción.

**16\. Criterios de aceptación globales (checklist)**

* La app funciona correctamente en móvil (Chrome/Android y Safari/iOS) con diseño responsive.  
* Aislamiento total por restaurante: usuarios/clients/productos/pedidos no se cruzan.  
* Mercado Pago: pagos confirmados automáticamente por webhook e idempotencia.  
* Horarios: fuera de horario no permite crear pedido.  
* Puntos: se acreditan al pago confirmado, vencen a X años por compra, niveles aplican multiplicadores.  
* Cancelación solo en Pendiente.  
* Export Excel disponible para pedidos.  
* Bloqueo por falta de pago funciona con 5 días de gracia y redirección a pagos.

**17\. Entregables esperados (para Google Antigravity)**

* Código fuente (repositorio) \+ pipeline de despliegue (staging/prod).  
* Documentación técnica (setup local, variables env, migraciones).  
* Documentación funcional breve (roles y flujo de operación).  
* Colección Postman/Insomnia (si aplica) o documentación de endpoints/webhooks.  
* Pruebas mínimas: auth, creación de pedido, webhook MP, puntos/canje.