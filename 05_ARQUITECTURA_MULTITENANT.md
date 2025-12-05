# 🏢 ARQUITECTURA MULTI-TENANT (SaaS)

## 📋 Cambios Arquitectónicos Importantes

### ⚠️ ACTUALIZACIÓN CRÍTICA

El sistema será desarrollado como **plataforma SaaS multi-tenant** con las siguientes características:

1. **Múltiples Empresas**: Cada empresa tendrá sus propios datos completamente aislados
2. **Modelo de Alquiler**: Sistema de suscripción mensual/anual
3. **Super Usuario Global**: Administrador de la plataforma que gestiona empresas
4. **Activación/Desactivación**: Empresas pueden ser activadas o desactivadas bajo demanda
5. **Facturación Interna**: Sin integración con AFIP (por el momento)

---

## 🗄️ Cambios en Base de Datos

### Nueva Tabla: `tenants` (Empresas/Clientes del SaaS)

```sql
CREATE TABLE tenants (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    uuid CHAR(36) UNIQUE NOT NULL,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    domain VARCHAR(255) UNIQUE NULL,
    
    -- Datos de la empresa
    business_name VARCHAR(400),
    tax_id VARCHAR(50), -- CUIT/RUT
    address TEXT,
    city VARCHAR(100),
    state VARCHAR(100),
    country VARCHAR(100) DEFAULT 'Argentina',
    postal_code VARCHAR(20),
    phone VARCHAR(50),
    email VARCHAR(255),
    
    -- Logo y branding
    logo_path VARCHAR(500),
    primary_color VARCHAR(7) DEFAULT '#3490dc',
    secondary_color VARCHAR(7) DEFAULT '#38c172',
    
    -- Suscripción
    plan_id BIGINT UNSIGNED,
    subscription_status ENUM('trial', 'active', 'suspended', 'cancelled') DEFAULT 'trial',
    trial_ends_at TIMESTAMP NULL,
    subscription_starts_at TIMESTAMP NULL,
    subscription_ends_at TIMESTAMP NULL,
    
    -- Configuración
    max_users INT DEFAULT 5,
    max_storage_mb INT DEFAULT 1000,
    features JSON, -- ['invoicing', 'reports', 'notifications', etc.]
    
    -- Control
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    
    FOREIGN KEY (plan_id) REFERENCES plans(id)
);
```

### Nueva Tabla: `plans` (Planes de Suscripción)

```sql
CREATE TABLE plans (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    
    -- Precios
    price_monthly DECIMAL(10,2) NOT NULL,
    price_yearly DECIMAL(10,2) NOT NULL,
    currency VARCHAR(3) DEFAULT 'ARS',
    
    -- Límites
    max_users INT NOT NULL,
    max_storage_mb INT NOT NULL,
    max_receptions_per_month INT NULL,
    
    -- Características
    features JSON NOT NULL,
    
    -- Control
    is_active BOOLEAN DEFAULT TRUE,
    is_featured BOOLEAN DEFAULT FALSE,
    sort_order INT DEFAULT 0,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### Modificación de TODAS las Tablas Existentes

**TODAS** las tablas transaccionales deben incluir `tenant_id`:

```sql
-- Ejemplo: tabla clients
ALTER TABLE clients ADD COLUMN tenant_id BIGINT UNSIGNED NOT NULL AFTER id;
ALTER TABLE clients ADD FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE;
ALTER TABLE clients ADD INDEX idx_tenant_id (tenant_id);

