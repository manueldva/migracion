# 📘 GUÍA RÁPIDA PARA EL DESARROLLADOR

## 🎯 Resumen Ejecutivo

Este paquete de documentación contiene todo lo necesario para desarrollar desde cero un sistema moderno de gestión de taller de reparación de equipos informáticos, basado en el análisis completo de un sistema legacy en Laravel 5.5.

---

## 📁 Estructura de la Documentación

### 1. **01_ANALISIS_SISTEMA_LEGACY.md**
**Propósito**: Entender el sistema actual

**Contenido**:
- 10 modelos de datos con relaciones
- Flujos de negocio completos
- Controladores y lógica existente
- Validaciones y reglas de negocio
- Generación de PDFs
- 20+ problemas y limitaciones identificadas
- Fortalezas del sistema actual

**Úsalo para**:
- Comprender la lógica de negocio existente
- Identificar qué funcionalidades mantener
- Entender los flujos críticos
- Conocer las limitaciones a superar

---

### 2. **02_ESQUEMA_BASE_DE_DATOS.md**
**Propósito**: Diseñar la nueva base de datos

**Contenido**:
- Diagrama ERD completo (Mermaid)
- Especificación detallada de cada tabla
- Relaciones y foreign keys
- Índices recomendados
- Problemas del esquema legacy
- Recomendaciones de optimización
- Nuevas tablas necesarias

**Úsalo para**:
- Crear las migraciones de Laravel 12
- Entender las relaciones entre entidades
- Optimizar consultas con índices
- Planificar la migración de datos

---

### 3. **03_PLAN_DE_MIGRACION.md**
**Propósito**: Guía paso a paso del proyecto

**Contenido**:
- 13 fases de migración detalladas
- Stack tecnológico completo
- Estructura de directorios
- Componentes Livewire a crear
- Servicios y lógica de negocio
- Cronograma de 12-13 semanas
- Estimación de 470-610 horas
- Riesgos y mitigaciones

**Úsalo para**:
- Planificar el proyecto
- Estimar tiempos y recursos
- Seguir una ruta clara de desarrollo
- Priorizar funcionalidades

---

### 4. **04_ESPECIFICACIONES_FUNCIONALES.md**
**Propósito**: Especificaciones completas del sistema nuevo

**Contenido**:
- 10 módulos funcionales detallados
- Roles de usuario y permisos
- Validaciones por módulo
- Reglas de negocio
- Diseño UI/UX
- Sistema de notificaciones
- Reportes y dashboard
- Criterios de aceptación

**Úsalo para**:
- Implementar cada funcionalidad
- Validar que cumples los requerimientos
- Diseñar la interfaz de usuario
- Crear tests de aceptación

---

## 🚀 Cómo Empezar

### Paso 1: Leer la Documentación (2-3 horas)
1. Lee **01_ANALISIS_SISTEMA_LEGACY.md** para entender el contexto
2. Revisa **02_ESQUEMA_BASE_DE_DATOS.md** para visualizar la estructura
3. Estudia **03_PLAN_DE_MIGRACION.md** para conocer el roadmap
4. Consulta **04_ESPECIFICACIONES_FUNCIONALES.md** para los detalles

### Paso 2: Configurar el Entorno (1 día)
Sigue la **Fase 1** del plan de migración:
- Instalar Laravel 12
- Configurar Livewire 3
- Integrar AdminLTE 3
- Configurar herramientas de desarrollo

### Paso 3: Base de Datos (1 semana)
Sigue la **Fase 2** del plan de migración:
- Crear migraciones basándote en `02_ESQUEMA_BASE_DE_DATOS.md`
- Crear seeders para datos iniciales
- Agregar índices y optimizaciones

### Paso 4: Modelos (3-5 días)
Sigue la **Fase 3** del plan de migración:
- Crear modelos Eloquent
- Definir relaciones
- Crear Enums para estados
- Implementar Traits

### Paso 5: Desarrollo Iterativo (8-10 semanas)
Sigue las **Fases 4-9** del plan de migración:
- Desarrolla módulo por módulo
- Implementa servicios de negocio
- Crea componentes Livewire
- Genera PDFs
- Implementa reportes

### Paso 6: Testing y Deployment (2-3 semanas)
Sigue las **Fases 10-13** del plan de migración:
- Escribe tests
- Migra datos del sistema legacy
- Documenta el código
- Despliega a producción

---

## 🎯 Prioridades de Desarrollo

