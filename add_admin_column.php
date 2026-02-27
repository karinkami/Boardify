<?php
require_once 'classes/Database.php';

$db = new Database();

// Проверяем, существует ли колонка
$sql = "SHOW COLUMNS FROM users LIKE 'is_admin'";
$result = $db->query($sql);

if ($result->num_rows == 0) {
    // Добавляем колонку
    $sql = "ALTER TABLE users ADD COLUMN is_admin TINYINT(1) DEFAULT 0";
    if ($db->query($sql)) {
        echo "Колонка is_admin успешно добавлена";
    } else {
        echo "Ошибка при добавлении колонки: " . $db->conn->error;
    }
} else {
    echo "Колонка is_admin уже существует";
}

// Показываем текущую структуру таблицы
$sql = "SHOW COLUMNS FROM users";
$result = $db->query($sql);
echo "<h3>Текущая структура таблицы users:</h3>";
echo "<pre>";
while ($row = $result->fetch_assoc()) {
    print_r($row);
}
echo "</pre>"; 