# Base de Datos: SAGIF

## Tablas Principales

### Tabla: assets
- id (BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY)
- marca (VARCHAR(255) NOT NULL)
- modelo (VARCHAR(255) NOT NULL)
- etiqueta (VARCHAR(255) NULL)
- serial (VARCHAR(255) NOT NULL)
- so (VARCHAR(255) NULL)
- numero_reporte (VARCHAR(255) NULL)
- cap_dd (VARCHAR(255) NULL)
- memoria_ram (VARCHAR(255) NULL)
- procesador (VARCHAR(255) NULL)
- mac_address (VARCHAR(255) NULL)
- created_at (TIMESTAMP NULL)
- updated_at (TIMESTAMP NULL)

### Tabla: maintenances
- id (BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY)
- asset_id (BIGINT UNSIGNED NOT NULL, FOREIGN KEY REFERENCES assets(id) ON DELETE CASCADE)
- tipo (VARCHAR(255) NULL)
- analista (VARCHAR(255) NULL)
- componentes_reemplazados (TEXT NULL)
- evaluacion (TEXT NULL)
- created_at (TIMESTAMP NULL)
- updated_at (TIMESTAMP NULL)

### Tabla: inventories
- id (BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY)
- asset_id (BIGINT UNSIGNED NOT NULL, FOREIGN KEY REFERENCES assets(id) ON DELETE CASCADE)
- condicion_fisica (VARCHAR(255) NULL)
- estado (VARCHAR(255) NULL)
- para (VARCHAR(255) NULL)
- numero_reporte (VARCHAR(255) NULL)
- diagnostico (TEXT NULL)
- created_at (TIMESTAMP NULL)
- updated_at (TIMESTAMP NULL)

### Tabla: locations
- id (BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY)
- asset_id (BIGINT UNSIGNED NOT NULL, FOREIGN KEY REFERENCES assets(id) ON DELETE CASCADE)
- zona (VARCHAR(255) NULL)
- area (VARCHAR(255) NULL)
- localidad (VARCHAR(255) NULL)
- direccion (VARCHAR(255) NULL)
- created_at (TIMESTAMP NULL)
- updated_at (TIMESTAMP NULL)

### Tabla: responsibles
- id (BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY)
- asset_id (BIGINT UNSIGNED NULL, FOREIGN KEY REFERENCES assets(id) ON DELETE CASCADE)
- nombre (VARCHAR(255) NULL)
- cedula_identidad (VARCHAR(255) NULL)
- indicador (VARCHAR(255) NULL)
- departamento (VARCHAR(255) NULL)
- created_at (TIMESTAMP NULL)
- updated_at (TIMESTAMP NULL)

### Tabla: gestions
- id (BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY)
- asset_id (BIGINT UNSIGNED NOT NULL, FOREIGN KEY REFERENCES assets(id) ON DELETE CASCADE)
- indicador (VARCHAR(255) NULL)
- firma (VARCHAR(255) NULL)
- created_at (TIMESTAMP NULL)
- updated_at (TIMESTAMP NULL)
- Nota: Esta tabla se mantiene por si se requiere para historial, aunque se eliminó de la UI.

### Tabla: observations
- id (BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY)
- asset_id (BIGINT UNSIGNED NOT NULL, FOREIGN KEY REFERENCES assets(id) ON DELETE CASCADE)
- observacion (TEXT NULL)
- created_at (TIMESTAMP NULL)
- updated_at (TIMESTAMP NULL)

### Tabla: analyst
- id (BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY)
- indicador (VARCHAR(255) NOT NULL UNIQUE)
- firma (VARCHAR(255) NULL)
- clave (VARCHAR(255) NOT NULL)
- nombre (VARCHAR(255) NULL)
- email (VARCHAR(255) NULL)
- gerencia (VARCHAR(255) NULL)
- registro_inicio_sesion (TIMESTAMP NULL)
- created_at (TIMESTAMP NULL)
- updated_at (TIMESTAMP NULL)

### Tabla: roles
- id (BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY)
- name (VARCHAR(255) NOT NULL UNIQUE)
- description (TEXT NULL)
- is_active (TINYINT(1) DEFAULT 1)
- created_at (TIMESTAMP NULL)
- updated_at (TIMESTAMP NULL)

### Tabla: analyst_roles
- id (BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY)
- analyst_id (BIGINT UNSIGNED NOT NULL, FOREIGN KEY REFERENCES analyst(id) ON DELETE CASCADE)
- role_id (BIGINT UNSIGNED NOT NULL, FOREIGN KEY REFERENCES roles(id) ON DELETE CASCADE)
- created_at (TIMESTAMP NULL)
- updated_at (TIMESTAMP NULL)

### Tabla: reports
- id (BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY)
- analyst_id (BIGINT UNSIGNED NOT NULL, FOREIGN KEY REFERENCES analyst(id) ON DELETE CASCADE)
- report_name (VARCHAR(255) NOT NULL)
- report_type (VARCHAR(100) NULL)
- file_path (VARCHAR(500) NULL)
- data (LONGTEXT NULL)
- created_at (TIMESTAMP NULL)
- updated_at (TIMESTAMP NULL)

### Tabla: permissions
- id (BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY)
- name (VARCHAR(255) NOT NULL UNIQUE)
- description (TEXT NULL)
- created_at (TIMESTAMP NULL)
- updated_at (TIMESTAMP NULL)

### Tabla: role_permissions
- id (BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY)
- role_id (BIGINT UNSIGNED NOT NULL, FOREIGN KEY REFERENCES roles(id) ON DELETE CASCADE)
- permission_id (BIGINT UNSIGNED NOT NULL, FOREIGN KEY REFERENCES permissions(id) ON DELETE CASCADE)
- created_at (TIMESTAMP NULL)
- updated_at (TIMESTAMP NULL)

### Tabla: analyst_sessions
- id (BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY)
- analyst_id (BIGINT UNSIGNED NOT NULL, FOREIGN KEY REFERENCES analyst(id) ON DELETE CASCADE)
- login_at (TIMESTAMP NOT NULL)
- logout_at (TIMESTAMP NULL)
- created_at (TIMESTAMP NULL)
- updated_at (TIMESTAMP NULL)

## Relaciones
- assets (1) → (N) maintenances, inventories, locations, responsibles, gestions, observations
- analyst (1) → (N) analyst_roles, reports, analyst_sessions
- roles (1) → (N) analyst_roles, role_permissions
- permissions (1) → (N) role_permissions

## Notas Adicionales
- La tabla 'analyst' no tiene asset_id, es independiente.
- Se añadieron tablas permissions, role_permissions y analyst_sessions para un mejor manejo de permisos y sesiones.
- El campo is_active en roles permite activar/desactivar roles.
- Para seguridad, hashear las claves en analyst.
- Posiblemente añadir índices en campos frecuentemente consultados como asset_id, analyst_id, etc.
- Considerar implementar soft deletes en tablas críticas.
