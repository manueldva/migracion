## 🎯 Visión del Producto

Desarrollar un **sistema SaaS multi-tenant** moderno de gestión integral para talleres de reparación de equipos informáticos que permita:
- **Modelo de alquiler**: Múltiples empresas usando el mismo sistema con datos aislados
- Gestionar el ciclo completo de reparaciones (recepción → diagnóstico → reparación → entrega)
- Administrar ventas de productos y control de inventario
- Generar facturación interna (sin integración AFIP por el momento)
- Gestionar caja y pagos
- Generar reportes y estadísticas de negocio
- Notificar automáticamente a clientes
- Proporcionar una experiencia de usuario moderna y eficiente
- **Super usuario**: Administrador de plataforma que gestiona empresas/tenants

---

## 👥 Usuarios del Sistema

### 0. Super Administrador de Plataforma (NUEVO)
- Acceso total a la plataforma SaaS
- Gestión de empresas/tenants
- Gestión de planes de suscripción
- Activación/desactivación de empresas
- Reportes globales de uso
- Configuración de la plataforma

### 1. Super Administrador (de Empresa)
- Acceso total al sistema de su empresa
- Gestión de usuarios y permisos de su empresa
- Configuración del sistema de su empresa
- Acceso a todos los módulos de su empresa

### 2. Administrador (de Empresa)
- Gestión completa de operaciones de su empresa
- Acceso a reportes financieros de su empresa
- Gestión de clientes, recepciones, entregas de su empresa
- Configuración de catálogos de su empresa

### 3. Técnico
- Gestión de recepciones y entregas
- Actualización de estados de reparación
- Generación de órdenes de trabajo
- Consulta de reportes propios

### 4. Vendedor
- Gestión de ventas de productos
- Gestión de clientes
- Consulta de inventario
- Generación de facturas

### 5. Recepcionista
- Creación de recepciones
- Gestión de clientes
- Consulta de estados
- Generación de comprobantes

---

## 📋 Módulos del Sistema

### Módulo 1: Gestión de Clientes

#### Funcionalidades
1. **CRUD de Clientes**
   - Crear cliente con datos completos
   - Editar información de cliente
   - Eliminar cliente (con validación de dependencias)
   - Búsqueda avanzada (nombre, teléfono, email, dirección)
   - Filtros múltiples

2. **Información del Cliente**
   - Nombre completo
   - DNI/CUIT
   - Dirección completa
   - Teléfono celular (requerido)
   - Teléfono fijo (opcional)
   - Email (opcional)
   - Fuente de publicidad (¿Cómo nos conoció?)
   - Fecha de registro

3. **Historial del Cliente**
   - Listado de todas las recepciones
   - Listado de todas las compras
   - Total gastado
   - Última visita
   - Estado de cuenta

4. **Exportación**
   - Exportar listado a Excel
   - Exportar historial de cliente a PDF

#### Validaciones
- Nombre: requerido, máximo 128 caracteres
- Teléfono celular: requerido, formato válido
- Email: formato válido si se proporciona
- DNI/CUIT: único en el sistema

#### Interfaz
- Listado con paginación (10, 25, 50, 100 items)
- Búsqueda en tiempo real
- Filtros colapsables
- Vista de tarjetas o tabla
- Acciones rápidas (editar, ver, eliminar)

---

### Módulo 2: Gestión de Recepciones

#### Funcionalidades
1. **Crear Recepción**
   - Seleccionar/crear cliente
   - Seleccionar tipo de equipo
   - Descripción del problema (texto largo)
   - Motivo de ingreso
   - Presupuesto estimado
   - Accesorios incluidos (checkboxes)
   - Modelo del equipo
   - IMEI/Serial
   - Código de desbloqueo
   - Estado de batería
   - Incluye cargador (sí/no)
   - Enciende (sí/no)
   - Foto del equipo (opcional)
   - Fuente de publicidad
   - Asignación de técnico (opcional)

