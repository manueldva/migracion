# Plan de Migración a Laravel 12 + Livewire + AdminLTE 3

## 🎯 Objetivos de la Migración

### Objetivos Principales
1. **Modernizar la tecnología** de Laravel 5.5 (PHP 7.0) a Laravel 12 (PHP 8.2+)
2. **Mejorar la experiencia de usuario** con interfaz moderna y responsive
3. **Agregar funcionalidades faltantes** identificadas en el análisis
4. **Implementar mejores prácticas** de desarrollo y arquitectura
5. **Facilitar el mantenimiento futuro** con código limpio y documentado

### Objetivos Secundarios
- Mejorar la seguridad del sistema
- Optimizar el rendimiento
- Implementar testing automatizado
- Agregar sistema de auditoría
- Mejorar la generación de reportes

---

## 🛠️ Stack Tecnológico Nuevo

### Backend
- **Framework**: Laravel 12.x
- **PHP**: 8.2 o superior
- **Base de Datos**: MySQL 8.0+ / MariaDB 10.6+
- **ORM**: Eloquent
- **Autenticación**: Laravel Sanctum / Fortify
- **PDFs**: DomPDF o Laravel Snappy (wkhtmltopdf)

### Frontend
- **Framework**: Livewire 3.x
- **Template**: AdminLTE 3.2+
- **CSS Framework**: Bootstrap 5
- **Icons**: Font Awesome 6
- **Charts**: Chart.js / ApexCharts
- **Alerts**: SweetAlert2

### Herramientas de Desarrollo
- **Composer**: 2.x
- **NPM**: 10.x
- **Vite**: Para compilación de assets
- **PHPUnit**: Testing
- **Laravel Pint**: Code styling
- **Larastan**: Static analysis

---

## 📋 Fases de la Migración

### Fase 1: Preparación y Configuración (Semana 1)
**Duración estimada**: 5-7 días

#### 1.1 Configuración del Entorno
- [ ] Instalar Laravel 12 desde cero
- [ ] Configurar base de datos
- [ ] Instalar Livewire 3
- [ ] Integrar AdminLTE 3
- [ ] Configurar Vite para compilación de assets
- [ ] Configurar variables de entorno

#### 1.2 Configuración de Herramientas
- [ ] Configurar Laravel Pint (code style)
- [ ] Configurar PHPUnit
- [ ] Configurar Larastan
- [ ] Configurar Git hooks (pre-commit)
- [ ] Configurar IDE helpers

#### 1.3 Estructura del Proyecto
```
app/
├── Actions/              # Acciones de negocio reutilizables
├── DTOs/                 # Data Transfer Objects
├── Enums/                # Enumeraciones (Status, etc.)
├── Http/
│   ├── Controllers/      # Controladores (mínimos)
│   ├── Livewire/         # Componentes Livewire
│   ├── Middleware/
│   └── Requests/         # Form Requests
├── Models/               # Modelos Eloquent
├── Policies/             # Políticas de autorización
├── Repositories/         # Repositorios (opcional)
├── Services/             # Servicios de negocio
└── Traits/               # Traits reutilizables

database/
├── factories/
├── migrations/
└── seeders/

resources/
├── css/
├── js/
└── views/
    ├── components/       # Componentes Blade
    ├── layouts/          # Layouts principales
    └── livewire/         # Vistas Livewire

tests/
├── Feature/              # Tests de integración
└── Unit/                 # Tests unitarios
```

---

### Fase 2: Migración de Base de Datos (Semana 2)
**Duración estimada**: 5-7 días

#### 2.1 Creación de Migraciones Nuevas
- [ ] Migración de `users` con campos adicionales
- [ ] Migración de `clients` con soft deletes
- [ ] Migración de `receptions` optimizada
- [ ] Migración de `deliveries` optimizada
- [ ] Migración de `products` con mejoras
- [ ] Migraciones de tablas de catálogo
- [ ] Migración de `empresas` (configuración)

