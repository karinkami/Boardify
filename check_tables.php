<?php
require_once 'config.php';
require_once 'classes/Database.php';

$db = new Database();

echo "<h2>Проверка структуры таблиц</h2>";

$tables = ['Genres', 'Complexity', 'Company_Manufacturer', 'Bord_Games'];

foreach ($tables as $table) {
    echo "<h3>Структура таблицы $table:</h3>";
    $result = $db->query("DESCRIBE $table");
    if ($result) {
        echo "<table border='1'>";
        echo "<tr><th>Поле</th><th>Тип</th><th>Null</th><th>Ключ</th><th>По умолчанию</th><th>Дополнительно</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>{$row['Field']}</td>";
            echo "<td>{$row['Type']}</td>";
            echo "<td>{$row['Null']}</td>";
            echo "<td>{$row['Key']}</td>";
            echo "<td>{$row['Default']}</td>";
            echo "<td>{$row['Extra']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "Ошибка при получении структуры таблицы: " . $db->error;
    }
    echo "<hr>";
}
?> 