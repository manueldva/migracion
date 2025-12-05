# Esquema de Base de Datos - Sistema Legacy

## 📊 Diagrama de Relaciones (ERD)

```mermaid
erDiagram
    CLIENTS ||--o{ RECEPTIONS : "tiene"
    CLIENTS }o--|| COMES : "proviene de"
    RECEPTIONS }o--|| EQUIPMENT : "tipo"
    RECEPTIONS }o--|| REASONS : "motivo"
    RECEPTIONS }o--|| COMES : "fuente"
    RECEPTIONS ||--o| DELIVERIES : "genera"
    PRODUCTS }o--o| PRODUCTTYPES : "categoría"
    
    CLIENTS {
        int id PK
        string name
        string address
        string cellPhone
        string phone
        string email
        int come_id FK
        timestamp created_at
        timestamp updated_at
    }
    
    RECEPTIONS {
        int id PK
        int client_id FK
        int equipment_id FK
        string description
        int reason_id FK
        string concept
        enum status
        string file
        string imei
        decimal budget
        string drums
        string model
        string battery
        string charge
        int come_id FK
        string ignition
        string keycode
        timestamp created_at
        timestamp updated_at
    }
    
    DELIVERIES {
        int id PK
        int reception_id FK "UNIQUE"
        timestamp deliverDate
        decimal workPrice
        string workDone
        string file
        string observationCost
        decimal cost
        enum repaired
        string salecondition
        decimal discount
        string status
        timestamp created_at
        timestamp updated_at
    }
    
    EQUIPMENT {
        int id PK
        string description
        timestamp created_at
        timestamp updated_at
    }
    
    REASONS {
        int id PK
        string description
        timestamp created_at
        timestamp updated_at
    }
    
    COMES {
        int id PK
        string description
        timestamp created_at
        timestamp updated_at
    }
    
    PRODUCTS {
        int id PK
        int producttype_id FK
        string description
        decimal price
        decimal price2
        int stock
        timestamp created_at
        timestamp updated_at
    }
    
    PRODUCTTYPES {
        int id PK
        string description
        timestamp created_at
        timestamp updated_at
    }
    
    EMPRESAS {
        int id PK
        string nombre
        string direccion
        string cuit
        string ingresosbrutos
        timestamp inicioactividades
        string file
        string cellPhone
        string phone
        text observations
        text warranty
        text observationguarantee
        string letras
        timestamp created_at
        timestamp updated_at
    }
    
    USERS {
        int id PK
        string name
        string email "UNIQUE"
        string password
        string remember_token
        timestamp created_at
        timestamp updated_at
    }
```

---

## 🗂️ Tablas Detalladas

### Tabla: `clients`
**Propósito**: Almacenar información de clientes del taller

| Campo | Tipo | Restricciones | Descripción |
|-------|------|---------------|-------------|
| id | INT | PK, AUTO_INCREMENT | Identificador único |
| name | VARCHAR(128) | NOT NULL | Nombre del cliente |
| address | VARCHAR(256) | NOT NULL | Dirección |
| cellPhone | VARCHAR(20) | NOT NULL | Teléfono celular |
| phone | VARCHAR(20) | NULLABLE | Teléfono fijo |
| email | VARCHAR(128) | NULLABLE | Correo electrónico |
| come_id | INT | FK → comes.id, NULLABLE | Fuente de publicidad |
| created_at | TIMESTAMP | | Fecha de creación |
| updated_at | TIMESTAMP | | Fecha de actualización |

**Índices**:
- PRIMARY KEY (id)
- FOREIGN KEY (come_id) REFERENCES comes(id) ON DELETE CASCADE ON UPDATE CASCADE

**Relaciones**:
- 1:N con `receptions`
- N:1 con `comes`

---

### Tabla: `receptions`
**Propósito**: Registrar equipos recibidos para reparación

