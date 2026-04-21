<?php
// Asegurar zona horaria consistente para el servidor
if (!ini_get('date.timezone')) {
    date_default_timezone_set('America/Bogota');
}

// Configuración de conexión para MySQL usando PDO
$host = "localhost"; // HOSTNAME COMPLETO (ej. localhost o IP)
$dbname = "formulario_db";
$user = "root";
$pass = "k";
$port = "3306";

$dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    // Conexión exitosa
} catch (PDOException $e) {
    // Log del error (no mostrar detalles al usuario en producción)
    error_log("Error de conexión DB: " . $e->getMessage());
    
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