-- Lo mismo para:
- receptions
- deliveries
- products
- sales
- invoices
- payments
- users (excepto super admin)
- etc.
```

---

## 🔐 Cambios en Autenticación y Autorización

### Nuevos Roles Globales

```php
enum GlobalRole: string {
    case SUPER_ADMIN = 'super_admin';      // Administrador de la plataforma
    case TENANT_OWNER = 'tenant_owner';    // Dueño de empresa
    case TENANT_ADMIN = 'tenant_admin';    // Administrador de empresa
    case TENANT_USER = 'tenant_user';      // Usuario regular de empresa
}
```

### Middleware de Tenant

```php
// app/Http/Middleware/IdentifyTenant.php
class IdentifyTenant {
    public function handle($request, Closure $next) {
        // Identificar tenant por:
        // 1. Subdominio (empresa1.tusistema.com)
        // 2. Dominio personalizado (www.empresa1.com)
        // 3. Path (/empresa1/...)
        
        $tenant = $this->identifyTenant($request);
        
        if (!$tenant || !$tenant->is_active) {
            abort(403, 'Empresa no encontrada o inactiva');
        }
        
        // Establecer tenant en el contexto
        app()->instance('tenant', $tenant);
        
        // Configurar conexión de BD con tenant_id
        config(['database.connections.tenant.database' => "tenant_{$tenant->id}"]);
        
        return $next($request);
    }
}
```

### Global Scopes para Multi-tenancy

```php
// app/Traits/BelongsToTenant.php
trait BelongsToTenant {
    protected static function bootBelongsToTenant() {
        // Auto-agregar tenant_id al crear
        static::creating(function ($model) {
            if (!$model->tenant_id && auth()->check()) {
                $model->tenant_id = auth()->user()->tenant_id;
            }
        });
        
        // Filtrar por tenant_id automáticamente
        static::addGlobalScope('tenant', function (Builder $builder) {
            if (auth()->check() && !auth()->user()->isSuperAdmin()) {
                $builder->where('tenant_id', auth()->user()->tenant_id);
            }
        });
    }
}
```

---

## 🎨 Cambios en la Interfaz

### Panel de Super Admin (NUEVO)

Ruta: `/admin` (solo super admin)

**Funcionalidades**:
- Dashboard con métricas globales
- Gestión de empresas (tenants)
  - Crear nueva empresa
  - Editar datos de empresa
  - Activar/Desactivar empresa
  - Ver estadísticas de uso
- Gestión de planes de suscripción
- Gestión de pagos de suscripciones
- Logs de actividad global
- Reportes de uso de la plataforma

### Panel de Empresa (Modificado)

Ruta: `/{tenant_slug}/dashboard` o `https://{tenant}.tusistema.com/dashboard`

**Funcionalidades** (sin cambios en la lógica, solo aislamiento de datos):
- Dashboard de la empresa
- Todos los módulos existentes (clientes, recepciones, etc.)
- Configuración de la empresa
- Gestión de usuarios de la empresa
- Facturación de la empresa (sin AFIP)

---

## 📦 Paquetes Recomendados para Multi-tenancy

### Opción 1: Stancl/Tenancy (Recomendado)
```bash
composer require stancl/tenancy
```

**Ventajas**:
- Multi-tenancy completo out-of-the-box
- Soporte para subdominios y dominios personalizados
- Aislamiento automático de datos
- Migraciones por tenant
- Seeders por tenant

### Opción 2: Spatie/Laravel-Multitenancy
```bash
composer require spatie/laravel-multitenancy
```

**Ventajas**:
- Más ligero
- Flexible
- Bien documentado

---

## 🔄 Flujo de Registro de Nueva Empresa

```mermaid
graph TD
    A[Usuario visita sitio] --> B[Completa formulario de registro]
    B --> C[Selecciona plan]
    C --> D[Sistema crea tenant]
    D --> E[Crea base de datos/esquema del tenant]
    E --> F[Ejecuta migraciones del tenant]
    F --> G[Ejecuta seeders iniciales]
    G --> H[Crea usuario owner del tenant]
    H --> I[Envía email de bienvenida]
    I --> J[Redirige a dashboard del tenant]
    J --> K{¿Período de prueba?}
    K -->|Sí| L[Activa trial por 14 días]
    K -->|No| M[Solicita pago]
    M --> N[Activa suscripción]
```

---

## 🗃️ Estrategias de Aislamiento de Datos

### Opción 1: Base de Datos por Tenant (Recomendado para pocos tenants)
- Cada empresa tiene su propia base de datos
- Máximo aislamiento
- Más costoso en recursos

### Opción 2: Esquema por Tenant (Recomendado)
- Cada empresa tiene su propio esquema en la misma BD
- Buen balance entre aislamiento y recursos
- Más fácil de gestionar

### Opción 3: Tabla Compartida con tenant_id (Más simple)
- Todas las empresas comparten las mismas tablas
- Filtrado por `tenant_id`
- Más eficiente en recursos
- **RECOMENDADO PARA ESTE PROYECTO**

---