2. **Estados de Recepción**
   - **En Espera** (waiting): Recién ingresado
   - **En Diagnóstico** (in_diagnosis): Técnico revisando
   - **Pendiente de Aprobación** (pending_approval): Esperando aprobación de presupuesto
   - **Aprobado** (approved): Cliente aprobó presupuesto
   - **En Reparación** (in_repair): Reparando
   - **Reparado** (repaired): Listo para entregar
   - **Entregado** (delivered): Entregado al cliente
   - **Cancelado** (cancelled): Cancelado

3. **Gestión de Estados**
   - Cambio de estado con comentarios
   - Historial de cambios de estado
   - Notificación automática al cliente en cada cambio
   - Línea de tiempo visual

4. **Búsqueda y Filtros**
   - Por número de recepción
   - Por nombre de cliente
   - Por estado
   - Por rango de fechas
   - Por tipo de equipo
   - Por técnico asignado

5. **Documentos**
   - Comprobante de recepción (PDF)
   - Orden de trabajo (PDF)
   - Presupuesto (PDF)

#### Validaciones
- Cliente: requerido
- Tipo de equipo: requerido
- Descripción: requerida, máximo 512 caracteres
- Motivo: requerido
- Presupuesto: numérico, mayor a 0
- Foto: JPG, JPEG, PNG, máximo 5MB

#### Interfaz
- Formulario de múltiples pasos (wizard)
- Vista de kanban por estados
- Vista de lista con filtros
- Timeline de estados
- Indicadores visuales de urgencia
- Acciones rápidas por estado

---

### Módulo 3: Gestión de Entregas

#### Funcionalidades
1. **Crear Entrega**
   - Seleccionar recepción (solo en estado "Reparado")
   - Fecha de entrega
   - Trabajo realizado (descripción detallada)
   - Precio del servicio
   - Costo de repuestos/materiales
   - Observaciones de costo
   - ¿Se reparó? (Sí/No)
   - Condición de entrega
   - Descuentos aplicados
   - Método de pago
   - Monto pagado

2. **Cálculos Automáticos**
   - Total = Precio del servicio + Costo de repuestos - Descuento
   - Ganancia = Precio del servicio - Costo de repuestos
   - Saldo pendiente = Total - Monto pagado

3. **Documentos**
   - Comprobante de entrega (PDF)
   - Garantía de reparación (PDF)
   - Factura (si aplica)

4. **Búsqueda y Filtros**
   - Por número de recepción
   - Por nombre de cliente
   - Por rango de fechas
   - Por estado de pago
   - Por técnico

#### Validaciones
- Recepción: requerida, debe estar en estado "Reparado"
- Fecha de entrega: requerida, no puede ser futura
- Trabajo realizado: requerido
- Precio del servicio: requerido, numérico, mayor o igual a 0
- Costo de repuestos: numérico, mayor o igual a 0

#### Reglas de Negocio
- Solo puede existir una entrega por recepción
- Al crear entrega, la recepción pasa a estado "Entregado"
- Si se elimina entrega, la recepción vuelve a "Reparado"
- Si hay saldo pendiente, se marca como "Pago Parcial"

---

### Módulo 4: Gestión de Productos

#### Funcionalidades
1. **CRUD de Productos**
   - Crear producto
   - Editar producto
   - Eliminar producto (con validación)
   - Búsqueda por descripción
   - Filtro por categoría

2. **Información del Producto**
   - Código/SKU (único)
   - Descripción
   - Categoría
   - Precio de venta 1 (público)
   - Precio de venta 2 (mayorista)
   - Precio de costo
   - Stock actual
   - Stock mínimo
   - Proveedor
   - Imagen del producto

3. **Control de Stock**
   - Ajuste manual de stock
   - Movimientos de stock (entradas/salidas)
   - Historial de movimientos
   - Alertas de stock bajo
   - Inventario físico

4. **Historial de Precios**
   - Registro de cambios de precio
   - Fecha de cambio
   - Usuario que realizó el cambio

