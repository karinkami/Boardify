<?php
require_once 'auth.php';
require_once 'classes/Game.php';

$gameId = $_GET['id'] ?? null;
if (!$gameId) {
    header('Location: games.php');
    exit;
}

$gameObj = new Game();
$game = $gameObj->getGameById($gameId);

if (!$game) {
    header('Location: games.php?error=game_not_found');
    exit;
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Boardify | <?php echo htmlspecialchars($game['title']); ?></title>
    <link rel="icon" 
      type="image/png" 
      href="source/img/icon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="source/style/style.css">
    <link rel="stylesheet" href="source/style/footer.css">
    <style>
        .age {
            color: #6c757d; 
        }
        .additional-info {
            font-size: 1.2rem;
        }
        .game-info {
            font-size: 1.1rem;
        }
    </style>
  </head>
  <body>
    <!-- Начало шапки -->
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
                  </svg></a>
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

    <div class="container mt-5">
        <h1><?php echo htmlspecialchars($game['title']); ?></h1>

        <div class="row">
            <div class="col-md-6">
                <img src="<?php echo htmlspecialchars($game['image']); ?>" 
                     alt="<?php echo htmlspecialchars($game['title']); ?>" 
                     class="img-fluid">
            </div>
            <div class="col-md-6">
                <p class="game-info"><strong>Жанр:</strong> <?php echo htmlspecialchars($game['name_genres']); ?></p>
                <p class="game-info"><strong>Компания:</strong> <?php echo htmlspecialchars($game['name_company']); ?></p>
                <p class="game-info"><strong>Сложность:</strong> <?php echo htmlspecialchars($game['name_complexity']); ?></p>
                <p class="game-info"><strong>Минимальное количество игроков:</strong> <?php echo $game['min_players']; ?></p>
                <p class="game-info"><strong>Максимальное количество игроков:</strong> <?php echo $game['max_players']; ?></p>
                <p class="game-info"><strong>Возраст игроков:</strong> <span class="age"><?php echo $game['age']; ?>+</span></p>
                <p class="game-info"><strong>Стоимость:</strong> <?php echo $game['price']; ?> ₽</p>
                <?php if (isLoggedIn()): ?>
                    <button type="button" class="btn btn-warning" onclick="addToCart(<?php echo $game['id']; ?>)">Добавить в корзину</button>
                <?php endif; ?>
            </div>
        </div>

        <div class="mt-4">
            <h2>Описание</h2>
            <p class="game-info">
                <?php echo nl2br(htmlspecialchars($game['description'])); ?>
            </p>
        </div>
    </div>

    <!--FOOTER BEGIN-->
    <footer>
    <div class="container">
      <footer class="py-5">
        <div class="row">
          <div class="col-6 col-md-2 mb-3">
            <h5>Навигация</h5>
            <ul class="nav flex-column">
              <li class="nav-item mb-2"><a href="index.php" class="nav-link p-0 text-body-secondary">Главная</a></li>
              <li class="nav-item mb-2"><a href="games.php" class="nav-link p-0 text-body-secondary">Список настолок</a></li>
              <li class="nav-item mb-2"><a href="recommendations.php" class="nav-link p-0 text-body-secondary">Подбор игры</a></li>
              <li class="nav-item mb-2"><a href="about-us.php" class="nav-link p-0 text-body-secondary">О нас</a></li>
            </ul>
          </div>

        <div class="d-flex flex-column flex-sm-row justify-content-between py-4 my-4 border-top">
          <p>© 2025 Company, Inc. All rights reserved.</p>
        </div>
      </footer>
    </div>
    </footer>
    <!--FOOTER END-->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script>
    function addToCart(gameId) {
        fetch('cart_actions.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=add&game_id=' + gameId
        })
        .then(response => response.json())
        .then(data => {
            alert(data.message);
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Произошла ошибка при добавлении в корзину');
        });
    }
    </script>
    <script>
        function updateGameData() {
            const gameId = new URLSearchParams(window.location.search).get('id');
            if (!gameId) return;

            fetch(`get_game_data.php?id=${gameId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const game = data.game;
                        document.querySelector('h1').textContent = game.title;
                        document.querySelector('.game-info:nth-child(1)').innerHTML = `<strong>Жанр:</strong> ${game.name_genres}`;
                        document.querySelector('.game-info:nth-child(2)').innerHTML = `<strong>Компания:</strong> ${game.name_company}`;
                        document.querySelector('.game-info:nth-child(3)').innerHTML = `<strong>Сложность:</strong> ${game.name_complexity}`;
                        document.querySelector('.game-info:nth-child(4)').innerHTML = `<strong>Минимальное количество игроков:</strong> ${game.min_players}`;
                        document.querySelector('.game-info:nth-child(5)').innerHTML = `<strong>Максимальное количество игроков:</strong> ${game.max_players}`;
                        document.querySelector('.game-info:nth-child(6)').innerHTML = `<strong>Возраст игроков:</strong> <span class="age">${game.age}+</span>`;
                        document.querySelector('.game-info:nth-child(7)').innerHTML = `<strong>Стоимость:</strong> ${game.price} ₽`;
                        document.querySelector('.game-info:nth-child(8)').innerHTML = game.description;
                        
                        // Обновляем изображение
                        const img = document.querySelector('.col-md-6 img');
                        img.src = game.image_path;
                        img.alt = game.title;
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        // Обновляем данные при загрузке страницы
        document.addEventListener('DOMContentLoaded', updateGameData);

        // Обновляем данные при изменении рейтинга
        document.addEventListener('DOMContentLoaded', function() {
            const ratingForm = document.querySelector('form[action="rate_game.php"]');
            if (ratingForm) {
                ratingForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const formData = new FormData(this);
                    
                    fetch('rate_game.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            updateGameData();
                        } else {
                            alert(data.message || 'Ошибка при обновлении рейтинга');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Произошла ошибка при обновлении рейтинга');
                    });
                });
            }
        });
    </script>
  </body>
</html> 