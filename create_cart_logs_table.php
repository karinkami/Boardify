<?php
require_once 'classes/Database.php';

class TableManager extends Database {
    public function createCartLogsTable() {
        $sql = "CREATE TABLE IF NOT EXISTS Cart_Logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            action ENUM('add', 'remove') NOT NULL,
            total_items INT NOT NULL,
            total_sum DECIMAL(10,2) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id)
        )";
        
        if ($this->query($sql)) {
            echo "Таблица Cart_Logs успешно создана<br>";
            
            // Показываем структуру таблицы
            $sql = "SHOW COLUMNS FROM Cart_Logs";
            $result = $this->query($sql);
            echo "<h3>Структура таблицы Cart_Logs:</h3>";
            echo "<pre>";
            while ($row = $result->fetch_assoc()) {
                print_r($row);
            }
            echo "</pre>";
        } else {
            echo "Ошибка при создании таблицы: " . $this->conn->error;
        }
    }
}

$manager = new TableManager();
$manager->createCartLogsTable(); 