#### Validaciones
- Código: único, requerido
- Descripción: requerida
- Precio de venta: mayor que precio de costo
- Stock: numérico, mayor o igual a 0

#### Interfaz
- Vista de cuadrícula con imágenes
- Vista de tabla
- Indicadores de stock bajo
- Acciones rápidas

---

### Módulo 5: Ventas (NUEVO)

#### Funcionalidades
1. **Punto de Venta**
   - Búsqueda rápida de productos
   - Agregar productos al carrito
   - Modificar cantidad
   - Aplicar descuentos (por ítem o total)
   - Seleccionar cliente (opcional)
   - Seleccionar método de pago
   - Procesar venta

2. **Información de Venta**
   - Número de venta
   - Fecha y hora
   - Cliente (opcional)
   - Vendedor
   - Ítems vendidos
   - Subtotal
   - Descuentos
   - Total
   - Método de pago
   - Estado de pago

3. **Búsqueda y Filtros**
   - Por número de venta
   - Por cliente
   - Por rango de fechas
   - Por vendedor
   - Por método de pago

4. **Documentos**
   - Ticket de venta
   - Factura (si aplica)

#### Validaciones
- Al menos un producto en el carrito
- Stock suficiente para cada producto
- Total mayor a 0

#### Reglas de Negocio
- Al procesar venta, se descuenta stock automáticamente
- Si se cancela venta, se devuelve stock
- Si se genera factura, se vincula a la venta

---

### Módulo 6: Facturación Interna (NUEVO)

> [!IMPORTANT]
> **Sistema de facturación INTERNA solamente**. Sin integración con AFIP por el momento. Las facturas son para uso interno y entrega al cliente, no tienen validez fiscal oficial.

#### Funcionalidades
1. **Generar Factura Interna**
   - Desde venta de producto
   - Desde entrega de reparación
   - Factura manual

2. **Tipos de Factura** (Formato interno)
   - Factura tipo A (para clientes con CUIT)
   - Factura tipo B (para consumidores finales)
   - Factura tipo C (simplificada)
   - Comprobante interno (sin validez fiscal)

3. **Numeración Interna**
   - Numeración correlativa por empresa (tenant)
   - Numeración por tipo de factura
   - Prefijo personalizable por empresa
   - Control de duplicados

4. **Información de Factura**
   - Tipo y número de factura
   - Fecha de emisión
   - Cliente (nombre, DNI/CUIT, dirección)
   - Ítems facturados
   - Subtotal
   - IVA (21%, 10.5%, 0%) - solo informativo
   - Total
   - Condición de venta
   - Método de pago
   - Observaciones

5. **Búsqueda y Filtros**
   - Por número de factura
   - Por cliente
   - Por rango de fechas
   - Por tipo de factura
   - Por estado (pendiente, pagada, anulada)

6. **Documentos**
   - Factura interna (PDF)
   - Comprobante de pago
   - Reporte de facturación

#### Validaciones
- Datos del cliente completos
- Ítems con precios válidos
- Total mayor a 0
- Numeración única

#### Reglas de Negocio
- Numeración correlativa automática
- No se pueden eliminar facturas, solo anular
- Al anular factura, se registra motivo
- Factura anulada no afecta numeración
- IVA es solo informativo (no fiscal)

#### Nota sobre Integración AFIP
**Fase futura**: La integración con AFIP para facturación electrónica oficial se implementará en una fase posterior cuando la empresa lo requiera. El sistema está diseñado para facilitar esta integración sin cambios mayores en la estructura.

---

### Módulo 7: Caja (NUEVO)

#### Funcionalidades
1. **Apertura de Caja**
   - Fecha y hora de apertura
   - Usuario responsable
   - Monto inicial

2. **Movimientos de Caja**
   - Ingresos (ventas, pagos de reparaciones)
   - Egresos (compras, gastos)
   - Tipo de movimiento
   - Método de pago
   - Concepto
   - Monto

