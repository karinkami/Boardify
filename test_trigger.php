<?php
require_once 'database/db_connection.php';

try {
    // Создаем тестового пользователя
    $stmt = $pdo->prepare("INSERT INTO users (user_name, email, password) VALUES (?, ?, ?)");
    $stmt->execute(['TestUser', 'test@test.com', password_hash('test123', PASSWORD_DEFAULT)]);
    $userId = $pdo->lastInsertId();
    
    echo "Created user with ID: " . $userId . "<br>";
    
    // Меняем логин
    $stmt = $pdo->prepare("UPDATE users SET user_name = ? WHERE id = ?");
    $stmt->execute(['NewTestUser', $userId]);
    
    // Проверяем логи
    $stmt = $pdo->prepare("SELECT * FROM logs WHERE user_id = ?");
    $stmt->execute([$userId]);
    $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<pre>";
    print_r($logs);
    echo "</pre>";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?> 