#### 2.2 Nuevas Tablas
- [ ] `roles` - Roles de usuario
- [ ] `permissions` - Permisos
- [ ] `role_user` - Pivot roles-usuarios
- [ ] `invoices` - Facturas
- [ ] `invoice_items` - Ítems de factura
- [ ] `payments` - Pagos
- [ ] `payment_methods` - Métodos de pago
- [ ] `sales` - Ventas de productos
- [ ] `sale_items` - Ítems de venta
- [ ] `inventory_movements` - Movimientos de stock
- [ ] `audit_logs` - Auditoría
- [ ] `notifications` - Notificaciones
- [ ] `reception_status_history` - Historial de estados
- [ ] `settings` - Configuraciones del sistema

#### 2.3 Optimizaciones
- [ ] Agregar índices compuestos
- [ ] Implementar soft deletes en todas las tablas
- [ ] Agregar campos de auditoría (`created_by`, `updated_by`)
- [ ] Normalizar campos inconsistentes
- [ ] Agregar constraints de integridad adicionales

#### 2.4 Seeders
- [ ] Seeder de roles y permisos
- [ ] Seeder de usuario administrador
- [ ] Seeder de equipos
- [ ] Seeder de motivos
- [ ] Seeder de fuentes de publicidad
- [ ] Seeder de tipos de productos
- [ ] Seeder de métodos de pago
- [ ] Seeder de configuración de empresa

---

### Fase 3: Migración de Modelos (Semana 2-3)
**Duración estimada**: 3-5 días

#### 3.1 Modelos Principales
- [ ] `User` con Sanctum/Fortify
- [ ] `Client` con scopes y relaciones
- [ ] `Reception` con estados y observers
- [ ] `Delivery` con cálculos automáticos
- [ ] `Product` con control de stock
- [ ] Modelos de catálogo (Equipment, Reason, etc.)

#### 3.2 Nuevos Modelos
- [ ] `Role` y `Permission`
- [ ] `Invoice` y `InvoiceItem`
- [ ] `Payment`
- [ ] `Sale` y `SaleItem`
- [ ] `InventoryMovement`
- [ ] `AuditLog`
- [ ] `Notification`
- [ ] `ReceptionStatusHistory`
- [ ] `Setting`

#### 3.3 Enums
```php
enum ReceptionStatus: string {
    case WAITING = 'waiting';
    case IN_DIAGNOSIS = 'in_diagnosis';
    case PENDING_APPROVAL = 'pending_approval';
    case APPROVED = 'approved';
    case IN_REPAIR = 'in_repair';
    case REPAIRED = 'repaired';
    case DELIVERED = 'delivered';
    case CANCELLED = 'cancelled';
}

enum PaymentMethod: string {
    case CASH = 'cash';
    case DEBIT_CARD = 'debit_card';
    case CREDIT_CARD = 'credit_card';
    case TRANSFER = 'transfer';
    case MERCADOPAGO = 'mercadopago';
}

enum InvoiceType: string {
    case A = 'A';
    case B = 'B';
    case C = 'C';
    case X = 'X';
}
```

#### 3.4 Traits
- [ ] `HasAudit` - Para auditoría automática
- [ ] `HasUuid` - Para UUIDs
- [ ] `Searchable` - Para búsquedas
- [ ] `Exportable` - Para exportar a Excel

---

### Fase 4: Componentes Livewire (Semana 3-5)
**Duración estimada**: 15-20 días

#### 4.1 Módulo de Clientes
- [ ] `ClientsIndex` - Listado con búsqueda y filtros
- [ ] `ClientForm` - Formulario crear/editar
- [ ] `ClientShow` - Vista detalle con historial
- [ ] `ClientSearch` - Búsqueda rápida (modal)

#### 4.2 Módulo de Recepciones
- [ ] `ReceptionsIndex` - Listado con filtros avanzados
- [ ] `ReceptionForm` - Formulario completo
- [ ] `ReceptionShow` - Vista detalle
- [ ] `ReceptionStatusManager` - Gestión de estados
- [ ] `ReceptionTimeline` - Línea de tiempo de estados
- [ ] `ReceptionVoucher` - Comprobante