| Campo | Tipo | Restricciones | Descripción |
|-------|------|---------------|-------------|
| id | INT | PK, AUTO_INCREMENT | Número de orden |
| client_id | INT | FK → clients.id, NOT NULL | Cliente propietario |
| equipment_id | INT | FK → equipment.id, NOT NULL | Tipo de equipo |
| description | VARCHAR(512) | NOT NULL | Descripción del problema |
| reason_id | INT | FK → reasons.id, NOT NULL | Motivo de ingreso |
| concept | VARCHAR(4000) | NULLABLE | Observaciones/Concepto |
| status | ENUM | NOT NULL, DEFAULT 'WAITING' | Estado actual |
| file | VARCHAR(128) | NULLABLE | Ruta de imagen del equipo |
| imei | VARCHAR | NULLABLE | IMEI del dispositivo |
| budget | DECIMAL | NULLABLE | Presupuesto estimado |
| drums | VARCHAR | NULLABLE | Accesorios incluidos |
| model | VARCHAR | NULLABLE | Modelo del equipo |
| battery | VARCHAR | NULLABLE | Estado de batería |
| charge | VARCHAR | NULLABLE | Cargador incluido |
| come_id | INT | FK → comes.id, NULLABLE | Fuente de publicidad |
| ignition | VARCHAR | NULLABLE | ¿Enciende? |
| keycode | VARCHAR | NULLABLE | Código de desbloqueo |
| created_at | TIMESTAMP | | Fecha de recepción |
| updated_at | TIMESTAMP | | Última actualización |

**Valores de ENUM `status`**:
- `WAITING` - En espera de revisión
- `PROCESS` - En proceso de diagnóstico/reparación
- `RECEIVED` - Recibido (aparentemente en desuso)
- `REPAIRING` - Reparado/Entregado

**Índices**:
- PRIMARY KEY (id)
- FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE ON UPDATE CASCADE
- FOREIGN KEY (equipment_id) REFERENCES equipment(id) ON DELETE CASCADE ON UPDATE CASCADE
- FOREIGN KEY (reason_id) REFERENCES reasons(id) ON DELETE CASCADE ON UPDATE CASCADE
- FOREIGN KEY (come_id) REFERENCES comes(id) ON DELETE CASCADE ON UPDATE CASCADE
- INDEX (status) - Para filtros frecuentes
- INDEX (created_at) - Para ordenamiento

**Relaciones**:
- N:1 con `clients`
- N:1 con `equipment`
- N:1 con `reasons`
- N:1 con `comes`
- 1:1 con `deliveries`

---

### Tabla: `deliveries`
**Propósito**: Registrar entregas de equipos reparados

| Campo | Tipo | Restricciones | Descripción |
|-------|------|---------------|-------------|
| id | INT | PK, AUTO_INCREMENT | Identificador único |
| reception_id | INT | FK → receptions.id, UNIQUE, NOT NULL | Recepción asociada |
| deliverDate | TIMESTAMP | NOT NULL | Fecha de entrega |
| workPrice | DECIMAL(12,2) | NOT NULL, DEFAULT 0 | Precio del servicio |
| workDone | VARCHAR(4000) | NOT NULL | Trabajo realizado |
| file | VARCHAR(128) | NULLABLE | Archivo adjunto (no usado) |
| observationCost | VARCHAR | NULLABLE | Observaciones de costo |
| cost | DECIMAL | NULLABLE | Costo de repuestos |
| repaired | ENUM | NULLABLE | ¿Se reparó? |
| salecondition | VARCHAR | NULLABLE | Condición de venta |
| discount | DECIMAL | NULLABLE | Descuento aplicado |
| status | VARCHAR | NULLABLE | Estado de impresión |
| created_at | TIMESTAMP | | Fecha de creación |
| updated_at | TIMESTAMP | | Última actualización |

**Valores de ENUM `repaired`**:
- `YES` - Equipo reparado exitosamente
- `NOT` - No se pudo reparar

**Índices**:
- PRIMARY KEY (id)
- UNIQUE (reception_id)
- FOREIGN KEY (reception_id) REFERENCES receptions(id) ON DELETE CASCADE ON UPDATE CASCADE
- INDEX (deliverDate) - Para reportes por fecha

**Relaciones**:
- 1:1 con `receptions`

**Regla de Negocio**:
- Solo puede existir una entrega por recepción (UNIQUE constraint)

---

### Tabla: `equipment`
**Propósito**: Catálogo de tipos de equipos

| Campo | Tipo | Restricciones | Descripción |
|-------|------|---------------|-------------|
| id | INT | PK, AUTO_INCREMENT | Identificador único |
| description | VARCHAR | NOT NULL | Nombre del tipo de equipo |
| created_at | TIMESTAMP | | Fecha de creación |
| updated_at | TIMESTAMP | | Última actualización |

**Ejemplos de datos**:
- Notebook
- PC de Escritorio
- Tablet
- Celular
- Impresora
- Monitor

**Relaciones**:
- 1:N con `receptions`

---

### Tabla: `reasons`
**Propósito**: Catálogo de motivos de ingreso