### Prioridad Alta (MVP - Semanas 1-6)
1. ✅ Autenticación de usuarios
2. ✅ Gestión de clientes
3. ✅ Gestión de recepciones
4. ✅ Gestión de entregas
5. ✅ Generación de PDFs básicos
6. ✅ Dashboard simple

### Prioridad Media (Semanas 7-10)
1. ⚠️ Gestión de productos
2. ⚠️ Ventas de productos
3. ⚠️ Reportes avanzados
4. ⚠️ Sistema de notificaciones
5. ⚠️ Gestión de caja

### Prioridad Baja (Semanas 11-13)
1. 🔵 Facturación electrónica (AFIP)
2. 🔵 Integración con Mercado Pago
3. 🔵 Sistema de turnos
4. 🔵 Notificaciones por WhatsApp
5. 🔵 Backup automático

---

## 📊 Módulos del Sistema

| # | Módulo | Prioridad | Complejidad | Tiempo Estimado |
|---|--------|-----------|-------------|-----------------|
| 1 | Clientes | Alta | Baja | 30 horas |
| 2 | Recepciones | Alta | Alta | 50 horas |
| 3 | Entregas | Alta | Media | 40 horas |
| 4 | Productos | Media | Baja | 30 horas |
| 5 | Ventas | Media | Media | 50 horas |
| 6 | Facturación | Baja | Alta | 60 horas |
| 7 | Caja | Media | Media | 40 horas |
| 8 | Reportes | Media | Media | 50 horas |
| 9 | Dashboard | Alta | Media | 40 horas |
| 10 | Configuración | Media | Baja | 30 horas |

---

## 🔑 Conceptos Clave del Negocio

### Flujo Principal: Recepción → Entrega

```
1. Cliente llega con equipo
   ↓
2. Se crea RECEPCIÓN (estado: WAITING)
   ↓
3. Técnico revisa (estado: IN_DIAGNOSIS)
   ↓
4. Se genera presupuesto (estado: PENDING_APPROVAL)
   ↓
5. Cliente aprueba (estado: APPROVED)
   ↓
6. Se repara (estado: IN_REPAIR)
   ↓
7. Reparación completa (estado: REPAIRED)
   ↓
8. Se crea ENTREGA (estado: DELIVERED)
   ↓
9. Cliente retira equipo y paga
```

### Reglas de Negocio Críticas

1. **Una recepción = Una entrega máximo**
   - Constraint UNIQUE en `deliveries.reception_id`

2. **Estados de recepción son secuenciales**
   - No se puede saltar estados
   - Historial de cambios debe registrarse

3. **Solo recepciones en estado REPAIRED pueden entregarse**
   - Validar en backend y frontend

4. **Al crear entrega, recepción pasa a DELIVERED**
   - Usar observers o events

5. **Stock se descuenta automáticamente en ventas**
   - Validar stock antes de procesar venta

6. **Factura requiere CAE de AFIP**
   - Integración con AFIP obligatoria para facturas válidas

---

## 🛠️ Stack Tecnológico

### Backend
```
Laravel 12.x
PHP 8.2+
MySQL 8.0+
```

### Frontend
```
Livewire 3.x
AdminLTE 3.2+
Bootstrap 5
Alpine.js (incluido en Livewire)
```

### Herramientas
```
Composer 2.x
NPM 10.x
Vite
PHPUnit
Laravel Pint
```

---

## 📦 Estructura de Archivos Recomendada

```
app/
├── Actions/                    # Acciones de negocio
│   ├── Reception/
│   │   ├── CreateReceptionAction.php
│   │   └── UpdateStatusAction.php
│   └── Delivery/
│       └── CompleteDeliveryAction.php
├── Enums/
│   ├── ReceptionStatus.php
│   ├── PaymentMethod.php
│   └── InvoiceType.php
├── Http/
│   ├── Livewire/
│   │   ├── Clients/
│   │   │   ├── ClientsIndex.php
│   │   │   ├── ClientForm.php
│   │   │   └── ClientShow.php
│   │   ├── Receptions/
│   │   │   ├── ReceptionsIndex.php
│   │   │   ├── ReceptionForm.php
│   │   │   └── ReceptionShow.php
│   │   └── Dashboard.php
│   └── Requests/
│       ├── ReceptionStoreRequest.php
│       └── DeliveryStoreRequest.php
├── Models/
│   ├── Client.php
│   ├── Reception.php
│   ├── Delivery.php
│   └── Product.php
├── Services/
│   ├── ReceptionService.php
│   ├── DeliveryService.php
│   ├── InvoiceService.php
│   └── NotificationService.php
└── Traits/
    ├── HasAudit.php
    └── Searchable.php

resources/
├── views/
│   ├── layouts/
│   │   └── app.blade.php
│   ├── livewire/
│   │   ├── clients/
│   │   ├── receptions/
│   │   └── dashboard.blade.php
│   └── pdfs/
│       ├── reception-voucher.blade.php
│       └── delivery-voucher.blade.php
└── css/
    └── app.css

database/
├── migrations/
│   ├── 2024_01_01_create_clients_table.php
│   ├── 2024_01_02_create_receptions_table.php
│   └── ...
└── seeders/
    ├── RoleSeeder.php
    ├── UserSeeder.php
    └── CatalogSeeder.php
```

