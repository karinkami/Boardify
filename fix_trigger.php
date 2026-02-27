<?php
require_once 'database/db_connection.php';

try {
    // Удаляем старый триггер
    $pdo->exec("DROP TRIGGER IF EXISTS after_login_update");
    
    // Создаем новый триггер без +
    $pdo->exec("CREATE TRIGGER after_login_update
                AFTER UPDATE ON users
                FOR EACH ROW
                BEGIN
                    IF OLD.user_name != NEW.user_name THEN
                        INSERT INTO logs (action, details, user_id)
                        VALUES ('LOGIN_CHANGE', 
                                CONCAT('Логин изменен с ', OLD.user_name, ' на ', NEW.user_name),
                                NEW.id);
                    END IF;
                END");
    
    echo "Trigger fixed successfully!";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?> 