3. **Cierre de Caja**
   - Fecha y hora de cierre
   - Monto esperado (calculado)
   - Monto real (contado físicamente)
   - Diferencia
   - Observaciones
   - Detalle por método de pago

4. **Búsqueda y Filtros**
   - Por fecha
   - Por usuario
   - Por tipo de movimiento
   - Por método de pago

5. **Documentos**
   - Reporte de cierre de caja (PDF)
   - Arqueo de caja

#### Validaciones
- Solo una caja abierta por usuario
- Monto inicial mayor o igual a 0
- Cierre requiere monto real

#### Reglas de Negocio
- No se pueden procesar ventas sin caja abierta
- Al cerrar caja, se registra diferencia
- Diferencia mayor a $X requiere justificación

---

### Módulo 8: Reportes y Estadísticas

#### Reportes Disponibles

1. **Reporte de Equipos Reparados**
   - Filtro por rango de fechas
   - Filtro por técnico
   - Filtro por tipo de equipo
   - Datos: ID, Cliente, Fecha, ¿Reparado?, Precio, Costo, Ganancia
   - Totales y promedios
   - Exportar a PDF/Excel

2. **Reporte de Ventas**
   - Filtro por rango de fechas
   - Filtro por vendedor
   - Filtro por categoría de producto
   - Datos: Número, Fecha, Cliente, Total, Método de pago
   - Totales por método de pago
   - Gráfico de ventas diarias
   - Exportar a PDF/Excel

3. **Reporte de Ingresos y Egresos**
   - Filtro por rango de fechas
   - Comparación de ingresos vs egresos
   - Ganancia neta
   - Gráfico de evolución
   - Exportar a PDF/Excel

4. **Reporte de Efectividad Publicitaria**
   - Filtro por rango de fechas
   - Clientes nuevos por fuente
   - Gráfico de torta
   - ROI por fuente (si se registran costos)
   - Exportar a PDF/Excel

5. **Reporte de Clientes**
   - Clientes más frecuentes
   - Clientes con mayor gasto
   - Clientes inactivos
   - Exportar a PDF/Excel

6. **Reporte de Inventario**
   - Stock actual por producto
   - Productos con stock bajo
   - Valor del inventario
   - Movimientos de stock
   - Exportar a PDF/Excel

7. **Reporte de Rentabilidad por Técnico**
   - Filtro por rango de fechas
   - Reparaciones por técnico
   - Ingresos por técnico
   - Tiempo promedio de reparación
   - Exportar a PDF/Excel

---

### Módulo 9: Dashboard

#### Widgets del Dashboard

1. **Resumen de Recepciones**
   - Total de recepciones del mes
   - Por estado (con colores)
   - Comparación con mes anterior

2. **Resumen de Ingresos**
   - Ingresos del día
   - Ingresos del mes
   - Comparación con mes anterior
   - Gráfico de evolución

3. **Resumen de Ventas**
   - Ventas del día
   - Ventas del mes
   - Productos más vendidos (top 5)

4. **Equipos Pendientes**
   - Equipos listos para entregar
   - Equipos en reparación
   - Equipos en diagnóstico

5. **Alertas**
   - Stock bajo de productos
   - Recepciones con más de X días
   - Pagos pendientes
   - Cajas sin cerrar

6. **Gráficos**
   - Ingresos últimos 6 meses (línea)
   - Recepciones últimos 6 meses (barras)
   - Distribución de estados (torta)
   - Ventas por categoría (barras)

#### Personalización
- Widgets configurables por usuario
- Orden de widgets personalizable
- Filtros de fecha

---

### Módulo 10: Configuración

#### Configuración General
- Nombre de la empresa
- Logo
- Datos fiscales (CUIT, Ingresos Brutos, etc.)
- Dirección
- Teléfonos
- Email
- Redes sociales
- Horarios de atención

