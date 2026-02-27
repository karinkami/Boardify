<?php
// Конфигурация базы данных
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'root');
define('DB_NAME', 'karina_website');

// Отображение ошибок
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Логирование ошибок
ini_set('log_errors', 1);
ini_set('error_log', 'C:/xampp/apache/logs/error.log');

try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
    
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }

    // Create database if not exists
    $sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
    if (!$conn->query($sql)) {
        throw new Exception("Error creating database: " . $conn->error);
    }
    
    $conn->select_db(DB_NAME);
} catch (Exception $e) {
    die("Database error: " . $e->getMessage());
}
?> 