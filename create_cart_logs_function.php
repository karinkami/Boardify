<?php
require_once 'classes/Database.php';

class FunctionManager extends Database {
    public function createCartLogsFunction() {
        // Удаляем функцию если она существует
        $this->query("DROP FUNCTION IF EXISTS log_cart_action");
        
        // Создаем функцию
        $sql = "
        CREATE FUNCTION log_cart_action(
            p_user_id INT,
            p_action ENUM('add', 'remove')
        ) 
        RETURNS INT
        DETERMINISTIC
        BEGIN
            DECLARE v_total_items INT;
            DECLARE v_total_sum DECIMAL(10,2);
            DECLARE v_log_id INT;
            
            -- Получаем статистику корзины
            SELECT 
                COUNT(*),
                COALESCE(SUM(g.price), 0)
            INTO 
                v_total_items,
                v_total_sum
            FROM Shopping_Cart sc
            LEFT JOIN Bord_Games g ON sc.game_id = g.id
            WHERE sc.user_id = p_user_id;
            
            -- Вставляем запись в лог
            INSERT INTO Cart_Logs (user_id, action, total_items, total_sum)
            VALUES (p_user_id, p_action, v_total_items, v_total_sum);
            
            -- Возвращаем ID созданной записи
            SET v_log_id = LAST_INSERT_ID();
            RETURN v_log_id;
        END";
        
        if ($this->query($sql)) {
            echo "Функция log_cart_action успешно создана<br>";
            
            // Проверяем созданную функцию
            $sql = "SHOW CREATE FUNCTION log_cart_action";
            $result = $this->query($sql);
            if ($result) {
                $row = $result->fetch_assoc();
                echo "<h3>Структура функции log_cart_action:</h3>";
                echo "<pre>";
                print_r($row);
                echo "</pre>";
            }
        } else {
            echo "Ошибка при создании функции: " . $this->conn->error;
        }
    }
}

$manager = new FunctionManager();
$manager->createCartLogsFunction();
?>