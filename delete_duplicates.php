<?php
require_once 'classes/Database.php';

class DatabaseCleaner extends Database {
    public function deleteDuplicateUsers() {
        // Находим дубликаты
        $sql = "SELECT user_name, COUNT(*) as count, MIN(id) as keep_id 
                FROM users 
                GROUP BY user_name 
                HAVING count > 1";
        
        $result = $this->query($sql);
        
        while ($row = $result->fetch_assoc()) {
            // Удаляем все записи кроме первой
            $sql = "DELETE FROM users 
                    WHERE user_name = ? 
                    AND id != ?";
            $stmt = $this->prepare($sql);
            $stmt->bind_param("si", $row['user_name'], $row['keep_id']);
            $stmt->execute();
            
            echo "Удалены дубликаты для пользователя {$row['user_name']}<br>";
        }
    }
}

$cleaner = new DatabaseCleaner();
$cleaner->deleteDuplicateUsers();
echo "Готово!";
?> 