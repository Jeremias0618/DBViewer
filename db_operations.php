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

// Log de depuración (comentar en producción)
// error_log('DB Operations Input: ' . print_r($input, true));

// Validar campos requeridos
if (empty($input['action']) || empty($input['formData'])) {
    echo json_encode(['success' => false, 'message' => 'Acción y datos de formulario requeridos']);
    exit;
}

$action = $input['action'];
$formData = $input['formData'];

// Validar campos de conexión
$required_fields = ['host', 'port', 'username', 'password', 'database'];
foreach ($required_fields as $field) {
    if (empty($formData[$field])) {
        echo json_encode(['success' => false, 'message' => "Campo de conexión requerido: $field"]);
        exit;
    }
}

// Validar que el parámetro table esté presente
if (empty($input['table'])) {
    echo json_encode(['success' => false, 'message' => 'Campo de conexión requerido: table']);
    exit;
}

// Parámetros de conexión
$host = $formData['host'];
$port = $formData['port'];
$username = $formData['username'];
$password = $formData['password'];
$database = $formData['database'];
$table = $input['table'];

try {
    // Crear string de conexión
    $dsn = "pgsql:host=$host;port=$port;dbname=$database;user=$username;password=$password";
    
    // Crear conexión PDO
    $pdo = new PDO($dsn);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Obtener estructura de la tabla para validar campos
    $stmt = $pdo->prepare("
        SELECT column_name, data_type, is_nullable, column_default
        FROM information_schema.columns 
        WHERE table_name = ? 
        ORDER BY ordinal_position
    ");
    $stmt->execute([$table]);
    $structure = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $column_names = array_column($structure, 'column_name');
    
    switch ($action) {
        case 'insert':
            if (empty($input['data'])) {
                echo json_encode(['success' => false, 'message' => 'Datos requeridos para insertar']);
                exit;
            }
            handleInsert($pdo, $table, $input['data'], $column_names);
            break;
            
        case 'update':
            if (!isset($input['rowIndex'])) {
                echo json_encode(['success' => false, 'message' => 'Índice de fila requerido para actualizar']);
                exit;
            }
            if (empty($input['data'])) {
                echo json_encode(['success' => false, 'message' => 'Datos requeridos para actualizar']);
                exit;
            }
            handleUpdate($pdo, $table, $input['data'], $column_names, $input['rowIndex']);
            break;
            
        case 'delete':
            if (!isset($input['rowIndex'])) {
                echo json_encode(['success' => false, 'message' => 'Índice de fila requerido para eliminar']);
                exit;
            }
            handleDelete($pdo, $table, $column_names, $input['rowIndex']);
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Acción no válida']);
            break;
    }
    
    // Cerrar conexión
    $pdo = null;
    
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
        $error_message = 'No tienes permisos para realizar esta operación en la tabla.';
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

function handleInsert($pdo, $table, $data, $column_names) {
    // Filtrar solo las columnas que existen en la tabla
    $filtered_data = array_intersect_key($data, array_flip($column_names));
    
    if (empty($filtered_data)) {
        echo json_encode(['success' => false, 'message' => 'No hay datos válidos para insertar']);
        return;
    }
    
    // Construir consulta INSERT
    $columns = array_keys($filtered_data);
    $placeholders = ':' . implode(', :', $columns);
    $column_list = '"' . implode('", "', $columns) . '"';
    
    $sql = "INSERT INTO \"$table\" ($column_list) VALUES ($placeholders)";
    
    $stmt = $pdo->prepare($sql);
    
    // Bind de parámetros
    foreach ($filtered_data as $column => $value) {
        $stmt->bindValue(":$column", $value);
    }
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Registro insertado correctamente']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al insertar el registro']);
    }
}

function handleUpdate($pdo, $table, $data, $column_names, $rowIndex) {
    // Para actualizar, necesitamos identificar la fila por algún campo único
    // Por simplicidad, asumimos que la primera columna es la clave primaria
    // En un entorno real, esto debería ser más robusto
    
    if (empty($column_names)) {
        echo json_encode(['success' => false, 'message' => 'No se puede identificar la fila para actualizar']);
        return;
    }
    
    // Filtrar solo las columnas que existen en la tabla
    $filtered_data = array_intersect_key($data, array_flip($column_names));
    
    if (empty($filtered_data)) {
        echo json_encode(['success' => false, 'message' => 'No hay datos válidos para actualizar']);
        return;
    }
    
    // Obtener la fila actual para identificar la clave primaria
    // Usamos ROW_NUMBER() para obtener la fila específica de manera más confiable
    $stmt = $pdo->prepare("
        SELECT * FROM (
            SELECT *, ROW_NUMBER() OVER (ORDER BY " . $column_names[0] . ") as row_num 
            FROM \"$table\"
        ) numbered_rows 
        WHERE row_num = ?
    ");
    $stmt->execute([$rowIndex + 1]); // +1 porque ROW_NUMBER() empieza en 1
    $current_row = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$current_row) {
        echo json_encode(['success' => false, 'message' => 'No se encontró la fila especificada']);
        return;
    }
    
    // Construir consulta UPDATE
    $set_clauses = [];
    foreach (array_keys($filtered_data) as $column) {
        $set_clauses[] = "\"$column\" = :$column";
    }
    
    $sql = "UPDATE \"$table\" SET " . implode(', ', $set_clauses);
    
    // Usar la primera columna como identificador
    $primary_key = $column_names[0];
    $sql .= " WHERE \"$primary_key\" = :primary_key_value";
    
    $stmt = $pdo->prepare($sql);
    
    // Bind de parámetros
    foreach ($filtered_data as $column => $value) {
        $stmt->bindValue(":$column", $value);
    }
    $stmt->bindValue(":primary_key_value", $current_row[$primary_key]);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Registro actualizado correctamente']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al actualizar el registro']);
    }
}

function handleDelete($pdo, $table, $column_names, $rowIndex) {
    if (empty($column_names)) {
        echo json_encode(['success' => false, 'message' => 'No se puede identificar la fila para eliminar']);
        return;
    }
    
    // Obtener la fila actual para identificar la clave primaria
    // Usamos ROW_NUMBER() para obtener la fila específica de manera más confiable
    $stmt = $pdo->prepare("
        SELECT * FROM (
            SELECT *, ROW_NUMBER() OVER (ORDER BY " . $column_names[0] . ") as row_num 
            FROM \"$table\"
        ) numbered_rows 
        WHERE row_num = ?
    ");
    $stmt->execute([$rowIndex + 1]); // +1 porque ROW_NUMBER() empieza en 1
    $current_row = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$current_row) {
        echo json_encode(['success' => false, 'message' => 'No se encontró la fila especificada']);
        return;
    }
    
    // Usar la primera columna como identificador
    $primary_key = $column_names[0];
    $primary_value = $current_row[$primary_key];
    
    $sql = "DELETE FROM \"$table\" WHERE \"$primary_key\" = ?";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$primary_value])) {
        echo json_encode(['success' => true, 'message' => 'Registro eliminado correctamente']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al eliminar el registro']);
    }
}
?>
