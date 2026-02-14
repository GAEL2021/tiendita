<?php
// Configuración de la Base de Datos
// Cambie estos valores según su entorno local o de producción

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'tiendita');

// Definir la URL base dinámicamente
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$base_url = $protocol . "://" . $_SERVER['HTTP_HOST'] . "/tiendita/";
define('BASE_URL', $base_url);

// Conexión a la base de datos usando MySQLi (Procedural)
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Verificar conexión
if (!$conn) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Establecer el juego de caracteres a utf8
mysqli_set_charset($conn, "utf8");
?>