<?php
require_once 'db_connection.php';

try {
    $sql = "CREATE TABLE IF NOT EXISTS logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        action VARCHAR(50) NOT NULL,
        details TEXT,
        user_id INT,
        created_at DATETIME NOT NULL,
        FOREIGN KEY (user_id) REFERENCES users(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    $pdo->exec($sql);
    echo "Таблица logs успешно создана";
} catch (PDOException $e) {
    echo "Ошибка создания таблицы logs: " . $e->getMessage();
}
?> 