## 📋 Nuevas Migraciones Necesarias

### Fase 2.1: Tablas de Multi-tenancy (NUEVO)

```php
// 2024_01_01_create_plans_table.php
Schema::create('plans', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('slug')->unique();
    $table->text('description')->nullable();
    $table->decimal('price_monthly', 10, 2);
    $table->decimal('price_yearly', 10, 2);
    $table->string('currency', 3)->default('ARS');
    $table->integer('max_users');
    $table->integer('max_storage_mb');
    $table->integer('max_receptions_per_month')->nullable();
    $table->json('features');
    $table->boolean('is_active')->default(true);
    $table->boolean('is_featured')->default(false);
    $table->integer('sort_order')->default(0);
    $table->timestamps();
});

// 2024_01_02_create_tenants_table.php
Schema::create('tenants', function (Blueprint $table) {
    $table->id();
    $table->uuid('uuid')->unique();
    $table->string('name');
    $table->string('slug')->unique();
    $table->string('domain')->unique()->nullable();
    
    // Datos de empresa
    $table->string('business_name', 400)->nullable();
    $table->string('tax_id', 50)->nullable();
    $table->text('address')->nullable();
    $table->string('city', 100)->nullable();
    $table->string('state', 100)->nullable();
    $table->string('country', 100)->default('Argentina');
    $table->string('postal_code', 20)->nullable();
    $table->string('phone', 50)->nullable();
    $table->string('email')->nullable();
    
    // Logo y branding
    $table->string('logo_path', 500)->nullable();
    $table->string('primary_color', 7)->default('#3490dc');
    $table->string('secondary_color', 7)->default('#38c172');
    
    // Suscripción
    $table->foreignId('plan_id')->nullable()->constrained();
    $table->enum('subscription_status', ['trial', 'active', 'suspended', 'cancelled'])->default('trial');
    $table->timestamp('trial_ends_at')->nullable();
    $table->timestamp('subscription_starts_at')->nullable();
    $table->timestamp('subscription_ends_at')->nullable();
    
    // Configuración
    $table->integer('max_users')->default(5);
    $table->integer('max_storage_mb')->default(1000);
    $table->json('features')->nullable();
    
    // Control
    $table->boolean('is_active')->default(true);
    $table->timestamps();
    $table->softDeletes();
});

// 2024_01_03_add_tenant_id_to_all_tables.php
// Agregar tenant_id a TODAS las tablas transaccionales
Schema::table('users', function (Blueprint $table) {
    $table->foreignId('tenant_id')->nullable()->after('id')->constrained()->onDelete('cascade');
    $table->index('tenant_id');
});

Schema::table('clients', function (Blueprint $table) {
    $table->foreignId('tenant_id')->after('id')->constrained()->onDelete('cascade');
    $table->index('tenant_id');
});

// Repetir para: receptions, deliveries, products, sales, invoices, payments, etc.
```

---

## 🎯 Cambios en el Plan de Migración

### Fase 1: Preparación (ACTUALIZADA)
**Duración**: 7-10 días (aumentado)

- [ ] Instalar Laravel 12
- [ ] **Instalar paquete de multi-tenancy (stancl/tenancy)**
- [ ] Configurar multi-tenancy
- [ ] Configurar subdominios
- [ ] Instalar Livewire 3
- [ ] Integrar AdminLTE 3

### Fase 2: Base de Datos (ACTUALIZADA)
**Duración**: 7-10 días (aumentado)

- [ ] **Crear migraciones de multi-tenancy (plans, tenants)**
- [ ] **Agregar tenant_id a todas las tablas**
- [ ] Crear migraciones de tablas existentes
- [ ] Crear nuevas tablas (sin AFIP)
- [ ] **Configurar global scopes para tenant_id**

### Fase 4: Componentes Livewire (ACTUALIZADA)

#### 4.11 Módulo de Super Admin (NUEVO)
- [ ] `TenantsIndex` - Listado de empresas
- [ ] `TenantForm` - Crear/editar empresa
- [ ] `TenantShow` - Detalle de empresa
- [ ] `PlansManager` - Gestión de planes
- [ ] `SubscriptionsManager` - Gestión de suscripciones
- [ ] `PlatformDashboard` - Dashboard global

