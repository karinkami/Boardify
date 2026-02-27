<?php
require_once 'db_connection.php';

try {
    // Drop existing trigger if exists
    $pdo->exec("DROP TRIGGER IF EXISTS after_login_update");
    
    // Create trigger with single statement
    $sql = "CREATE TRIGGER after_login_update 
            BEFORE UPDATE ON users 
            FOR EACH ROW 
            SET NEW.user_name = LOWER(NEW.user_name)";
            
    $pdo->exec($sql);
    
    // Verify trigger creation
    $stmt = $pdo->query("SHOW TRIGGERS WHERE `Table` = 'users'");
    $triggers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (!empty($triggers)) {
        echo "Триггер успешно создан:\n";
        foreach ($triggers as $trigger) {
            echo "Имя: " . $trigger['Trigger'] . "\n";
            echo "Время: " . $trigger['Timing'] . "\n";
            echo "Событие: " . $trigger['Event'] . "\n";
            echo "Таблица: " . $trigger['Table'] . "\n";
            echo "-------------------\n";
        }
    } else {
        echo "Ошибка: Триггер не создан\n";
    }
} catch (PDOException $e) {
    echo "Ошибка создания триггера: " . $e->getMessage() . "\n";
    echo "SQL State: " . $e->getCode() . "\n";
    
    // Show the actual SQL that failed
    echo "\nSQL that failed:\n" . $sql . "\n";
}
?> 