#### 4.3 Módulo de Entregas
- [ ] `DeliveriesIndex` - Listado
- [ ] `DeliveryForm` - Formulario
- [ ] `DeliveryShow` - Vista detalle
- [ ] `DeliveryDocuments` - Generación de documentos
- [ ] `DeliveryPayment` - Registro de pago

#### 4.4 Módulo de Productos
- [ ] `ProductsIndex` - Listado con stock
- [ ] `ProductForm` - Formulario
- [ ] `ProductStockManager` - Gestión de stock
- [ ] `ProductPriceHistory` - Historial de precios

#### 4.5 Módulo de Ventas (NUEVO)
- [ ] `SalesIndex` - Listado de ventas
- [ ] `SaleForm` - Punto de venta
- [ ] `SaleShow` - Vista detalle
- [ ] `SaleInvoice` - Factura de venta

#### 4.6 Módulo de Facturación (NUEVO)
- [ ] `InvoicesIndex` - Listado
- [ ] `InvoiceForm` - Formulario
- [ ] `InvoiceShow` - Vista detalle
- [ ] `InvoiceGenerator` - Generador automático

#### 4.7 Módulo de Caja (NUEVO)
- [ ] `CashRegister` - Caja diaria
- [ ] `PaymentsIndex` - Listado de pagos
- [ ] `PaymentForm` - Registro de pago
- [ ] `CashClosing` - Cierre de caja

#### 4.8 Módulo de Reportes
- [ ] `ReportsIndex` - Dashboard de reportes
- [ ] `RepairedEquipmentReport` - Equipos reparados
- [ ] `SalesReport` - Reporte de ventas
- [ ] `IncomeReport` - Ingresos y egresos
- [ ] `MarketingReport` - Efectividad publicitaria
- [ ] `ClientsReport` - Reporte de clientes
- [ ] `InventoryReport` - Reporte de inventario

#### 4.9 Módulo de Configuración
- [ ] `SettingsGeneral` - Configuración general
- [ ] `SettingsCompany` - Datos de empresa
- [ ] `SettingsInvoicing` - Configuración de facturación
- [ ] `SettingsNotifications` - Notificaciones
- [ ] `UsersManager` - Gestión de usuarios
- [ ] `RolesManager` - Gestión de roles
- [ ] `CatalogsManager` - Gestión de catálogos

#### 4.10 Componentes Compartidos
- [ ] `SearchableSelect` - Select con búsqueda
- [ ] `DateRangePicker` - Selector de rango de fechas
- [ ] `FileUploader` - Cargador de archivos
- [ ] `DataTable` - Tabla de datos reutilizable
- [ ] `ConfirmationModal` - Modal de confirmación
- [ ] `NotificationBell` - Campana de notificaciones

---

### Fase 5: Servicios y Lógica de Negocio (Semana 5-6)
**Duración estimada**: 7-10 días

#### 5.1 Servicios Principales
```php
// app/Services/ReceptionService.php
class ReceptionService {
    public function create(array $data): Reception
    public function updateStatus(Reception $reception, ReceptionStatus $status): void
    public function generateVoucher(Reception $reception): string
    public function canBeDelivered(Reception $reception): bool
}

// app/Services/DeliveryService.php
class DeliveryService {
    public function create(Reception $reception, array $data): Delivery
    public function calculateTotal(Delivery $delivery): float
    public function generateDocuments(Delivery $delivery): array
    public function registerPayment(Delivery $delivery, array $paymentData): Payment
}

// app/Services/InvoiceService.php
class InvoiceService {
    public function generate(Sale|Delivery $source): Invoice
    public function generatePDF(Invoice $invoice): string
    public function sendByEmail(Invoice $invoice): void
    public function cancel(Invoice $invoice): void
}

// app/Services/InventoryService.php
class InventoryService {
    public function adjustStock(Product $product, int $quantity, string $reason): void
    public function checkStock(Product $product, int $quantity): bool
    public function getMovements(Product $product): Collection
}

// app/Services/NotificationService.php
class NotificationService {
    public function notifyReceptionReady(Reception $reception): void
    public function notifyPaymentReceived(Payment $payment): void
    public function sendBulkNotifications(Collection $clients, string $message): void
}

// app/Services/ReportService.php
class ReportService {
    public function getRepairedEquipment(Carbon $from, Carbon $to): Collection
    public function getSalesReport(Carbon $from, Carbon $to): array
    public function getIncomeReport(Carbon $from, Carbon $to): array
    public function getMarketingEffectiveness(Carbon $from, Carbon $to): Collection
}
```

