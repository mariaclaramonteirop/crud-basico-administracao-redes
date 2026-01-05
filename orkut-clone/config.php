<?php
// Basic MySQL connection for Orkut clone
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'orkut_clone';

// Connect without selecting DB, create it if missing, then select
$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS);
if ($conn->connect_error) {
    die('Erro na conexão: ' . $conn->connect_error);
}

// Ensure database exists
if (!$conn->query("CREATE DATABASE IF NOT EXISTS `$DB_NAME` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
    die('Erro ao criar DB: ' . $conn->error);
}

if (!$conn->select_db($DB_NAME)) {
    die('Erro ao selecionar DB: ' . $conn->error);
}

$conn->set_charset('utf8mb4');
?>
