<?php
/**
 * Configuración global del proyecto DBViewer
 * 
 * Este archivo contiene configuraciones que pueden ser modificadas
 * según las necesidades del entorno de desarrollo o producción.
 */

// Configuración de la aplicación
define('APP_NAME', 'DBViewer');
define('APP_VERSION', '1.0.0');
define('APP_DESCRIPTION', 'Visualizador y Gestor de Base de Datos PostgreSQL');

// Configuración de seguridad
define('MAX_ROWS_DISPLAY', 1000); // Máximo número de filas a mostrar
define('ALLOWED_ORIGINS', ['*']); // Orígenes permitidos para CORS

// Configuración de base de datos
define('DB_DEFAULT_HOST', 'localhost');
define('DB_DEFAULT_PORT', '5432');
define('DB_TIMEOUT', 30); // Timeout de conexión en segundos

// Configuración de logging (opcional)
define('ENABLE_LOGGING', false);
define('LOG_FILE', 'dbviewer.log');

// Configuración de sesión
define('SESSION_TIMEOUT', 3600); // 1 hora en segundos

// Configuración de archivos temporales
define('TEMP_DIR', sys_get_temp_dir() . '/dbviewer/');

// Función para crear directorio temporal si no existe
if (!file_exists(TEMP_DIR)) {
    mkdir(TEMP_DIR, 0755, true);
}

// Función para logging
function logMessage($message, $level = 'INFO') {
    if (ENABLE_LOGGING) {
        $timestamp = date('Y-m-d H:i:s');
        $logEntry = "[$timestamp] [$level] $message" . PHP_EOL;
        file_put_contents(LOG_FILE, $logEntry, FILE_APPEND | LOCK_EX);
    }
}

// Función para validar origen de la petición
function validateOrigin() {
    if (in_array('*', ALLOWED_ORIGINS)) {
        return true;
    }
    
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    return in_array($origin, ALLOWED_ORIGINS);
}

// Función para limpiar datos de entrada
function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// Función para validar parámetros de conexión
function validateConnectionParams($params) {
    $required = ['host', 'port', 'username', 'password', 'database', 'table'];
    
    foreach ($required as $field) {
        if (empty($params[$field])) {
            return false;
        }
    }
    
    // Validar que el puerto sea numérico
    if (!is_numeric($params['port']) || $params['port'] < 1 || $params['port'] > 65535) {
        return false;
    }
    
    return true;
}

// Función para generar respuesta JSON estándar
function jsonResponse($success, $message, $data = null, $debug = null) {
    $response = [
        'success' => $success,
        'message' => $message,
        'timestamp' => date('c')
    ];
    
    if ($data !== null) {
        $response['data'] = $data;
    }
    
    if ($debug !== null && defined('ENABLE_LOGGING') && ENABLE_LOGGING) {
        $response['debug'] = $debug;
    }
    
    return json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
}

// Función para manejar errores de PDO
function handlePDOError($e) {
    $error_message = $e->getMessage();
    
    // Mensajes de error más amigables
    if (strpos($error_message, 'connection') !== false) {
        return 'No se pudo conectar al servidor PostgreSQL. Verifica la IP, puerto y credenciales.';
    } elseif (strpos($error_message, 'authentication') !== false) {
        return 'Error de autenticación. Verifica el usuario y contraseña.';
    } elseif (strpos($error_message, 'database') !== false) {
        return 'La base de datos especificada no existe o no tienes permisos para acceder.';
    } elseif (strpos($error_message, 'table') !== false) {
        return 'Error al acceder a la tabla. Verifica que exista y tengas permisos.';
    } elseif (strpos($error_message, 'permission') !== false) {
        return 'No tienes permisos para realizar esta operación en la tabla.';
    } elseif (strpos($error_message, 'syntax') !== false) {
        return 'Error de sintaxis en la consulta SQL.';
    } elseif (strpos($error_message, 'constraint') !== false) {
        return 'Error de restricción de base de datos. Verifica los datos ingresados.';
    }
    
    return 'Error de base de datos: ' . $error_message;
}

// Función para limpiar archivos temporales antiguos
function cleanupTempFiles() {
    $files = glob(TEMP_DIR . '*');
    $now = time();
    
    foreach ($files as $file) {
        if (is_file($file)) {
            if ($now - filemtime($file) >= 86400) { // 24 horas
                unlink($file);
            }
        }
    }
}

// Ejecutar limpieza de archivos temporales
cleanupTempFiles();
?>