#### 5.2 Actions
```php
// app/Actions/Reception/CreateReceptionAction.php
class CreateReceptionAction {
    public function execute(array $data): Reception
}

// app/Actions/Delivery/CompleteDeliveryAction.php
class CompleteDeliveryAction {
    public function execute(Delivery $delivery, array $data): void
}

// app/Actions/Sale/ProcessSaleAction.php
class ProcessSaleAction {
    public function execute(array $items, array $paymentData): Sale
}
```

---

### Fase 6: Autenticación y Autorización (Semana 6)
**Duración estimada**: 3-5 días

#### 6.1 Autenticación
- [ ] Implementar Laravel Fortify
- [ ] Personalizar vistas de login/registro
- [ ] Implementar "Recordarme"
- [ ] Implementar recuperación de contraseña
- [ ] Implementar verificación de email (opcional)

#### 6.2 Roles y Permisos
```php
Roles:
- Super Admin (acceso total)
- Admin (gestión completa)
- Técnico (recepciones, entregas, reportes)
- Vendedor (ventas, productos, clientes)
- Recepcionista (recepciones, clientes)

Permisos:
- clients.view, clients.create, clients.edit, clients.delete
- receptions.view, receptions.create, receptions.edit, receptions.delete
- deliveries.view, deliveries.create, deliveries.edit, deliveries.delete
- products.view, products.create, products.edit, products.delete
- sales.view, sales.create, sales.edit, sales.delete
- invoices.view, invoices.create, invoices.edit, invoices.delete
- reports.view, reports.export
- settings.view, settings.edit
- users.view, users.create, users.edit, users.delete
```

#### 6.3 Políticas
- [ ] ClientPolicy
- [ ] ReceptionPolicy
- [ ] DeliveryPolicy
- [ ] ProductPolicy
- [ ] SalePolicy
- [ ] InvoicePolicy

---

### Fase 7: Generación de PDFs (Semana 7)
**Duración estimada**: 3-5 días

#### 7.1 Templates de PDFs
- [ ] Comprobante de recepción
- [ ] Comprobante de entrega
- [ ] Orden de trabajo
- [ ] Garantía de reparación
- [ ] Factura (A, B, C)
- [ ] Ticket de venta
- [ ] Reporte de equipos reparados
- [ ] Reporte de ventas
- [ ] Reporte de ingresos

#### 7.2 Configuración
- [ ] Configurar DomPDF o Snappy
- [ ] Crear layouts base para PDFs
- [ ] Implementar sistema de plantillas personalizables
- [ ] Agregar logo y datos de empresa dinámicamente

---

### Fase 8: Dashboard y Reportes (Semana 7-8)
**Duración estimada**: 5-7 días

#### 8.1 Dashboard Principal
- [ ] Resumen de recepciones (por estado)
- [ ] Ingresos del mes
- [ ] Ventas del mes
- [ ] Equipos pendientes de entrega
- [ ] Gráfico de ingresos (últimos 6 meses)
- [ ] Gráfico de recepciones (últimos 6 meses)
- [ ] Top 5 clientes
- [ ] Top 5 productos vendidos
- [ ] Alertas de stock bajo

#### 8.2 Reportes Avanzados
- [ ] Reporte de rentabilidad por técnico
- [ ] Reporte de tiempo promedio de reparación
- [ ] Reporte de productos más vendidos
- [ ] Reporte de clientes frecuentes
- [ ] Reporte de efectividad publicitaria
- [ ] Exportación a Excel de todos los reportes

---

### Fase 9: Funcionalidades Nuevas (Semana 8-10)
**Duración estimada**: 10-15 días

