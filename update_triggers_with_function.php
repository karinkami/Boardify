<?php
require_once 'classes/Database.php';

class TriggerManager extends Database {
    public function updateTriggersWithFunction() {
        // Проверяем существование триггеров
        $sql = "SHOW TRIGGERS";
        $result = $this->query($sql);
        $existingTriggers = [];
        while ($row = $result->fetch_assoc()) {
            $existingTriggers[] = $row['Trigger'];
        }
        
        echo "Существующие триггеры:<br>";
        print_r($existingTriggers);
        echo "<br><br>";
        
        // Удаляем старые триггеры если они есть
        if (in_array('after_cart_insert', $existingTriggers)) {
            $this->query("DROP TRIGGER after_cart_insert");
            echo "Триггер after_cart_insert удален<br>";
        }
        if (in_array('after_cart_delete', $existingTriggers)) {
            $this->query("DROP TRIGGER after_cart_delete");
            echo "Триггер after_cart_delete удален<br>";
        }
        
        // Создаем новые триггеры с использованием функции
        $this->query("
            CREATE TRIGGER after_cart_insert
            AFTER INSERT ON Shopping_Cart
            FOR EACH ROW
            BEGIN
                DECLARE log_id INT;
                SET log_id = log_cart_action(NEW.user_id, 'add');
            END
        ");
        echo "Триггер after_cart_insert создан<br>";
        
        $this->query("
            CREATE TRIGGER after_cart_delete
            AFTER DELETE ON Shopping_Cart
            FOR EACH ROW
            BEGIN
                DECLARE log_id INT;
                SET log_id = log_cart_action(OLD.user_id, 'remove');
            END
        ");
        echo "Триггер after_cart_delete создан<br>";
        
        // Проверяем созданные триггеры
        $sql = "SHOW TRIGGERS";
        $result = $this->query($sql);
        echo "<br>Обновленный список триггеров:<br>";
        while ($row = $result->fetch_assoc()) {
            echo "Триггер: " . $row['Trigger'] . "<br>";
            echo "Время: " . $row['Timing'] . "<br>";
            echo "Событие: " . $row['Event'] . "<br>";
            echo "Таблица: " . $row['Table'] . "<br>";
            echo "-------------------<br>";
        }
    }
}

$manager = new TriggerManager();
$manager->updateTriggersWithFunction();
?>