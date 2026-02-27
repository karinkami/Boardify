<?php
require_once 'db_connection.php';

try {
    $sql = "SHOW TRIGGERS WHERE `Table` = 'users'";
    $stmt = $pdo->query($sql);
    $triggers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Триггеры на таблицу users:\n";
    if (empty($triggers)) {
        echo "Триггеров нет\n";
    } else {
        foreach ($triggers as $trigger) {
            echo "Имя: " . $trigger['Trigger'] . "\n";
            echo "Время: " . $trigger['Timing'] . "\n";
            echo "Событие: " . $trigger['Event'] . "\n";
            echo "Определение: " . $trigger['Statement'] . "\n\n";
        }
    }
} catch (PDOException $e) {
    echo "Ошибка: " . $e->getMessage();
}
?> 