#### 9.1 Sistema de Notificaciones
- [ ] Notificaciones en la aplicación
- [ ] Notificaciones por email
- [ ] Notificaciones por WhatsApp (opcional)
- [ ] Plantillas de mensajes personalizables
- [ ] Notificaciones automáticas:
  - Equipo listo para retirar
  - Recordatorio de pago
  - Promociones

#### 9.2 Sistema de Turnos/Agenda (Opcional)
- [ ] Calendario de turnos
- [ ] Asignación de técnicos
- [ ] Recordatorios automáticos

#### 9.3 Facturación Electrónica (Argentina - AFIP)
- [ ] Integración con AFIP
- [ ] Generación de CAE
- [ ] Impresión de facturas electrónicas
- [ ] Libro IVA digital

#### 9.4 Integración con Mercado Pago
- [ ] Pagos con QR
- [ ] Link de pago
- [ ] Registro automático de pagos

#### 9.5 Backup Automático
- [ ] Backup diario de base de datos
- [ ] Backup de archivos
- [ ] Almacenamiento en la nube (opcional)

---

### Fase 10: Testing (Semana 10-11)
**Duración estimada**: 7-10 días

#### 10.1 Tests Unitarios
- [ ] Tests de modelos
- [ ] Tests de servicios
- [ ] Tests de actions
- [ ] Tests de helpers

#### 10.2 Tests de Integración
- [ ] Tests de componentes Livewire
- [ ] Tests de flujos completos
- [ ] Tests de generación de PDFs
- [ ] Tests de reportes

#### 10.3 Tests de Navegador (Dusk)
- [ ] Test de login
- [ ] Test de creación de recepción
- [ ] Test de creación de entrega
- [ ] Test de venta de producto

---

### Fase 11: Migración de Datos (Semana 11)
**Duración estimada**: 3-5 días

#### 11.1 Script de Migración
```php
// database/migrations/migrate_from_legacy.php
class MigrateFromLegacy {
    public function migrateClients(): void
    public function migrateReceptions(): void
    public function migrateDeliveries(): void
    public function migrateProducts(): void
    public function migrateCatalogs(): void
}
```

#### 11.2 Validación de Datos
- [ ] Validar integridad de datos migrados
- [ ] Comparar totales entre sistemas
- [ ] Verificar relaciones
- [ ] Generar reporte de migración

---

### Fase 12: Documentación y Capacitación (Semana 12)
**Duración estimada**: 5-7 días

#### 12.1 Documentación Técnica
- [ ] README del proyecto
- [ ] Guía de instalación
- [ ] Guía de configuración
- [ ] Documentación de API (si aplica)
- [ ] Guía de deployment

#### 12.2 Manual de Usuario
- [ ] Manual de uso del sistema
- [ ] Guía de cada módulo
- [ ] Videos tutoriales (opcional)
- [ ] FAQ

#### 12.3 Capacitación
- [ ] Capacitación a usuarios finales
- [ ] Capacitación a administradores
- [ ] Sesión de Q&A

---

### Fase 13: Deployment y Puesta en Producción (Semana 12-13)
**Duración estimada**: 3-5 días

#### 13.1 Preparación del Servidor
- [ ] Configurar servidor de producción
- [ ] Instalar dependencias
- [ ] Configurar base de datos
- [ ] Configurar SSL
- [ ] Configurar backups automáticos

#### 13.2 Deployment
- [ ] Subir código a producción
- [ ] Ejecutar migraciones
- [ ] Ejecutar seeders
- [ ] Migrar datos del sistema legacy
- [ ] Configurar cron jobs

#### 13.3 Monitoreo
- [ ] Configurar logs
- [ ] Configurar monitoreo de errores (Sentry, Bugsnag)
- [ ] Configurar monitoreo de performance
- [ ] Configurar alertas

---

## 📊 Cronograma Estimado