---

## 🧩 Componentes Livewire Principales

### Patrón de Nomenclatura
```
{Módulo}{Acción}.php

Ejemplos:
- ClientsIndex.php      (listado)
- ClientForm.php        (crear/editar)
- ClientShow.php        (detalle)
- ClientSearch.php      (búsqueda modal)
```

### Componentes Esenciales

#### 1. Clientes
- `ClientsIndex` - Listado con búsqueda y filtros
- `ClientForm` - Formulario crear/editar
- `ClientShow` - Vista detalle con historial

#### 2. Recepciones
- `ReceptionsIndex` - Listado con filtros avanzados
- `ReceptionForm` - Formulario wizard
- `ReceptionShow` - Vista detalle con timeline
- `ReceptionStatusManager` - Cambio de estados

#### 3. Entregas
- `DeliveriesIndex` - Listado
- `DeliveryForm` - Formulario con cálculos
- `DeliveryShow` - Vista detalle
- `DeliveryPayment` - Registro de pago

#### 4. Dashboard
- `Dashboard` - Dashboard principal con widgets

---

## 🎨 Guía de UI/UX

### Colores AdminLTE 3
```css
/* Primarios */
--primary: #007bff;
--success: #28a745;
--warning: #ffc107;
--danger: #dc3545;
--info: #17a2b8;

/* Estados de Recepción */
--waiting: #ffc107;      /* Amarillo */
--in-diagnosis: #17a2b8; /* Azul claro */
--approved: #28a745;     /* Verde */
--in-repair: #007bff;    /* Azul */
--repaired: #28a745;     /* Verde */
--delivered: #6c757d;    /* Gris */
--cancelled: #dc3545;    /* Rojo */
```

### Componentes Reutilizables
- `<x-searchable-select>` - Select con búsqueda
- `<x-date-range-picker>` - Selector de fechas
- `<x-file-uploader>` - Cargador de archivos
- `<x-data-table>` - Tabla con paginación
- `<x-confirmation-modal>` - Modal de confirmación

---

## 📝 Checklist de Desarrollo

### Por Cada Módulo

#### Backend
- [ ] Crear migración de base de datos
- [ ] Crear modelo Eloquent con relaciones
- [ ] Crear Form Request para validaciones
- [ ] Crear Service para lógica de negocio
- [ ] Crear Policy para autorización
- [ ] Escribir tests unitarios

#### Frontend
- [ ] Crear componente Livewire Index
- [ ] Crear componente Livewire Form
- [ ] Crear componente Livewire Show
- [ ] Crear vistas Blade
- [ ] Agregar rutas
- [ ] Agregar al menú de navegación
- [ ] Escribir tests de integración

#### Documentación
- [ ] Documentar endpoints (si aplica)
- [ ] Documentar reglas de negocio
- [ ] Actualizar manual de usuario
- [ ] Agregar comentarios en código

---

## 🧪 Testing

### Estructura de Tests
```
tests/
├── Feature/
│   ├── ClientManagementTest.php
│   ├── ReceptionManagementTest.php
│   └── DeliveryManagementTest.php
├── Unit/
│   ├── Models/
│   │   ├── ClientTest.php
│   │   └── ReceptionTest.php
│   └── Services/
│       ├── ReceptionServiceTest.php
│       └── DeliveryServiceTest.php
└── Browser/
    └── ReceptionFlowTest.php
```

### Comandos de Testing
```bash
# Todos los tests
php artisan test

# Tests específicos
php artisan test --filter=ClientManagementTest

# Con cobertura
php artisan test --coverage

# Tests de navegador
php artisan dusk
```

---

## 📚 Recursos Útiles

