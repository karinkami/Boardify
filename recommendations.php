<?php
require_once 'auth.php';
require_once 'classes/Recommendation.php';
require_once 'classes/Game.php';

$recommendation = new Recommendation();
$game = new Game();

$error = '';
$recommendations = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $genre = $_POST['genre'] ?? '';
    $age = $_POST['age'] ?? '';
    $complexity = $_POST['complexity'] ?? '';
    
    // Отладочная информация
    error_log("POST данные: " . print_r($_POST, true));
    
    if (empty($genre) || empty($age) || empty($complexity)) {
        $error = 'Пожалуйста, заполните все поля';
    } else {
        try {
            $recommendations = $recommendation->getRecommendations($genre, $age, $complexity);
            error_log("Полученные рекомендации: " . print_r($recommendations, true));
            
            if (empty($recommendations)) {
                $error = 'По вашему запросу ничего не найдено. Попробуйте изменить параметры поиска.';
            }
        } catch (Exception $e) {
            error_log("Ошибка при получении рекомендаций: " . $e->getMessage());
            $error = 'Произошла ошибка при поиске игр. Пожалуйста, попробуйте позже.';
        }
    }
}

// Отладочная информация
error_log("Текущие рекомендации: " . print_r($recommendations, true));
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Boardify | Подбор игры</title>
    <link rel="icon" type="image/png" href="source/img/icon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="source/style/style.css">
    <link rel="stylesheet" href="source/style/main.css">
    <link rel="stylesheet" href="source/style/footer.css">
    <link rel="stylesheet" href="source/style/recform.css">
    <link rel="stylesheet" href="source/style/header.css">
    <link rel="stylesheet" href="source/style/catalog.css">
    <style>
        .rating-display {
            color: #ffd700;
            font-size: 20px;
        }
        .card {
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease;
            border: 1px solid rgba(0,0,0,.125);
            border-radius: 0.5rem;
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,.05);
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-top-left-radius: 0.5rem;
            border-top-right-radius: 0.5rem;
        }
        .recommendations {
            margin-top: 2rem;
        }
        .recommendation-form {
            max-width: 600px;
            margin: 0 auto;
        }
        .form-select {
            border-radius: 8px;
            padding: 10px;
            border: 1px solid #ddd;
        }
        .form-select:focus {
            border-color: #ffc107;
            box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.25);
        }
        .btn-primary {
            background-color: #ffc107;
            border-color: #ffc107;
            color: #000;
            font-weight: 500;
            padding: 10px 20px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #ffca2c;
            border-color: #ffca2c;
            transform: translateY(-2px);
        }
        .form-card {
            background-color: #fff;
            border-radius: 0.5rem;
            box-shadow: 0 2px 4px rgba(0,0,0,.05);
            margin-bottom: 2rem;
            width: 100%;
        }
        .form-card .card-body {
            padding: 2rem;
        }
    </style>
</head>
<body>
    <!-- Шапка -->
    <header class="p-3 fixed-top">
        <div class="container">
          <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">
            <a href="index.php" class="d-flex align-items-center mb-2 mb-lg-0 text-white text-decoration-none">
              <img src="source/img/icon.png" width="40" height="40" role="img" aria-label="Boardify" ><use xlink:href="#bootstrap"/></img>
            </a>
    
            <ul class="nav col-12 col-lg-auto me-lg-auto mb-2 justify-content-center mb-md-0">
              <li><a href="index.php" class="nav-link">Главная</a></li>
              <li><a href="games.php" class="nav-link">Список настолок</a></li>
              <li><a href="recommendations.php" class="nav-link">Подбор игры</a></li>
              <li><a href="about-us.php" class="nav-link">О нас</a></li>
            </ul>
    
            <div class="text-end">
                <?php if (isLoggedIn()): ?>
                    <a href="cart.php" class="me-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#000" class="bi bi-cart" viewBox="0 0 16 16">
                            <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M3.102 4l1.313 7h8.17l1.313-7H3.102zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2"/>
                        </svg>
                    </a>
                    <a href="profile.php" class="btn btn-outline-light me-2">Профиль</a>
                    <a href="logout.php" class="btn btn-warning">Выход</a>
                <?php else: ?>
                    <a href="register.php" class="btn btn-outline-light me-2">Регистрация</a>
                    <a href="login.php" class="btn btn-warning">Вход</a>
                <?php endif; ?>
            </div>
          </div>
        </div>
    </header>
    <!-- Конец шапки -->

    <div class="container mt-5 pt-5">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <h1 class="text-center mb-4">Подбор игры</h1>
                
                <div class="form-card">
                    <div class="card-body">
                        <form method="POST" action="" class="recommendation-form">
                            <?php if ($error): ?>
                                <div class="alert alert-danger"><?php echo $error; ?></div>
                            <?php endif; ?>

                            <div class="mb-3">
                                <label for="genre" class="form-label">Жанр</label>
                                <select class="form-select" id="genre" name="genre" required>
                                    <option value="">Выберите жанр</option>
                                    <option value="Стратегическая">Стратегическая</option>
                                    <option value="Ролевая">Ролевая</option>
                                    <option value="Детективная">Детективная</option>
                                    <option value="Логическая">Логическая</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="age" class="form-label">Возраст</label>
                                <select class="form-select" id="age" name="age" required>
                                    <option value="">Выберите возраст</option>
                                    <option value="6">6+</option>
                                    <option value="12">12+</option>
                                    <option value="16">16+</option>
                                    <option value="18">18+</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="complexity" class="form-label">Сложность</label>
                                <select class="form-select" id="complexity" name="complexity" required>
                                    <option value="">Выберите сложность</option>
                                    <option value="Легкая">Легкая</option>
                                    <option value="Средняя">Средняя</option>
                                    <option value="Высокая">Высокая</option>
                                </select>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-primary">Подобрать игру</button>
                            </div>
                        </form>
                    </div>
                </div>

                <?php if (!empty($recommendations)): ?>
                    <div class="recommendations">
                        <h2 class="text-center mb-4">Рекомендуемые игры</h2>
                        <div class="row row-cols-1 row-cols-md-3 g-4">
                            <?php foreach ($recommendations as $game): ?>
                                <div class="col">
                                    <div class="card h-100">
                                        <div class="card-body text-center">
                                            <h5 class="card-title">
                                                <a href="game.php?id=<?php echo $game['id']; ?>" class="text-decoration-none text-dark">
                                                    <?php echo htmlspecialchars($game['title']); ?>
                                                </a>
                                            </h5>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 