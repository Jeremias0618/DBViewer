# DBViewer - Visualizador de Base de Datos PostgreSQL

## Descripción

DBViewer es una aplicación web desarrollada en PHP que permite visualizar y gestionar datos de bases de datos PostgreSQL de manera intuitiva y eficiente. La aplicación ahora incluye **descubrimiento automático de tablas** y ofrece dos modos de visualización: formato JSON y tabla editable tipo Excel.

## 🆕 **Nuevas Características en v2.0**

- 🔍 **Descubrimiento Automático de Tablas**: La aplicación detecta automáticamente todas las tablas y vistas disponibles
- 🎯 **Selección Intuitiva**: Interfaz visual para elegir la tabla a visualizar
- 📊 **Información de Tablas**: Muestra estadísticas como número de filas y tamaño de tabla
- 🔄 **Navegación Fluida**: Fácil cambio entre diferentes tablas sin reconectar

## Características Principales

- 🔌 **Conexión a PostgreSQL**: Interfaz simple para conectar a cualquier servidor PostgreSQL
- 📋 **Descubrimiento de Tablas**: Lista automática de todas las tablas y vistas disponibles
- 📊 **Visualización JSON**: Muestra los datos en formato JSON legible
- 📋 **Tabla Editable**: Interfaz tipo Excel para editar, añadir y eliminar registros
- 🎨 **Interfaz Moderna**: Diseño responsive con Bootstrap 5 y Font Awesome
- 🔒 **Seguridad**: Validación de entrada y manejo seguro de conexiones
- 📱 **Responsive**: Funciona perfectamente en dispositivos móviles y de escritorio

## Requisitos del Sistema

### Servidor Web
- Apache/Nginx con soporte para PHP
- PHP 7.4 o superior
- Extensión PDO PostgreSQL habilitada

### Base de Datos
- PostgreSQL 9.6 o superior
- Usuario con permisos de lectura/escritura en las tablas

### Extensiones PHP Requeridas
```bash
php-pdo
php-pgsql
php-json
```

## Instalación

### 1. Clonar o Descargar el Proyecto
```bash
git clone [URL_DEL_REPOSITORIO]
cd sdk
```

### 2. Configurar el Servidor Web
Coloca los archivos en tu directorio web (ej: `/var/www/html/` o `htdocs/`)

### 3. Verificar Extensiones PHP
```bash
php -m | grep -E "(pdo|pgsql|json)"
```

### 4. Configurar Permisos
```bash
chmod 755 *.php
chmod 644 *.html
```

### 5. Acceder a la Aplicación
Abre tu navegador y ve a: `http://localhost/sdk/`

## Configuración

### Archivo de Configuración
El archivo `config.php` contiene configuraciones globales que puedes modificar:

```php
// Máximo número de filas a mostrar
define('MAX_ROWS_DISPLAY', 1000);

// Habilitar logging
define('ENABLE_LOGGING', true);

// Orígenes permitidos para CORS
define('ALLOWED_ORIGINS', ['*']);
```

### Configuración de Base de Datos
Los valores por defecto son:
- **IP del Servidor**: localhost
- **Puerto**: 5432
- **Usuario**: (requerido)
- **Contraseña**: (requerida)
- **Base de Datos**: (requerida)

## Uso

### 1. Conexión a la Base de Datos
1. Abre la aplicación en tu navegador
2. Completa los campos de conexión:
   - IP del servidor (por defecto: localhost)
   - Puerto (por defecto: 5432)
   - Usuario y contraseña
   - Nombre de la base de datos
3. Haz clic en "Conectar a la Base de Datos"

### 2. Selección de Tabla
Después de una conexión exitosa:
- La aplicación mostrará automáticamente todas las tablas y vistas disponibles
- Haz clic en la tabla que deseas visualizar
- Haz clic en "Visualizar Tabla" para cargar los datos

### 3. Selección del Formato de Visualización
Después de cargar los datos, selecciona:
- **Formato JSON**: Para ver los datos en formato JSON
- **Tabla Excel**: Para editar los datos en una tabla interactiva

### 4. Gestión de Datos (Modo Tabla)
- **Editar**: Haz clic en cualquier celda y modifica el valor
- **Guardar**: Haz clic en el botón de guardar (💾) para actualizar
- **Eliminar**: Haz clic en el botón de eliminar (🗑️) para borrar la fila
- **Nueva Fila**: Haz clic en "Nueva Fila" para añadir un registro
- **Cambiar Tabla**: Usa "Volver a Seleccionar Tabla" para elegir otra tabla

