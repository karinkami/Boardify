<?php
require_once 'config.php';

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME;
    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Добавляем колонку image
    $pdo->exec("ALTER TABLE Bord_Games ADD COLUMN image VARCHAR(255) NOT NULL AFTER average_rating");
    
    echo "Image column added successfully!";
    
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?> 