#### 4.6 Módulo de Facturación (MODIFICADO)
- [ ] `InvoicesIndex` - Listado
- [ ] `InvoiceForm` - Formulario
- [ ] `InvoiceShow` - Vista detalle
- [ ] `InvoiceGenerator` - Generador automático
- [ ] ~~Integración con AFIP~~ (ELIMINADO)
- [ ] Sistema de numeración interna

### Fase 9: Funcionalidades Nuevas (ACTUALIZADA)

#### 9.1 Sistema de Notificaciones (SIN CAMBIOS)

#### 9.2 Sistema de Turnos (SIN CAMBIOS)

#### ~~9.3 Facturación Electrónica AFIP~~ (ELIMINADO)

#### 9.3 Sistema de Suscripciones (NUEVO)
- [ ] Gestión de planes
- [ ] Proceso de registro de tenant
- [ ] Proceso de pago de suscripción
- [ ] Renovación automática
- [ ] Suspensión por falta de pago
- [ ] Notificaciones de vencimiento

#### 9.4 Integración con Mercado Pago (SIN CAMBIOS)

#### 9.5 Backup Automático (MODIFICADO)
- [ ] Backup por tenant
- [ ] Backup global
- [ ] Restauración por tenant

---

## 💰 Actualización de Estimación de Esfuerzo

### Esfuerzo Adicional por Multi-tenancy

| Tarea | Horas Adicionales |
|-------|-------------------|
| Configuración de multi-tenancy | 20-30 |
| Modificación de migraciones | 15-20 |
| Global scopes y middleware | 10-15 |
| Panel de super admin | 40-50 |
| Gestión de planes y suscripciones | 30-40 |
| Testing de multi-tenancy | 20-30 |
| **TOTAL ADICIONAL** | **135-185 horas** |

### Esfuerzo Reducido por Eliminación de AFIP

| Tarea | Horas Ahorradas |
|-------|-----------------|
| Integración con AFIP | -40 |
| Testing de AFIP | -15 |
| Certificados digitales | -10 |
| **TOTAL AHORRADO** | **-65 horas** |

### Nuevo Total Estimado

| Concepto | Horas |
|----------|-------|
| Estimación original | 470-610 |
| + Multi-tenancy | +135-185 |
| - AFIP | -65 |
| **NUEVO TOTAL** | **540-730 horas** |

**Nueva duración**: 14-16 semanas (3.5-4 meses)

---

## 🎯 Nuevos Criterios de Éxito

### Funcionales
- ✅ Aislamiento completo de datos entre tenants
- ✅ Registro de nuevos tenants funcional
- ✅ Activación/desactivación de tenants
- ✅ Panel de super admin completo
- ✅ Facturación interna sin AFIP

### No Funcionales
- ✅ Performance no degradada por multi-tenancy
- ✅ Subdominios funcionando correctamente
- ✅ Backups por tenant
- ✅ Escalabilidad para 100+ tenants

---

## 📝 Notas Importantes sobre Multi-tenancy

1. **Seguridad**: El aislamiento de datos es CRÍTICO. Cada query debe filtrar por tenant_id
2. **Performance**: Índices en tenant_id son obligatorios en todas las tablas
3. **Testing**: Probar con múltiples tenants simultáneos
4. **Migración**: El sistema legacy será el PRIMER tenant del nuevo sistema
5. **Subdominios**: Configurar wildcard DNS (*.tusistema.com)
6. **Facturación**: Aunque sin AFIP, mantener numeración correlativa por tenant

---

## 🚀 Próximos Pasos Actualizados

1. **Decisión de Estrategia**: Confirmar estrategia de multi-tenancy (tabla compartida recomendada)
2. **Configuración de Dominio**: Configurar DNS para subdominios
3. **Instalación de Paquete**: Instalar stancl/tenancy
4. **Actualización de Migraciones**: Agregar tenant_id a todas las tablas
5. **Desarrollo de Panel de Super Admin**: Crear módulo de gestión de empresas
6. **Testing de Aislamiento**: Validar que los datos estén correctamente aislados

---

**Versión**: 2.0 - Multi-tenant  
**Fecha de actualización**: Diciembre 2025  
**Cambios principales**: 
- Arquitectura multi-tenant SaaS
- Eliminación de integración AFIP
- Facturación interna solamente