| Campo | Tipo | Restricciones | Descripción |
|-------|------|---------------|-------------|
| id | INT | PK, AUTO_INCREMENT | Identificador único |
| description | VARCHAR | NOT NULL | Descripción del motivo |
| created_at | TIMESTAMP | | Fecha de creación |
| updated_at | TIMESTAMP | | Última actualización |

**Ejemplos de datos**:
- Reparación
- Mantenimiento
- Diagnóstico
- Instalación de Software
- Limpieza
- Actualización

**Relaciones**:
- 1:N con `receptions`

---

### Tabla: `comes`
**Propósito**: Catálogo de fuentes de publicidad/marketing

| Campo | Tipo | Restricciones | Descripción |
|-------|------|---------------|-------------|
| id | INT | PK, AUTO_INCREMENT | Identificador único |
| description | VARCHAR | NOT NULL | Nombre de la fuente |
| created_at | TIMESTAMP | | Fecha de creación |
| updated_at | TIMESTAMP | | Última actualización |

**Ejemplos de datos**:
- Facebook
- Google
- Recomendación
- Cartel en la calle
- Instagram
- Volante

**Relaciones**:
- 1:N con `clients`
- 1:N con `receptions`

**Uso**: Tracking de efectividad de campañas publicitarias

---

### Tabla: `products`
**Propósito**: Inventario de productos para venta

| Campo | Tipo | Restricciones | Descripción |
|-------|------|---------------|-------------|
| id | INT | PK, AUTO_INCREMENT | Identificador único |
| producttype_id | INT | FK → producttypes.id, NULLABLE | Categoría del producto |
| description | VARCHAR(1000) | NOT NULL | Descripción del producto |
| price | DECIMAL(12,2) | NULLABLE, DEFAULT 0 | Precio de venta 1 |
| price2 | DECIMAL(12,2) | NULLABLE | Precio de venta 2 |
| stock | INT | NULLABLE, DEFAULT 0 | Cantidad en stock |
| created_at | TIMESTAMP | | Fecha de creación |
| updated_at | TIMESTAMP | | Última actualización |

**Índices**:
- PRIMARY KEY (id)
- FOREIGN KEY (producttype_id) REFERENCES producttypes(id) ON DELETE CASCADE ON UPDATE CASCADE
- INDEX (producttype_id) - Para filtros por categoría

**Relaciones**:
- N:1 con `producttypes`

**Nota**: Sistema de doble precio permite manejar precio público y precio mayorista

---

### Tabla: `producttypes`
**Propósito**: Categorías de productos

| Campo | Tipo | Restricciones | Descripción |
|-------|------|---------------|-------------|
| id | INT | PK, AUTO_INCREMENT | Identificador único |
| description | VARCHAR | NOT NULL | Nombre de la categoría |
| created_at | TIMESTAMP | | Fecha de creación |
| updated_at | TIMESTAMP | | Última actualización |

**Ejemplos de datos**:
- Accesorios
- Repuestos
- Periféricos
- Software
- Consumibles

**Relaciones**:
- 1:N con `products`

---

### Tabla: `empresas`
**Propósito**: Configuración de datos de la empresa (registro único)

| Campo | Tipo | Restricciones | Descripción |
|-------|------|---------------|-------------|
| id | INT | PK, AUTO_INCREMENT | Identificador único |
| nombre | VARCHAR(400) | NULLABLE | Nombre de la empresa |
| direccion | VARCHAR(500) | NULLABLE | Dirección fiscal |
| cuit | VARCHAR(30) | NULLABLE | CUIT/RUT |
| ingresosbrutos | VARCHAR(30) | NULLABLE | Número de ingresos brutos |
| inicioactividades | TIMESTAMP | NULLABLE | Fecha de inicio de actividades |
| file | VARCHAR | NULLABLE | Logo de la empresa |
| cellPhone | VARCHAR | NULLABLE | Teléfono celular |
| phone | VARCHAR | NULLABLE | Teléfono fijo |
| observations | TEXT | NULLABLE | Observaciones generales |
| warranty | TEXT | NULLABLE | Texto de garantía |
| observationguarantee | TEXT | NULLABLE | Observaciones de garantía |
| letras | VARCHAR | NULLABLE | Prefijo para numeración |
| created_at | TIMESTAMP | | Fecha de creación |
| updated_at | TIMESTAMP | | Última actualización |

**Uso**: 
- Datos para encabezados de PDFs
- Información de contacto en comprobantes
- Textos legales de garantía

