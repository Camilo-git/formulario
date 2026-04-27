<?php
// Asegurar zona horaria consistente para el servidor
if (!ini_get('date.timezone')) {
    date_default_timezone_set('America/Bogota');
}

// Configuración de conexión para MySQL usando PDO
// En Linux con XAMPP es recomendable usar 127.0.0.1 en lugar de localhost
// para forzar conexión TCP y evitar posibles problemas con sockets.
$host = getenv('DB_HOST') ?: "127.0.0.1";
$dbname = getenv('DB_NAME') ?: "formulario_db";
$user = getenv('DB_USER') ?: "root";
$pass = getenv('DB_PASS') ?: "";
$port = getenv('DB_PORT') ?: "3306";

$dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
];

function ensureDatabaseSchema(PDO $pdo): void
{
    $columns = [
        'hora' => 'TIME NULL',
        'programa' => 'VARCHAR(255) NULL',
        'es_especial' => 'TINYINT(1) DEFAULT 0',
        'id_especial' => 'VARCHAR(50) NULL',
        'invitado1_fecha_nacimiento' => 'DATE NULL',
        'invitado1_fecha_expedicion' => 'DATE NULL',
        'invitado1_discapacidad' => "VARCHAR(2) DEFAULT 'no'",
        'invitado2_fecha_nacimiento' => 'DATE NULL',
        'invitado2_fecha_expedicion' => 'DATE NULL',
        'invitado2_discapacidad' => "VARCHAR(2) DEFAULT 'no'",
        'invitado3_fecha_nacimiento' => 'DATE NULL',
        'invitado3_fecha_expedicion' => 'DATE NULL',
        'invitado3_discapacidad' => "VARCHAR(2) DEFAULT 'no'",
        'arrived_count' => 'TINYINT(1) DEFAULT 0'
    ];

    try {
        $stmt = $pdo->query("SHOW COLUMNS FROM registros");
        $existing = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $existing[$row['Field']] = true;
        }

        foreach ($columns as $field => $definition) {
            if (!isset($existing[$field])) {
                $pdo->exec("ALTER TABLE registros ADD COLUMN $field $definition");
            }
        }
    } catch (PDOException $e) {
        // Si la tabla no existe aún, no hacemos cambios automáticos aquí.
    }
}

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    ensureDatabaseSchema($pdo);
    // Conexión exitosa
} catch (PDOException $e) {
    // Log del error (no mostrar detalles al usuario en producción)
    error_log("Error de conexión DB: " . $e->getMessage());
    @file_put_contents(__DIR__ . '/data/debug.log', date('[Y-m-d H:i:s] ') . $e->getMessage() . PHP_EOL, FILE_APPEND);
    
    // Respuesta genérica al usuario
    if (php_sapi_name() === 'cli') {
        die("Error de conexión a la base de datos.\n");
    } else {
        die(json_encode([
            'success' => false,
            'message' => "Error al conectar con la base de datos. Por favor, intenta más tarde."
        ]));
    }
}
?>