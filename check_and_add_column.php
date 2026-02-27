<?php
require_once 'classes/Database.php';

class TableManager extends Database {
    public function checkAndAddAdminColumn() {
        // Проверяем существование колонки
        $sql = "SHOW COLUMNS FROM users LIKE 'is_admin'";
        $result = $this->query($sql);
        
        if ($result->num_rows == 0) {
            // Колонки нет, добавляем
            $sql = "ALTER TABLE users ADD COLUMN is_admin TINYINT(1) DEFAULT 0";
            if ($this->query($sql)) {
                echo "Колонка is_admin успешно добавлена<br>";
            } else {
                echo "Ошибка при добавлении колонки: " . $this->conn->error . "<br>";
                return false;
            }
        } else {
            echo "Колонка is_admin уже существует<br>";
        }
        
        // Показываем структуру таблицы
        $sql = "SHOW COLUMNS FROM users";
        $result = $this->query($sql);
        echo "<h3>Структура таблицы users:</h3>";
        echo "<pre>";
        while ($row = $result->fetch_assoc()) {
            print_r($row);
        }
        echo "</pre>";
        
        return true;
    }
}

$manager = new TableManager();
$manager->checkAndAddAdminColumn(); 