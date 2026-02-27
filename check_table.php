<?php
require_once 'classes/Database.php';

$db = new Database();
$sql = "SHOW COLUMNS FROM users";
$result = $db->query($sql);

echo "<h3>Структура таблицы users:</h3>";
echo "<pre>";
while ($row = $result->fetch_assoc()) {
    print_r($row);
}
echo "</pre>";

// Проверим текущего пользователя
if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    $sql = "SELECT * FROM users WHERE id = '$userId'";
    $result = $db->query($sql);
    $user = $result->fetch_assoc();
    
    echo "<h3>Данные текущего пользователя:</h3>";
    echo "<pre>";
    print_r($user);
    echo "</pre>";
} 