# Manual de Usuario - Sistema SAGIF

## Introducción

El Sistema SAGIF es una aplicación web desarrollada en Laravel para la gestión integral de inventarios, activos, usuarios y reportes. Permite administrar activos, realizar mantenimientos, gestionar usuarios y roles, y generar reportes detallados.

### Características Principales
- Gestión de usuarios y roles con permisos.
- Inventario de activos con ubicaciones y responsables.
- Registro de mantenimientos y observaciones.
- Generación de reportes en PDF.
- Interfaz responsive con Tailwind CSS.

## Requisitos del Sistema
- Navegador web moderno (Chrome, Firefox, Edge).
- Conexión a internet (opcional, ya que funciona offline).
- Servidor web (XAMPP recomendado para desarrollo local).

## Instalación y Configuración
1. Asegúrate de tener XAMPP instalado y corriendo.
2. Clona o descarga el proyecto en `c:\xampp\htdocs\sagif-laravel`.
3. Ejecuta `composer install` para instalar dependencias de PHP.
4. Ejecuta `npm install` y `npm run build` para compilar assets.
5. Configura el archivo `.env` con la base de datos.
6. Ejecuta `php artisan migrate` para crear las tablas.
7. Ejecuta `php artisan db:seed` para poblar datos iniciales.
8. Accede a `http://localhost/sagif-laravel/public` en tu navegador.

## Inicio de Sesión
1. Abre la aplicación en tu navegador.
2. En la página de login, ingresa tu email y contraseña.
3. Haz clic en "Iniciar Sesión".
4. Si es tu primera vez, usa las credenciales del administrador (consulta con el administrador del sistema).

## Navegación Principal
Después de iniciar sesión, verás el dashboard principal con un menú lateral que incluye:
- **Dashboard**: Vista general del sistema.
- **Usuarios**: Gestión de usuarios.
- **Roles**: Gestión de roles y permisos.
- **Reportes**: Generación y visualización de reportes.
- **Biblioteca/Cartelera**: Secciones adicionales (si aplican).

## Gestión de Usuarios
### Ver Usuarios
1. Desde el menú lateral, selecciona "Usuarios".
2. Verás una lista de todos los usuarios registrados.
3. Puedes buscar usuarios por nombre o email.

### Agregar Usuario
1. En la página de Usuarios, haz clic en "Agregar Usuario".
2. Completa el formulario:
   - Nombre
   - Email
   - Contraseña
   - Confirmar contraseña
   - Selecciona roles
3. Haz clic en "Guardar".

### Editar Usuario
1. En la lista de usuarios, haz clic en "Editar" junto al usuario deseado.
2. Modifica los campos necesarios.
3. Haz clic en "Actualizar".

### Eliminar Usuario
1. En la lista de usuarios, haz clic en "Eliminar" junto al usuario.
2. Confirma la eliminación en el popup.

## Gestión de Roles
### Ver Roles
1. Desde el menú lateral, selecciona "Roles".
2. Verás una lista de roles con su estado (Activo/Inactivo).

### Crear Rol
1. Haz clic en "Agregar Rol".
2. Ingresa el nombre del rol.
3. Selecciona los permisos asociados.
4. Haz clic en "Guardar".

### Editar Rol
1. Haz clic en "Editar" en la lista de roles.
2. Modifica nombre y permisos.
3. Haz clic en "Actualizar".

### Cambiar Estado del Rol
1. Haz clic en "Estado" para activar/desactivar el rol.

### Eliminar Rol
1. Haz clic en "Eliminar" y confirma.

## Gestión de Activos
### Ver Activos
1. Accede a la sección de inventario (dependiendo de la configuración).
2. Verás una lista de activos con detalles como ubicación, responsable, etc.

### Agregar Activo
1. Haz clic en "Agregar Activo".
2. Completa los detalles: nombre, descripción, ubicación, responsable, etc.
3. Haz clic en "Guardar".

### Editar Activo
1. Selecciona "Editar" en la lista.
2. Modifica los campos.
3. Guarda los cambios.

### Registrar Mantenimiento
1. En el detalle del activo, selecciona "Agregar Mantenimiento".
2. Ingresa fecha, descripción, etc.
3. Guarda.

## Creación de Fichas
### Generar Ficha de Activo
1. Ve a la sección de "Ficha" o selecciona un activo específico.
2. Haz clic en "Generar Ficha" o "Imprimir Ficha".
3. La ficha se abrirá en una nueva ventana o se descargará como PDF.
4. Imprime la ficha desde tu navegador (Ctrl+P) para obtener una versión en papel o PDF.

### Personalizar Ficha
1. Si es necesario, edita los detalles del activo antes de generar la ficha.
2. La ficha incluye información como nombre, descripción, ubicación, responsable, mantenimientos, etc.

## Biblioteca
### Acceder a la Biblioteca
1. Desde el menú lateral, selecciona "Biblioteca".
2. Verás una lista de documentos o archivos disponibles.

### Subir Documento
1. En la página de Biblioteca, haz clic en "Subir Documento" o "Agregar Archivo".
2. Selecciona el archivo desde tu equipo.
3. Ingresa un título, descripción y categoría si es requerido.
4. Haz clic en "Subir".

### Buscar Documentos
1. Usa la barra de búsqueda para encontrar documentos por nombre o descripción.
2. Filtra por categoría o fecha si está disponible.

### Descargar Documento
1. Haz clic en el enlace del documento deseado.
2. El archivo se descargará automáticamente.

### Eliminar Documento
1. Junto a cada documento, haz clic en "Eliminar".
2. Confirma la eliminación.

## Reportes
### Generar Reporte
1. Ve a "Reportes".
2. Selecciona el tipo de reporte (inventario, mantenimientos, etc.).
3. Aplica filtros si es necesario (fecha, ubicación).
4. Haz clic en "Generar".
5. El reporte se descargará en PDF.

### Ver Reportes Guardados
1. Se guardara automaticamente dentro del equipo pero tambien guardara un respaldo dentro de la carpeta del mismo proyecto a traves de esta ruta: C:\xampp\htdocs\sagif-laravel


Este manual está sujeto a actualizaciones. Última actualización: 19 de enero de 2026.