**Nota**: Tabla de configuración única (solo debe existir 1 registro)

---

### Tabla: `users`
**Propósito**: Usuarios del sistema

| Campo | Tipo | Restricciones | Descripción |
|-------|------|---------------|-------------|
| id | INT | PK, AUTO_INCREMENT | Identificador único |
| name | VARCHAR | NOT NULL | Nombre del usuario |
| email | VARCHAR | UNIQUE, NOT NULL | Correo electrónico |
| password | VARCHAR | NOT NULL | Contraseña hasheada |
| remember_token | VARCHAR | NULLABLE | Token de sesión |
| created_at | TIMESTAMP | | Fecha de creación |
| updated_at | TIMESTAMP | | Última actualización |

**Índices**:
- PRIMARY KEY (id)
- UNIQUE (email)

---

## 📈 Estadísticas de la Base de Datos

| Métrica | Valor |
|---------|-------|
| Total de tablas | 10 |
| Tablas transaccionales | 3 (clients, receptions, deliveries) |
| Tablas de catálogo | 5 (equipment, reasons, comes, producttypes, empresas) |
| Tablas de inventario | 1 (products) |
| Tablas de sistema | 2 (users, password_resets) |
| Total de relaciones FK | 9 |
| Campos con índices | ~15 |

---

## 🔗 Integridad Referencial

### Cascadas Configuradas

Todas las foreign keys están configuradas con:
- `ON DELETE CASCADE` - Elimina registros dependientes
- `ON UPDATE CASCADE` - Actualiza claves foráneas automáticamente

**Implicaciones**:
- ✅ Mantiene integridad automáticamente
- ⚠️ Eliminaciones en cascada pueden ser peligrosas
- 💡 Recomendación: Implementar soft deletes en migración

---

## 🚨 Problemas Identificados en el Esquema

### 1. Falta de Soft Deletes
- ❌ No hay columna `deleted_at` en ninguna tabla
- 💡 Solución: Agregar soft deletes en Laravel 12

### 2. Falta de Índices Optimizados
- ❌ No hay índices en campos de búsqueda frecuente
- 💡 Solución: Agregar índices en:
  - `clients.name`
  - `receptions.status`
  - `deliveries.deliverDate`
  - `products.description`

### 3. Tipos de Datos Inconsistentes
- ❌ Campos como `drums`, `battery`, `charge` son VARCHAR sin límite
- 💡 Solución: Normalizar o definir límites claros

### 4. Estado 'RECEIVED' Sin Uso
- ❌ El estado existe en el ENUM pero no se utiliza en el código
- 💡 Solución: Eliminar o documentar su propósito

### 5. Campo `file` en Deliveries
- ❌ Existe pero nunca se utiliza
- 💡 Solución: Eliminar o implementar funcionalidad

### 6. Falta de Auditoría
- ❌ No hay registro de quién creó/modificó registros
- 💡 Solución: Agregar `created_by`, `updated_by`

### 7. Tabla Empresas Sin Restricción Única
- ❌ Debería ser singleton pero no hay constraint
- 💡 Solución: Implementar lógica de aplicación o trigger

---

## 💾 Tamaño Estimado de Datos

Basado en un taller promedio:

| Tabla | Registros/Año | Crecimiento |
|-------|---------------|-------------|
| clients | 500-1000 | Acumulativo |
| receptions | 1000-2000 | Acumulativo |
| deliveries | 800-1600 | Acumulativo |
| products | 50-200 | Estable |
| equipment | 10-20 | Estable |
| reasons | 5-10 | Estable |
| comes | 5-15 | Estable |
| producttypes | 5-15 | Estable |

**Proyección a 5 años**: ~15,000 recepciones, ~12,000 entregas, ~3,000 clientes

---

## 🎯 Recomendaciones para Migración

### 1. Normalización
- Separar `drums`, `battery`, `charge` en tabla de accesorios
- Crear tabla de estados de recepción con descripción

### 2. Nuevas Tablas Necesarias
- `payments` - Registro de pagos
- `invoices` - Facturación
- `sales` - Ventas de productos
- `inventory_movements` - Movimientos de stock
- `audit_logs` - Auditoría de cambios
- `notifications` - Notificaciones a clientes

### 3. Optimizaciones
- Agregar índices compuestos
- Implementar particionamiento por fecha
- Configurar soft deletes
- Agregar campos de auditoría

### 4. Seguridad
- Encriptar campos sensibles (IMEI, keycode)
- Agregar políticas de retención de datos
- Implementar backup automático
