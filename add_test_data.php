<?php
require_once 'config.php';
require_once 'classes/Database.php';

$db = new Database();

echo "<h2>Добавление тестовых данных</h2>";

// Добавляем жанры
echo "<h3>Добавление жанров:</h3>";
$genres = [
    'Стратегическая',
    'Ролевая',
    'Детективная',
    'Логическая'
];

foreach ($genres as $genre) {
    $sql = "INSERT INTO Genres (name_genres) VALUES ('$genre')";
    echo "Выполняем запрос: $sql<br>";
    $result = $db->query($sql);
    if ($result) {
        echo "Жанр '$genre' успешно добавлен<br>";
    } else {
        echo "Ошибка при добавлении жанра '$genre': " . $db->error . "<br>";
    }
}

// Добавляем уровни сложности
echo "<h3>Добавление уровней сложности:</h3>";
$complexities = [
    'Легкая',
    'Средняя',
    'Сложная'
];

foreach ($complexities as $complexity) {
    $sql = "INSERT INTO Complexity (name_complexity) VALUES ('$complexity')";
    echo "Выполняем запрос: $sql<br>";
    $result = $db->query($sql);
    if ($result) {
        echo "Сложность '$complexity' успешно добавлена<br>";
    } else {
        echo "Ошибка при добавлении сложности '$complexity': " . $db->error . "<br>";
    }
}

// Добавляем компании
echo "<h3>Добавление компаний:</h3>";
$companies = [
    'Hasbro',
    'Mattel',
    'Fantasy Flight Games',
    'Days of Wonder',
    'Asmodee'
];

foreach ($companies as $company) {
    $sql = "INSERT INTO Company_Manufacturer (name_company) VALUES ('$company')";
    echo "Выполняем запрос: $sql<br>";
    $result = $db->query($sql);
    if ($result) {
        echo "Компания '$company' успешно добавлена<br>";
    } else {
        echo "Ошибка при добавлении компании '$company': " . $db->error . "<br>";
    }
}

// Добавляем игры
echo "<h3>Добавление игр:</h3>";
$games = [
    [
        'title' => 'Монополия',
        'genre_id' => 1,
        'company_id' => 1,
        'complexity_id' => 1,
        'min_players' => 2,
        'max_players' => 8,
        'age' => 8,
        'price' => 2000,
        'description' => 'Классическая экономическая игра для всей семьи'
    ],
    [
        'title' => 'Колонизаторы',
        'genre_id' => 1,
        'company_id' => 3,
        'complexity_id' => 2,
        'min_players' => 3,
        'max_players' => 4,
        'age' => 10,
        'price' => 3500,
        'description' => 'Стратегическая игра о колонизации острова'
    ],
    [
        'title' => 'Мафия',
        'genre_id' => 2,
        'company_id' => 2,
        'complexity_id' => 1,
        'min_players' => 5,
        'max_players' => 10,
        'age' => 12,
        'price' => 1500,
        'description' => 'Психологическая ролевая игра'
    ],
    [
        'title' => 'Клуэдо',
        'genre_id' => 3,
        'company_id' => 4,
        'complexity_id' => 1,
        'min_players' => 2,
        'max_players' => 6,
        'age' => 8,
        'price' => 2500,
        'description' => 'Детективная игра о расследовании убийства'
    ],
    [
        'title' => 'Шахматы',
        'genre_id' => 4,
        'company_id' => 5,
        'complexity_id' => 3,
        'min_players' => 2,
        'max_players' => 2,
        'age' => 6,
        'price' => 1000,
        'description' => 'Классическая логическая игра'
    ]
];

foreach ($games as $game) {
    $sql = "INSERT INTO Bord_Games (title, genre_id, company_id, complexity_id, min_players, max_players, age, price, description, average_rating) 
            VALUES (
                '{$game['title']}', 
                {$game['genre_id']}, 
                {$game['company_id']}, 
                {$game['complexity_id']}, 
                {$game['min_players']}, 
                {$game['max_players']}, 
                {$game['age']}, 
                {$game['price']}, 
                '{$game['description']}',
                0
            )";
    echo "Выполняем запрос: $sql<br>";
    $result = $db->query($sql);
    if ($result) {
        echo "Игра '{$game['title']}' успешно добавлена<br>";
    } else {
        echo "Ошибка при добавлении игры '{$game['title']}': " . $db->error . "<br>";
    }
}

echo "<h3>Проверка добавленных данных:</h3>";
echo "<a href='check_data.php'>Проверить данные в базе</a>";
?> 