#### Configuración de Facturación Interna
- Prefijo de numeración (por tipo de factura)
- Próximo número de factura
- Tipos de factura habilitados
- Textos legales personalizados
- Pie de factura
- Términos y condiciones

#### Configuración de Notificaciones
- Habilitar/deshabilitar notificaciones
- Plantillas de mensajes
- Configuración de email (SMTP)
- Configuración de WhatsApp (API)

#### Gestión de Catálogos
- Tipos de equipos
- Motivos de ingreso
- Fuentes de publicidad
- Categorías de productos
- Métodos de pago

#### Gestión de Usuarios
- Crear/editar usuarios
- Asignar roles
- Permisos personalizados
- Historial de accesos

#### Gestión de Roles
- Crear/editar roles
- Asignar permisos
- Roles predefinidos:
  - Super Admin
  - Admin
  - Técnico
  - Vendedor
  - Recepcionista

---

## 🔔 Sistema de Notificaciones

### Tipos de Notificaciones

1. **Notificaciones en la Aplicación**
   - Campana con contador
   - Lista de notificaciones no leídas
   - Marcar como leída
   - Eliminar notificación

2. **Notificaciones por Email**
   - Plantillas personalizables
   - Envío automático o manual
   - Adjuntar PDFs

3. **Notificaciones por WhatsApp** (Opcional)
   - Integración con API de WhatsApp Business
   - Plantillas de mensajes
   - Envío masivo

### Eventos que Generan Notificaciones

| Evento | Destinatario | Canal |
|--------|--------------|-------|
| Recepción creada | Cliente | Email, WhatsApp |
| Estado cambiado a "Pendiente de Aprobación" | Cliente | Email, WhatsApp |
| Estado cambiado a "Reparado" | Cliente | Email, WhatsApp |
| Entrega creada | Cliente | Email |
| Pago recibido | Cliente | Email |
| Stock bajo | Admin | App, Email |
| Caja sin cerrar | Admin | App |
| Recepción con más de 7 días | Técnico | App |

---

## 🎨 Diseño de Interfaz (UI/UX)

### Principios de Diseño
1. **Simplicidad**: Interfaz limpia y sin elementos innecesarios
2. **Consistencia**: Mismo patrón de diseño en todos los módulos
3. **Feedback**: Respuesta visual inmediata a las acciones del usuario
4. **Accesibilidad**: Contraste adecuado, tamaños de fuente legibles
5. **Responsive**: Adaptable a desktop, tablet y mobile

