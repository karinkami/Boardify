<?php
require_once 'config.php';

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME;
    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "<h2>Проверка таблиц:</h2>";

    // Проверяем Bord_Games
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM Bord_Games");
    $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    echo "<p>Bord_Games: $count записей</p>";

    // Проверяем Genres
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM Genres");
    $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    echo "<p>Genres: $count записей</p>";

    // Проверяем Company_Manufacturer
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM Company_Manufacturer");
    $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    echo "<p>Company_Manufacturer: $count записей</p>";

    // Проверяем Complexity
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM Complexity");
    $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    echo "<p>Complexity: $count записей</p>";

    // Показываем содержимое таблиц
    echo "<h3>Содержимое таблиц:</h3>";
    
    $tables = ['Bord_Games', 'Genres', 'Company_Manufacturer', 'Complexity'];
    foreach ($tables as $table) {
        echo "<h4>$table:</h4>";
        $stmt = $pdo->query("SELECT * FROM $table");
        echo "<pre>";
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            print_r($row);
        }
        echo "</pre>";
    }
    
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?> 