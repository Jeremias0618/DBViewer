<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Verificar que sea una petición POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

// Obtener datos JSON del cuerpo de la petición
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(['success' => false, 'message' => 'Datos JSON inválidos']);
    exit;
}

// Verificar que se especifique una acción
if (empty($input['action'])) {
    echo json_encode(['success' => false, 'message' => 'Acción requerida']);
    exit;
}

$action = $input['action'];

switch ($action) {
    case 'connect':
        handleConnection($input);
        break;
    case 'getTableData':
        handleGetTableData($input);
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Acción no válida']);
        break;
}

function handleConnection($input) {
    // Validar campos requeridos para conexión
    $required_fields = ['host', 'port', 'username', 'password', 'database'];
    foreach ($required_fields as $field) {
        if (empty($input[$field])) {
            echo json_encode(['success' => false, 'message' => "Campo requerido: $field"]);
            exit;
        }
    }

    // Parámetros de conexión
    $host = $input['host'];
    $port = $input['port'];
    $username = $input['username'];
    $password = $input['password'];
    $database = $input['database'];

    try {
        // Crear string de conexión
        $dsn = "pgsql:host=$host;port=$port;dbname=$database;user=$username;password=$password";
        
        // Crear conexión PDO
        $pdo = new PDO($dsn);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Obtener lista de tablas disponibles
        $stmt = $pdo->prepare("
            SELECT 
                table_name,
                table_type,
                CASE 
                    WHEN table_type = 'BASE TABLE' THEN 'Tabla'
                    WHEN table_type = 'VIEW' THEN 'Vista'
                    ELSE table_type
                END as display_type
            FROM information_schema.tables 
            WHERE table_schema = 'public' 
            ORDER BY table_type, table_name
        ");
        $stmt->execute();
        $tables = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Cerrar conexión
        $pdo = null;
        
        // Devolver respuesta exitosa con las tablas
        echo json_encode([
            'success' => true,
            'tables' => $tables,
            'message' => 'Conexión exitosa. Se encontraron ' . count($tables) . ' tablas/vistas.'
        ]);
        
    } catch (PDOException $e) {
        // Error de conexión
        $error_message = $e->getMessage();
        
        // Mensajes de error más amigables
        if (strpos($error_message, 'connection') !== false) {
            $error_message = 'No se pudo conectar al servidor PostgreSQL. Verifica la IP, puerto y credenciales.';
        } elseif (strpos($error_message, 'authentication') !== false) {
            $error_message = 'Error de autenticación. Verifica el usuario y contraseña.';
        } elseif (strpos($error_message, 'database') !== false) {
            $error_message = 'La base de datos especificada no existe o no tienes permisos para acceder.';
        }
        
        echo json_encode([
            'success' => false, 
            'message' => $error_message,
            'debug' => $e->getMessage()
        ]);
        
    } catch (Exception $e) {
        // Error general
        echo json_encode([
            'success' => false, 
            'message' => 'Error inesperado: ' . $e->getMessage()
        ]);
    }
}

function handleGetTableData($input) {
    // Validar campos requeridos
    $required_fields = ['host', 'port', 'username', 'password', 'database', 'table'];
    foreach ($required_fields as $field) {
        if (empty($input[$field])) {
            echo json_encode(['success' => false, 'message' => "Campo requerido: $field"]);
            exit;
        }
    }

    // Parámetros de conexión
    $host = $input['host'];
    $port = $input['port'];
    $username = $input['username'];
    $password = $input['password'];
    $database = $input['database'];
    $table = $input['table'];

    try {
        // Crear string de conexión
        $dsn = "pgsql:host=$host;port=$port;dbname=$database;user=$username;password=$password";
        
        // Crear conexión PDO
        $pdo = new PDO($dsn);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Verificar que la tabla existe
        $stmt = $pdo->prepare("SELECT EXISTS (SELECT FROM information_schema.tables WHERE table_name = ?)");
        $stmt->execute([$table]);
        
        if (!$stmt->fetchColumn()) {
            echo json_encode(['success' => false, 'message' => "La tabla '$table' no existe en la base de datos"]);
            exit;
        }
        
        // Obtener estructura de la tabla
        $stmt = $pdo->prepare("
            SELECT column_name, data_type, is_nullable, column_default
            FROM information_schema.columns 
            WHERE table_name = ? 
            ORDER BY ordinal_position
        ");
        $stmt->execute([$table]);
        $structure = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Obtener datos de la tabla (limitado a 1000 filas para rendimiento)
        $stmt = $pdo->prepare("SELECT * FROM \"$table\" LIMIT 1000");
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Obtener información adicional de la tabla
        $stmt = $pdo->prepare("
            SELECT 
                COUNT(*) as total_rows,
                pg_size_pretty(pg_total_relation_size(?)) as table_size
            FROM \"$table\"
        ");
        $stmt->execute([$table]);
        $tableInfo = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Cerrar conexión
        $pdo = null;
        
        // Devolver respuesta exitosa
        echo json_encode([
            'success' => true,
            'data' => $data,
            'structure' => $structure,
            'tableInfo' => [
                'name' => $table,
                'totalRows' => $tableInfo['total_rows'],
                'displayedRows' => count($data),
                'tableSize' => $tableInfo['table_size']
            ],
            'message' => 'Datos de la tabla cargados correctamente'
        ]);
        
    } catch (PDOException $e) {
        // Error de conexión
        $error_message = $e->getMessage();
        
        // Mensajes de error más amigables
        if (strpos($error_message, 'connection') !== false) {
            $error_message = 'No se pudo conectar al servidor PostgreSQL. Verifica la IP, puerto y credenciales.';
        } elseif (strpos($error_message, 'authentication') !== false) {
            $error_message = 'Error de autenticación. Verifica el usuario y contraseña.';
        } elseif (strpos($error_message, 'database') !== false) {
            $error_message = 'La base de datos especificada no existe o no tienes permisos para acceder.';
        } elseif (strpos($error_message, 'table') !== false) {
            $error_message = 'Error al acceder a la tabla. Verifica que exista y tengas permisos.';
        } elseif (strpos($error_message, 'permission') !== false) {
            $error_message = 'No tienes permisos para acceder a esta tabla.';
        }
        
        echo json_encode([
            'success' => false, 
            'message' => $error_message,
            'debug' => $e->getMessage()
        ]);
        
    } catch (Exception $e) {
        // Error general
        echo json_encode([
            'success' => false, 
            'message' => 'Error inesperado: ' . $e->getMessage()
        ]);
    }
}
?>
