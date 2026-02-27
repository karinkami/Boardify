<?php
require_once 'config.php';

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME;
    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Отключаем проверку внешних ключей
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");

    // Очищаем таблицы в правильном порядке
    $pdo->exec("TRUNCATE TABLE Bord_Games");
    $pdo->exec("TRUNCATE TABLE Genres");
    $pdo->exec("TRUNCATE TABLE Company_Manufacturer");
    $pdo->exec("TRUNCATE TABLE Complexity");

    // Включаем проверку внешних ключей обратно
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
    
    echo "All data cleared successfully!";
    
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?> 