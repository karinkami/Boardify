<?php
require_once 'config.php';

$games = [
    [
        'title' => 'Колонизаторы',
        'genre_id' => 1,
        'company_id' => 1,
        'complexity_id' => 2,
        'min_players' => 3,
        'max_players' => 4,
        'age' => 16,
        'price' => 3990,
        'description' => '"Колонизаторы" - настольная стратегическая игра, в которой игроки принимают роль колонизаторов, исследующих и колонизирующих новые земли. Игроки торгуют ресурсами, строят поселения и взаимодействуют с другими игроками в поисках победы. Игра привлекает любителей глубоких стратегических игр и предлагает множество тактических возможностей.',
        'image' => 'images/games/0.webp'
    ],
    [
        'title' => 'Монополия',
        'genre_id' => 1,
        'company_id' => 2,
        'complexity_id' => 1,
        'min_players' => 2,
        'max_players' => 8,
        'age' => 16,
        'price' => 1140,
        'description' => '"Монополия" - классическая настольная игра, в которой игроки перемещаются по игровой доске, покупают недвижимость, строят дома и отели, а также выманивают деньги у своих соперников. Цель игры - обогатиться, управлять своими финансами и выводить других игроков из игры.',
        'image' => 'images/games/1.webp'
    ],
    [
        'title' => 'НУАР',
        'genre_id' => 2,
        'company_id' => 3,
        'complexity_id' => 2,
        'min_players' => 2,
        'max_players' => 9,
        'age' => 16,
        'price' => 1140,
        'description' => '"НУАР" - это карточное противостояние хитрых нарушителей закона и находчивых стражей порядка, увлекающее компанию вдумчивых игроков от 2 до 9 человек. Путайте следы, блефуйте, маскируйтесь, чтобы безнаказанно провернуть свои грязные делишки, если играете за обаятельного преступника.',
        'image' => 'images/games/2.webp'
    ],
    [
        'title' => 'UNO',
        'genre_id' => 1,
        'company_id' => 4,
        'complexity_id' => 1,
        'min_players' => 2,
        'max_players' => 10,
        'age' => 12,
        'price' => 200,
        'description' => '"UNO" - это карточная игра, в которой игроки избавляются от своих карт, сопоставляя их с предыдущими по цвету, цифре или выполняя специальные действия, такие как "переворот направления" или "взять две карты". Целью игры является избавление от всех карт в руке.',
        'image' => 'images/games/3.webp'
    ],
    [
        'title' => 'Каркассон',
        'genre_id' => 1,
        'company_id' => 5,
        'complexity_id' => 2,
        'min_players' => 2,
        'max_players' => 5,
        'age' => 16,
        'price' => 3523,
        'description' => '"Каркассон" - настольная игра, в которой игроки поочередно кладут плитки для создания ландшафта, размещают своих фигурок и соревнуются за контроль над городами, дорогами и фермами. Игра предлагает комбинацию стратегического планирования и взаимодействия с другими игроками.',
        'image' => 'images/games/4.webp'
    ],
    [
        'title' => 'Мафия',
        'genre_id' => 2,
        'company_id' => 1,
        'complexity_id' => 2,
        'min_players' => 6,
        'max_players' => 12,
        'age' => 16,
        'price' => 353,
        'description' => '"Мафия" - это игра об обмане и дедукции. Граждане должны вычислить и обезвредить скрывающихся среди них мафиози, прежде чем те уничтожат всех. Ночь. Убийство. День. Голосование. В игре Мафия напряжение растет с каждой минутой, пока не станет ясно, кто же на самом деле управляет городом.',
        'image' => 'images/games/5.webp'
    ],
    [
        'title' => 'Jenga',
        'genre_id' => 1,
        'company_id' => 6,
        'complexity_id' => 2,
        'min_players' => 2,
        'max_players' => 12,
        'age' => 18,
        'price' => 739,
        'description' => '"Jenga" - это игра на выдержку и точность. Jenga начинается с идеально сложенной башни из 54 деревянных брусков. Игроки по очереди вынимают по одному бруску из нижних ярусов, стараясь не нарушить равновесие.',
        'image' => 'images/games/6.webp'
    ],
    [
        'title' => 'Иманджинариум',
        'genre_id' => 1,
        'company_id' => 7,
        'complexity_id' => 3,
        'min_players' => 2,
        'max_players' => 7,
        'age' => 16,
        'price' => 1468,
        'description' => '"Иманджинариум" - это увлекательная игра, где вы сможете проверить свою фантазию и интуицию. Каждый игрок загадывает слово и выбирает из своей руки карту, которая, по его мнению, лучше всего подходит к этому слову.',
        'image' => 'images/games/7.webp'
    ],
    [
        'title' => 'Записки призрака',
        'genre_id' => 3,
        'company_id' => 7,
        'complexity_id' => 3,
        'min_players' => 2,
        'max_players' => 12,
        'age' => 12,
        'price' => 1790,
        'description' => 'Письма призрака» — детективная настольная игра с тайными ролями на дедукцию, блеф и ассоциативное мышление. Игроки выступают в роли детективов и пытаются раскрыть запутанное преступление.',
        'image' => 'images/games/8.webp'
    ],
    [
        'title' => 'Мачи Коро',
        'genre_id' => 1,
        'company_id' => 8,
        'complexity_id' => 3,
        'min_players' => 2,
        'max_players' => 5,
        'age' => 16,
        'price' => 1290,
        'description' => 'Мачи Коро — это увлекательная карточная игра, в которой игроки соревнуются в строительстве собственных городов. Цель игры — накопить больше денег, чем другие игроки, к концу партии.',
        'image' => 'images/games/9.webp'
    ],
    [
        'title' => 'ALIAS',
        'genre_id' => 4,
        'company_id' => 9,
        'complexity_id' => 2,
        'min_players' => 4,
        'max_players' => 6,
        'age' => 12,
        'price' => 863,
        'description' => 'ALIAS — это увлекательная и захватывающая настольная игра, в которой игроки проявляют свою смекалку и обширный словарный запас. Каждый игрок попадает в роль описывающего и больше всего времени на его ходе следует объяснить как можно больше слов своим товарищам по команде.',
        'image' => 'images/games/10.webp'
    ],
    [
        'title' => 'Ticket to Ride',
        'genre_id' => 1,
        'company_id' => 10,
        'complexity_id' => 3,
        'min_players' => 2,
        'max_players' => 5,
        'age' => 12,
        'price' => 1500,
        'description' => 'Ticket to Ride — эзахватывающая настольная игра, которая перенесет вас в золотую эпоху железнодорожных перевозок. В этой игре вы станете настоящим железнодорожным магнатом, соревнуясь с другими игроками за возможность проложить пути.',
        'image' => 'images/games/11.webp'
    ]
];