### Documentación Oficial
- [Laravel 12](https://laravel.com/docs/12.x)
- [Livewire 3](https://livewire.laravel.com/docs)
- [AdminLTE 3](https://adminlte.io/docs/3.2/)
- [Bootstrap 5](https://getbootstrap.com/docs/5.3/)

### Paquetes Recomendados
```bash
# Roles y permisos
composer require spatie/laravel-permission

# Auditoría
composer require owen-it/laravel-auditing

# Excel
composer require maatwebsite/excel

# PDFs
composer require barryvdh/laravel-dompdf

# Notificaciones
composer require laravel/slack-notification-channel
```

---

## 🚨 Errores Comunes a Evitar

### 1. No Validar en Backend
❌ **Mal**: Solo validar en frontend
✅ **Bien**: Validar en Form Requests

### 2. Lógica de Negocio en Controladores
❌ **Mal**: Todo en el controlador Livewire
✅ **Bien**: Usar Services y Actions

### 3. No Usar Transacciones
❌ **Mal**: Operaciones múltiples sin transacción
✅ **Bien**: Usar `DB::transaction()`

### 4. No Implementar Soft Deletes
❌ **Mal**: Eliminar registros permanentemente
✅ **Bien**: Usar `SoftDeletes` trait

### 5. No Optimizar Consultas
❌ **Mal**: N+1 queries
✅ **Bien**: Usar `with()` para eager loading

---

## 💡 Tips de Productividad

### 1. Usa Artisan para Generar Código
```bash
# Crear componente Livewire
php artisan make:livewire Clients/ClientsIndex

# Crear modelo con migración y factory
php artisan make:model Client -mf

# Crear Form Request
php artisan make:request ClientStoreRequest

# Crear Service
php artisan make:service ReceptionService
```

### 2. Usa Laravel Pint
```bash
# Formatear código automáticamente
./vendor/bin/pint
```

### 3. Usa Tinker para Probar
```bash
# Consola interactiva
php artisan tinker

# Probar código
>>> $client = Client::first();
>>> $client->receptions;
```

### 4. Usa Telescope en Desarrollo
```bash
composer require laravel/telescope --dev
php artisan telescope:install
php artisan migrate
```

---

## 📞 Soporte y Consultas

### Preguntas Frecuentes

**P: ¿Debo migrar todos los datos del sistema legacy?**
R: Sí, usa el script de migración en Fase 11. Valida que los totales coincidan.

**P: ¿Qué hago si encuentro inconsistencias en los datos legacy?**
R: Documenta las inconsistencias y consulta con el cliente cómo resolverlas.

**P: ¿Puedo cambiar el stack tecnológico?**
R: Solo con aprobación del cliente. El stack propuesto es estable y probado.

**P: ¿Debo implementar todas las funcionalidades nuevas?**
R: Prioriza según el plan. MVP primero, luego funcionalidades adicionales.

**P: ¿Cómo manejo la integración con AFIP?**
R: Usa paquetes existentes como `afipsdk` o `afip.php`. Requiere certificado digital.

---

## ✅ Checklist Final Antes de Deployment

### Código
- [ ] Todos los tests pasan
- [ ] Cobertura de tests > 70%
- [ ] Código formateado con Pint
- [ ] Sin warnings de Larastan
- [ ] Sin credenciales hardcodeadas

### Base de Datos
- [ ] Migraciones probadas
- [ ] Seeders funcionando
- [ ] Índices optimizados
- [ ] Backups configurados

### Seguridad
- [ ] HTTPS configurado
- [ ] Variables de entorno seguras
- [ ] CORS configurado
- [ ] Rate limiting activo

### Performance
- [ ] Caché configurado
- [ ] Assets compilados y minificados
- [ ] Imágenes optimizadas
- [ ] Queries optimizadas

### Documentación
- [ ] README actualizado
- [ ] Manual de usuario completo
- [ ] Guía de deployment
- [ ] Changelog actualizado

### Usuario
- [ ] Usuarios capacitados
- [ ] Datos de prueba cargados
- [ ] Feedback recolectado
- [ ] Plan de soporte definido

---

## 🎉 ¡Éxito!

Con esta documentación tienes todo lo necesario para desarrollar un sistema moderno, robusto y escalable. Sigue el plan, mantén la calidad del código, y comunica cualquier bloqueador o cambio necesario.

**¡Mucha suerte con el desarrollo!** 🚀

---

**Versión**: 1.0  
**Última actualización**: Diciembre 2025  
**Documentos relacionados**: 
- 01_ANALISIS_SISTEMA_LEGACY.md
- 02_ESQUEMA_BASE_DE_DATOS.md
- 03_PLAN_DE_MIGRACION.md
- 04_ESPECIFICACIONES_FUNCIONALES.md
