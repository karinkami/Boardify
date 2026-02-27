<?php
require_once 'config.php';

echo "<h2>Проверка базы данных</h2>";

// Проверяем подключение к MySQL
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
if ($conn->connect_error) {
    die("Ошибка подключения к MySQL: " . $conn->connect_error);
}
echo "Подключение к MySQL успешно<br>";

// Проверяем существование базы данных
$result = $conn->query("SHOW DATABASES LIKE '" . DB_NAME . "'");
if ($result->num_rows == 0) {
    echo "База данных '" . DB_NAME . "' не существует!<br>";
    echo "Создаем базу данных...<br>";
    if ($conn->query("CREATE DATABASE " . DB_NAME)) {
        echo "База данных успешно создана<br>";
    } else {
        die("Ошибка создания базы данных: " . $conn->error);
    }
} else {
    echo "База данных '" . DB_NAME . "' существует<br>";
}

// Подключаемся к базе данных
$conn->select_db(DB_NAME);

// Проверяем существование таблиц
$tables = ['Genres', 'Complexity', 'Company_Manufacturer', 'Bord_Games'];
foreach ($tables as $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    if ($result->num_rows == 0) {
        echo "Таблица '$table' не существует!<br>";
    } else {
        echo "Таблица '$table' существует<br>";
    }
}

$conn->close();
?> 