| Fase | Duración | Semanas |
|------|----------|---------|
| 1. Preparación | 5-7 días | Semana 1 |
| 2. Base de Datos | 5-7 días | Semana 2 |
| 3. Modelos | 3-5 días | Semana 2-3 |
| 4. Componentes Livewire | 15-20 días | Semana 3-5 |
| 5. Servicios | 7-10 días | Semana 5-6 |
| 6. Autenticación | 3-5 días | Semana 6 |
| 7. PDFs | 3-5 días | Semana 7 |
| 8. Dashboard | 5-7 días | Semana 7-8 |
| 9. Funcionalidades Nuevas | 10-15 días | Semana 8-10 |
| 10. Testing | 7-10 días | Semana 10-11 |
| 11. Migración de Datos | 3-5 días | Semana 11 |
| 12. Documentación | 5-7 días | Semana 12 |
| 13. Deployment | 3-5 días | Semana 12-13 |

**Duración Total Estimada**: 12-13 semanas (3 meses)

---

## 💰 Estimación de Esfuerzo

### Por Rol

| Rol | Horas Estimadas |
|-----|-----------------|
| Desarrollador Backend Senior | 200-250 horas |
| Desarrollador Frontend | 150-200 horas |
| QA/Tester | 80-100 horas |
| DevOps | 40-60 horas |
| **Total** | **470-610 horas** |

### Por Módulo

| Módulo | Horas |
|--------|-------|
| Configuración inicial | 40 |
| Base de datos y modelos | 60 |
| Clientes | 30 |
| Recepciones | 50 |
| Entregas | 40 |
| Productos | 30 |
| Ventas (nuevo) | 50 |
| Facturación (nuevo) | 60 |
| Caja (nuevo) | 40 |
| Reportes | 50 |
| Dashboard | 40 |
| Autenticación y permisos | 30 |
| PDFs | 40 |
| Notificaciones | 30 |
| Testing | 80 |
| Migración de datos | 30 |
| Documentación | 40 |
| Deployment | 30 |

---

## 🎯 Criterios de Éxito

### Funcionales
- ✅ Todas las funcionalidades del sistema legacy funcionan
- ✅ Nuevas funcionalidades implementadas y funcionando
- ✅ Datos migrados correctamente
- ✅ PDFs generándose correctamente
- ✅ Reportes funcionando

### No Funcionales
- ✅ Tiempo de carga < 2 segundos
- ✅ Responsive en mobile y tablet
- ✅ Cobertura de tests > 70%
- ✅ Sin errores críticos en producción
- ✅ Backup automático funcionando

### Usuarios
- ✅ Usuarios capacitados
- ✅ Manual de usuario entregado
- ✅ Satisfacción de usuarios > 80%

---

## ⚠️ Riesgos y Mitigaciones

| Riesgo | Probabilidad | Impacto | Mitigación |
|--------|--------------|---------|------------|
| Pérdida de datos en migración | Media | Alto | Backups múltiples, validación exhaustiva |
| Resistencia al cambio de usuarios | Alta | Medio | Capacitación, período de adaptación |
| Bugs en producción | Media | Alto | Testing exhaustivo, deployment gradual |
| Problemas de performance | Baja | Medio | Optimización, caching, índices |
| Integración con AFIP falla | Media | Alto | Plan B: facturación manual temporal |

---

## 📝 Notas Importantes

1. **Período de Transición**: Se recomienda mantener el sistema legacy funcionando en paralelo durante 1-2 meses
2. **Backups**: Realizar backups diarios del sistema legacy durante la transición
3. **Rollback Plan**: Tener plan de rollback en caso de problemas críticos
4. **Soporte Post-Deployment**: Prever 2-4 semanas de soporte intensivo post-deployment
5. **Mejora Continua**: Planificar sprints de mejora continua post-deployment

---

## 🚀 Próximos Pasos

1. **Revisión del Plan**: Revisar este plan con el equipo de desarrollo
2. **Aprobación**: Obtener aprobación del cliente/stakeholders
3. **Configuración del Entorno**: Comenzar con Fase 1
4. **Kickoff Meeting**: Reunión de inicio del proyecto
5. **Sprints Semanales**: Establecer reuniones de seguimiento semanal