## Estructura del Proyecto

```
sdk/
├── index.php              # Interfaz principal de usuario
├── db_connect.php         # Manejo de conexiones y descubrimiento de tablas
├── db_operations.php      # Operaciones CRUD (Insert, Update, Delete)
├── config.php             # Configuración global del proyecto
├── database_example.sql   # Base de datos de ejemplo con múltiples tablas
├── README.md              # Este archivo
└── xampp_setup.md         # Guía de configuración para XAMPP
```

## Seguridad

### Características de Seguridad Implementadas
- ✅ Validación de entrada de datos
- ✅ Uso de consultas preparadas (PDO)
- ✅ Sanitización de datos de salida
- ✅ Manejo seguro de errores
- ✅ Headers de seguridad CORS
- ✅ Timeout de conexión configurable
- ✅ Limitación de filas mostradas (1000 por defecto)

### Recomendaciones de Seguridad
1. **En Producción**: Restringe los orígenes permitidos en `config.php`
2. **Usuarios de BD**: Crea usuarios con permisos mínimos necesarios
3. **Firewall**: Restringe el acceso al servidor PostgreSQL
4. **HTTPS**: Usa HTTPS en producción para proteger las credenciales

## Solución de Problemas

### Error de Conexión
- Verifica que PostgreSQL esté ejecutándose
- Confirma la IP y puerto del servidor
- Verifica las credenciales de usuario

### Error de Permisos
- Asegúrate de que el usuario tenga permisos en la base de datos
- Verifica que las tablas existan y sean accesibles

### Error de Extensión PHP
```bash
# En Ubuntu/Debian
sudo apt-get install php-pgsql php-pdo

# En CentOS/RHEL
sudo yum install php-pgsql php-pdo

# En Windows (XAMPP)
# Habilita las extensiones en php.ini
```

### Verificar Estado de PostgreSQL
```bash
# En Linux
sudo systemctl status postgresql

# En Windows
# Verifica que el servicio esté ejecutándose
```

## Personalización

### Modificar el Diseño
El archivo `index.php` contiene CSS personalizado que puedes modificar:
- Colores del tema
- Tipografías
- Espaciado y layout
- Efectos visuales

### Añadir Funcionalidades
- **Exportar a CSV/Excel**: Añade botones de exportación
- **Filtros**: Implementa búsqueda y filtrado de datos
- **Paginación**: Para tablas con muchos registros
- **Validación**: Reglas de validación personalizadas por columna
- **Búsqueda en Tablas**: Filtro de tablas por nombre o tipo

## Base de Datos de Ejemplo

El archivo `database_example.sql` incluye:
- **7 tablas principales**: empleados, departamentos, proyectos, clientes, productos, ventas
- **2 vistas**: empleados_departamento, resumen_ventas
- **2 funciones**: salario_promedio_departamento, estadisticas_ventas_mes
- **Datos de ejemplo**: 10 empleados, 5 departamentos, 5 proyectos, 5 clientes, 5 productos, 5 ventas

## Contribuciones

1. Fork el proyecto
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

## Licencia

Este proyecto está bajo la Licencia MIT. Ver el archivo `LICENSE` para más detalles.

## Soporte

Si encuentras algún problema o tienes preguntas:

1. Revisa la sección de solución de problemas
2. Verifica los logs de error de PHP
3. Abre un issue en el repositorio
4. Contacta al equipo de desarrollo

## Changelog

### Versión 2.0.0
- 🆕 **Descubrimiento automático de tablas**
- 🆕 **Selección visual de tablas**
- 🆕 **Información de estadísticas de tabla**
- 🆕 **Navegación fluida entre tablas**
- ✅ Conexión a PostgreSQL
- ✅ Visualización en formato JSON
- ✅ Tabla editable tipo Excel
- ✅ Operaciones CRUD básicas
- ✅ Interfaz responsive
- ✅ Manejo de errores
- ✅ Configuración personalizable

### Versión 1.0.0
- ✅ Conexión a PostgreSQL
- ✅ Visualización en formato JSON
- ✅ Tabla editable tipo Excel
- ✅ Operaciones CRUD básicas
- ✅ Interfaz responsive
- ✅ Manejo de errores
- ✅ Configuración personalizable

---

**Desarrollado con ❤️ para la comunidad de desarrolladores**
