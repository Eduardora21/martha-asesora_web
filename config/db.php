<?php
// Configuración local (Docker)
// Al subir a InfinityFree, reemplaza estos 4 valores por los del panel de tu hosting.
$db_host = getenv('DB_HOST') ?: 'db';
$db_name = getenv('DB_NAME') ?: 'sovinic_db';
$db_user = getenv('DB_USER') ?: 'sovinic_user';
$db_pass = getenv('DB_PASS') ?: 'sovinic_password';

$dsn = "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
} catch (PDOException $e) {
    // En producción no conviene mostrar detalles del error al visitante
    die('Error de conexión con la base de datos.');
}