try {
    // Создаем PDO соединение
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME;
    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Сначала добавим жанры
    $genres = ['Стратегическая', 'Ролевая', 'Детективная', 'Логическая'];
    $stmt = $pdo->prepare("INSERT IGNORE INTO Genres (name_genres) VALUES (?)");
    foreach ($genres as $genre) {
        $stmt->execute([$genre]);
    }

    // Добавим компании
    $companies = [
        'Hobby World', 'Hasbro', 'GaGa Games', 'Mattel', 'Unknown', 
        'Cosmodrome Games', 'Экономикус', 'Grounding', 'Tactic', 'Days of Wonder'
    ];
    $stmt = $pdo->prepare("INSERT IGNORE INTO Company_Manufacturer (name_company) VALUES (?)");
    foreach ($companies as $company) {
        $stmt->execute([$company]);
    }

    // Добавим сложности
    $complexities = ['Легкая', 'Средняя', 'Высокая'];
    $stmt = $pdo->prepare("INSERT IGNORE INTO Complexity (name_complexity) VALUES (?)");
    foreach ($complexities as $complexity) {
        $stmt->execute([$complexity]);
    }

    // Добавим игры с путями к изображениям
    $stmt = $pdo->prepare("INSERT INTO Bord_Games (title, genre_id, company_id, complexity_id, min_players, max_players, age, price, description, average_rating, image) 
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0, ?)");

    foreach ($games as $game) {
        $stmt->execute([
            $game['title'],
            $game['genre_id'],
            $game['company_id'],
            $game['complexity_id'],
            $game['min_players'],
            $game['max_players'],
            $game['age'],
            $game['price'],
            $game['description'],
            $game['image']
        ]);
    }

    echo "Games and images added successfully!";
    
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?> 