### Paleta de Colores
- **Primario**: Azul (#3490dc) - Acciones principales
- **Secundario**: Verde (#38c172) - Éxito, confirmaciones
- **Advertencia**: Amarillo (#ffed4e) - Alertas
- **Peligro**: Rojo (#e3342f) - Eliminaciones, errores
- **Info**: Azul claro (#6cb2eb) - Información
- **Neutro**: Grises (#f8f9fa, #e9ecef, #dee2e6)

### Componentes UI
- **Botones**: Primario, Secundario, Peligro, Outline
- **Formularios**: Inputs, Selects, Textareas, Checkboxes, Radios
- **Tablas**: Con paginación, ordenamiento, búsqueda
- **Modales**: Para confirmaciones y formularios rápidos
- **Alertas**: Success, Error, Warning, Info
- **Cards**: Para mostrar información agrupada
- **Badges**: Para estados y contadores
- **Tabs**: Para organizar información
- **Accordions**: Para secciones colapsables

### Navegación
- **Sidebar**: Menú lateral con iconos y texto
- **Navbar**: Barra superior con usuario, notificaciones, búsqueda
- **Breadcrumbs**: Navegación de migas de pan
- **Tabs**: Para secciones dentro de un módulo

---

## 📱 Responsive Design

### Breakpoints
- **Mobile**: < 768px
- **Tablet**: 768px - 1024px
- **Desktop**: > 1024px

### Adaptaciones por Dispositivo

#### Mobile
- Sidebar colapsable
- Tablas con scroll horizontal
- Formularios en una columna
- Botones de acción flotantes

#### Tablet
- Sidebar visible
- Tablas con columnas reducidas
- Formularios en dos columnas

#### Desktop
- Sidebar siempre visible
- Tablas completas
- Formularios en múltiples columnas
- Acciones rápidas visibles

---

## 🔒 Seguridad

### Autenticación
- Login con email y contraseña
- Recordar sesión
- Recuperación de contraseña
- Bloqueo por intentos fallidos
- Sesión única por usuario (opcional)

### Autorización
- Roles y permisos granulares
- Políticas de acceso por modelo
- Middleware de autorización
- Validación en backend y frontend

### Protección de Datos
- Encriptación de contraseñas (bcrypt)
- Encriptación de datos sensibles (IMEI, códigos)
- HTTPS obligatorio
- Tokens CSRF
- Sanitización de inputs
- Protección contra SQL Injection
- Protección contra XSS

### Auditoría
- Registro de todas las acciones críticas
- Quién, qué, cuándo, desde dónde
- Retención de logs por 1 año
- Acceso solo para Super Admin

---

## 🚀 Performance

### Optimizaciones
- Caché de consultas frecuentes
- Lazy loading de imágenes
- Paginación en listados
- Índices en base de datos
- Compresión de assets (Vite)
- CDN para assets estáticos (opcional)

### Métricas Objetivo
- Tiempo de carga inicial: < 2 segundos
- Tiempo de respuesta de API: < 500ms
- Tiempo de generación de PDF: < 3 segundos
- Tiempo de búsqueda: < 1 segundo

---

## 🧪 Testing

### Tipos de Tests
1. **Tests Unitarios**: Modelos, Servicios, Actions
2. **Tests de Integración**: Componentes Livewire, APIs
3. **Tests de Navegador**: Flujos críticos (Dusk)
4. **Tests de Performance**: Carga, estrés

### Cobertura Objetivo
- Cobertura de código: > 70%
- Tests críticos: 100%

---

## 📦 Deployment

### Entorno de Producción
- **Servidor**: VPS o Cloud (AWS, DigitalOcean, etc.)
- **OS**: Ubuntu 22.04 LTS
- **Web Server**: Nginx
- **PHP**: 8.2 con PHP-FPM
- **Base de Datos**: MySQL 8.0 o MariaDB 10.6
- **SSL**: Let's Encrypt
- **Backups**: Diarios automáticos

### CI/CD
- Git para control de versiones
- GitHub/GitLab para repositorio
- GitHub Actions o GitLab CI para CI/CD
- Deployment automático a staging
- Deployment manual a producción

---

## 📚 Documentación

### Documentación Técnica
- README del proyecto
- Guía de instalación
- Guía de configuración
- Documentación de API
- Diagramas de arquitectura

### Manual de Usuario
- Guía de inicio rápido
- Manual por módulo
- Videos tutoriales
- FAQ
- Glosario

---

## 🎯 Criterios de Aceptación

### Funcionales
- ✅ Todas las funcionalidades especificadas implementadas
- ✅ Flujos de negocio funcionando correctamente
- ✅ PDFs generándose correctamente
- ✅ Reportes con datos correctos
- ✅ Notificaciones enviándose

### No Funcionales
- ✅ Responsive en mobile, tablet y desktop
- ✅ Tiempo de carga < 2 segundos
- ✅ Cobertura de tests > 70%
- ✅ Sin errores críticos
- ✅ Accesibilidad básica cumplida

### Usuario
- ✅ Interfaz intuitiva y fácil de usar
- ✅ Usuarios capacitados
- ✅ Manual de usuario entregado
- ✅ Satisfacción > 80%

---

## 📝 Notas Finales

Este documento es una guía completa de los requerimientos del sistema. Cualquier cambio o adición debe ser documentado y aprobado antes de la implementación.

**Versión**: 1.0  
**Fecha**: Diciembre 2025  
**Autor**: Equipo de Desarrollo
