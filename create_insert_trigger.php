<?php
require_once 'database/db_connection.php';

try {
    // Удаляем старый триггер
    $pdo->exec("DROP TRIGGER IF EXISTS before_login_insert");
    
    // Создаем триггер для перевода в нижний регистр
    $pdo->exec("CREATE TRIGGER before_login_insert
                BEFORE INSERT ON users
                FOR EACH ROW
                BEGIN
                    SET NEW.user_name = LOWER(NEW.user_name);
                END");
                
    // Создаем триггер для логирования
    $pdo->exec("CREATE TRIGGER after_login_insert
                AFTER INSERT ON users
                FOR EACH ROW
                BEGIN
                    INSERT INTO logs (action, details, user_id)
                    VALUES ('USER_CREATE', 
                            CONCAT('+Создан новый пользователь с логином ', NEW.user_name),
                            NEW.id);
                END");
    
    echo "Triggers updated successfully!";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?> 