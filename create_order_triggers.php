<?php
require_once 'classes/Database.php';

class TriggerManager extends Database {
    public function createOrderTriggers() {
        // Удаляем триггеры если они существуют
        $this->query("DROP TRIGGER IF EXISTS validate_phone_before_order");
        
        // Триггер для валидации телефона
        $phoneTrigger = "
        CREATE TRIGGER validate_phone_before_order
        BEFORE INSERT ON Orders
        FOR EACH ROW
        BEGIN
            DECLARE phone_digits VARCHAR(11);
            SET phone_digits = REGEXP_REPLACE(NEW.phone, '[^0-9]', '');
            
            IF LENGTH(phone_digits) != 11 OR 
               NOT (LEFT(phone_digits, 1) IN ('7', '8')) THEN
                SIGNAL SQLSTATE '45000' 
                SET MESSAGE_TEXT = 'Невалидный номер телефона. Номер должен содержать 11 цифр и начинаться с 7 или 8';
            END IF;
        END;";
        
        // Создаем только телефонный триггер
        if ($this->query($phoneTrigger)) {
            echo "Триггер телефона успешно создан<br>";
            
            // Показываем созданные триггеры
            $result = $this->query("SHOW TRIGGERS");
            echo "<h3>Созданные триггеры:</h3>";
            echo "<pre>";
            while ($row = $result->fetch_assoc()) {
                print_r($row);
            }
            echo "</pre>";
        } else {
            echo "Ошибка при создании триггера телефона: " . $this->conn->error;
        }
    }
}

$manager = new TriggerManager();
$manager->createOrderTriggers();
?>