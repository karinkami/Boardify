<?php
require_once __DIR__ . '/db_connection.php';

try {
    // Проверяем детали триггера
    $sql = "SHOW TRIGGERS WHERE `Table` = 'users'";
    $stmt = $pdo->query($sql);
    $triggers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Детали триггеров на таблицу users:\n";
    if (empty($triggers)) {
        echo "Триггеров нет\n";
    } else {
        foreach ($triggers as $trigger) {
            echo "Имя: " . $trigger['Trigger'] . "\n";
            echo "Время: " . $trigger['Timing'] . "\n";
            echo "Событие: " . $trigger['Event'] . "\n";
            echo "Таблица: " . $trigger['Table'] . "\n";
            echo "Определение: " . $trigger['Statement'] . "\n";
            echo "-------------------\n";
        }
    }
    
    // Проверяем структуру таблицы users
    echo "\nСтруктура таблицы users:\n";
    $sql = "DESCRIBE users";
    $stmt = $pdo->query($sql);
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($columns as $column) {
        echo $column['Field'] . " - " . $column['Type'] . "\n";
    }
    
} catch (PDOException $e) {
    echo "Ошибка: " . $e->getMessage();
}
?> 