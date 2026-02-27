<?php
require_once 'auth.php';
require_once 'classes/Game.php';

$gameObj = new Game();
$sort = $_GET['sort'] ?? 'title';
$order = $_GET['order'] ?? 'asc';

$games = $gameObj->getAllGames($sort, $order);

// Добавить сообщения об успехе/ошибке
$message = '';
if (isset($_GET['rated'])) {
    $message = '<div class="alert alert-success">Оценка успешно сохранена!</div>';
} elseif (isset($_GET['error'])) {
    $message = '<div class="alert alert-danger">Ошибка при сохранении оценки</div>';
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Boardify | Список игр</title>
    <link rel="icon" 
      type="image/png" 
      href="source/img/icon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="source/style/style.css">
    <link rel="stylesheet" href="source/style/list.css">
    <link rel="stylesheet" href="source/style/footer.css">
    <style>
        .game-card {
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .game-card img {
            width: 100%;
            height: 200px;
            object-fit: contain;
            background-color: #f8f9fa;
            padding: 10px;
        }
        .card-body {
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .card-text {
            flex: 1;
        }
        .card-footer {
            margin-top: auto;
        }
        .rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
            gap: 2px;
        }
        .rating input {
            display: none;
        }
        .rating label {
            cursor: pointer;
            font-size: 25px;
            color: #ddd;
            padding: 0 2px;
            transition: color 0.2s;
        }
        .rating input:checked ~ label,
        .rating label:hover,
        .rating label:hover ~ label {
            color: #ffd700;
        }
        .btn-group {
            display: flex;
            gap: 5px;
        }
        .btn-group .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
            white-space: nowrap;
        }
        .rating-display {
            color: #ffd700;
            font-size: 20px;
            letter-spacing: 2px;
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
              <a href="logout.php"><button type="button" class="btn btn-warning">Выход (<?php echo htmlspecialchars(getCurrentUsername()); ?>)</button></a>
            <?php else: ?>
              <a href="register.php"><button type="button" class="btn btn-outline-light me-2">Регистрация</button></a>
              <a href="login.php"><button type="button" class="btn btn-warning">Вход</button></a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </header>
    <!-- Конец шапки --> 
    <section class="py-5 text-center container">
      <div class="row py-lg-5">
        <div class="col-lg-6 col-md-8 mx-auto">
          <p style="font-family: 'Playfair Display', Georgia, serif; font-size: 46px; line-height: 1.6; color: #333;">
           Список настольных игр
        </p>
        </div>
      </div>
    </section>
  
    <?php if ($message): ?>
        <div class="container mt-3">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>
  
    <div class="album py-4">
      <div class="container">
        <!-- Search Filters -->
        <div class="search-filters mb-4">
          <div class="row g-3 align-items-center">
            <div class="col-md-12 col-lg-12">
              <div class="d-flex align-items-center">
                <input type="text" id="gameSearch" class="form-control w-75 me-3" placeholder="Поиск игр...">
              </div>
              <div class="row mt-3">
              <div class="col-md-6">
                <div class="mb-3">
                  <label for="genre" class="form-label">Жанр:</label>
                  <select class="form-select form-select-lg form-control" id="genre">
                    <option value="">Все жанры</option>
                    <option value="Стратегическая">Стратегическая</option>
                    <option value="Ролевая">Ролевая</option>
                    <option value="Детективная">Детективная</option>
                    <option value="Логическая">Логическая</option>
                  </select>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">Сортировка:</label>
                  <div class="btn-group">
                    <button type="button" class="btn btn-gradient-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                      Сортировать
                    </button>
                    <ul class="dropdown-menu">
                      <li><a class="dropdown-item sort-link" href="?sort=title&order=asc">По алфавиту</a></li>
                      <li><a class="dropdown-item sort-link" href="?sort=price&order=asc">По цене (возр.)</a></li>
                      <li><a class="dropdown-item sort-link" href="?sort=price&order=desc">По цене (убыв.)</a></li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
    
        <!-- Album Display -->
        <div class="album-container">
          <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3" id="albumContainer">
            <?php while ($game = $games->fetch_assoc()): ?>
              <div class="col">
                <div class="card shadow-sm game-card">
                  <img src="<?php echo htmlspecialchars($game['image']); ?>" alt="<?php echo htmlspecialchars($game['title']); ?>" class="card-img-top">
                  <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($game['title']); ?></h5>
                    <p class="card-text">
                      Компания: <?php echo htmlspecialchars($game['name_company']); ?><br>
                      Жанр: <?php echo htmlspecialchars($game['name_genres']); ?><br>
                      Сложность: <?php echo htmlspecialchars($game['name_complexity']); ?><br>
                      Игроки: <?php echo $game['min_players']; ?>-<?php echo $game['max_players']; ?><br>
                      Возраст: <?php echo $game['age']; ?>+<br>
                      Цена: <?php echo $game['price']; ?> ₽<br>
                      Рейтинг: 
                      <span class="rating-display">
                        <?php 
                        $rating = number_format($game['average_rating'], 1);
                        $fullStars = floor($rating);
                        $halfStar = $rating - $fullStars >= 0.5;
                        
                        for($i = 0; $i < $fullStars; $i++) {
                            echo '★';
                        }
                        if($halfStar) {
                            echo '½';
                        }
                        for($i = $fullStars + ($halfStar ? 1 : 0); $i < 5; $i++) {
                            echo '☆';
                        }
                        ?>
                      </span>
                      (<?php echo $rating; ?>/5)
                    </p>
                    <?php if (isLoggedIn()): ?>
                      <div class="card-footer bg-transparent border-0">
                        <div class="d-flex flex-column gap-2">
                          <div class="btn-group">
                            <button onclick="addToCart(<?php echo $game['id']; ?>)" class="btn btn-warning">Купить</button>
                            <a href="game.php?id=<?php echo $game['id']; ?>" class="btn btn-outline-secondary">Подробнее</a>
                          </div>
                          <form action="rate_game.php" method="POST" class="rating">
                            <input type="hidden" name="game_id" value="<?php echo $game['id']; ?>">
                            <?php 
                            $userRating = $gameObj->getUserRating($game['id'], getCurrentUserId());
                            for($i = 5; $i >= 1; $i--): 
                            ?>
                                <input type="radio" name="rating" value="<?php echo $i; ?>" 
                                       id="star<?php echo $i; ?>_<?php echo $game['id']; ?>"
                                       <?php echo $userRating == $i ? 'checked' : ''; ?>>
                                <label for="star<?php echo $i; ?>_<?php echo $game['id']; ?>">★</label>
                            <?php endfor; ?>
                            <button type="submit" class="btn btn-sm btn-outline-primary ms-2">Оценить</button>
                          </form>
                        </div>
                      </div>
                    <?php else: ?>
                      <div class="card-footer bg-transparent border-0">
                        <div class="d-flex justify-content-between align-items-center">
                          <a href="game.php?id=<?php echo $game['id']; ?>" class="btn btn-outline-secondary">Подробнее</a>
                          <small class="text-body-secondary"><?php echo $game['price']; ?> ₽</small>
                        </div>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            <?php endwhile; ?>
          </div>
        </div>
      </div>
    </div>
    
    <div class="toast align-items-center" role="alert" aria-live="assertive" aria-atomic="true" id="liveToast">
      <div class="d-flex">
        <div class="toast-body">
          Товар добавлен в корзину
        </div>
        <button id="closeToastButton" class="btn-close me-2 m-auto" aria-label="Close"></button>
      </div>
    </div>

    <!--FOOTER BEGIN-->
    <p></p>
    <p></p>
    <p></p>
    <p></p>
    <p></p>
    <p></p>
    <p></p>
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
    // Функция для отображения уведомления о корзине
    function showCartNotification(message, type = 'info') {
        const toast = document.getElementById('cartToast');
        const toastBody = toast.querySelector('.toast-body');
        toastBody.textContent = message;
        toast.classList.remove('bg-info', 'bg-success', 'bg-warning');
        toast.classList.add(`bg-${type}`);
        
        const bsToast = new bootstrap.Toast(toast);
        bsToast.show();
    }

    // Обновляем функцию addToCart
    function addToCart(gameId) {
        console.log('Adding game to cart:', gameId);
        
        fetch('cart_actions.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=add&game_id=' + gameId
        })
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            if (data.success) {
                fetch('get_cart_stats.php')
                .then(response => response.json())
                .then(stats => {
                    const message = `Товар добавлен в корзину\n` +
                                  `Общая сумма: ${stats.total_sum} ₽`;
                    showCartNotification(message, 'success');
                });
            } else {
                showCartNotification('Ошибка при добавлении товара', 'warning');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showCartNotification('Произошла ошибка', 'warning');
        });
    }

    // Добавляем обработчик для удаления из корзины
    function removeFromCart(gameId) {
        fetch('cart_actions.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=remove&game_id=' + gameId
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                fetch('get_cart_stats.php')
                .then(response => response.json())
                .then(stats => {
                    const message = `Товар удален из корзины\n` +
                                  `Осталось товаров: ${stats.total_items}\n` +
                                  `Общая сумма: ${stats.total_sum} ₽`;
                    showCartNotification(message, 'info');
                });
            } else {
                showCartNotification('Ошибка при удалении товара', 'warning');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showCartNotification('Произошла ошибка', 'warning');
        });
    }

    // Close toast button functionality
    document.getElementById('closeToastButton').addEventListener('click', function() {
        const toast = document.getElementById('liveToast');
        const bsToast = bootstrap.Toast.getInstance(toast);
        bsToast.hide();
    });

    // Search functionality
    document.getElementById('gameSearch').addEventListener('input', function(e) {
        const searchText = e.target.value.toLowerCase();
        const gameCards = document.querySelectorAll('.card');
        
        gameCards.forEach(card => {
            const title = card.querySelector('.card-title').textContent.toLowerCase();
            if (title.includes(searchText)) {
                card.closest('.col').style.display = '';
            } else {
                card.closest('.col').style.display = 'none';
            }
        });
    });

    // Genre filter functionality
    function getUrlParameter(name) {
        name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
        var regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
        var results = regex.exec(location.search);
        return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
    }

    // При загрузке страницы восстанавливаем выбранный жанр
    document.addEventListener('DOMContentLoaded', function() {
        const genreParam = getUrlParameter('genre');
        if (genreParam) {
            document.getElementById('genre').value = genreParam;
            filterByGenre(genreParam);
        }
    });

    // Выносим логику фильтрации в отдельную функцию
    function filterByGenre(genre) {
        const selectedGenre = genre.toLowerCase();
        const gameCards = document.querySelectorAll('.card');
        
        gameCards.forEach(card => {
            const genre = card.querySelector('.card-text').textContent.toLowerCase();
            if (!selectedGenre || genre.includes(selectedGenre)) {
                card.closest('.col').style.display = '';
            } else {
                card.closest('.col').style.display = 'none';
            }
        });
    }

    // Обновляем обработчик изменения жанра
    document.getElementById('genre').addEventListener('change', function(e) {
        const selectedGenre = e.target.value;
        const currentUrl = new URL(window.location.href);
        
        if (selectedGenre) {
            currentUrl.searchParams.set('genre', selectedGenre);
        } else {
            currentUrl.searchParams.delete('genre');
        }
        
        window.history.pushState({}, '', currentUrl);
        filterByGenre(selectedGenre);
    });

    // Обновляем ссылки сортировки, чтобы сохранять параметр жанра
    document.querySelectorAll('.dropdown-menu a').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const currentUrl = new URL(this.href);
            const genreParam = getUrlParameter('genre');
            if (genreParam) {
                currentUrl.searchParams.set('genre', genreParam);
            }
            window.location.href = currentUrl.toString();
        });
    });

    document.querySelectorAll('form.rating').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('rate_game.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Перезагружаем страницу с параметром rated
                    window.location.href = window.location.pathname + '?rated=1' + 
                        (window.location.search.includes('genre=') ? '&' + window.location.search.split('&').find(param => param.startsWith('genre=')) : '') +
                        (window.location.search.includes('sort=') ? '&' + window.location.search.split('&').find(param => param.startsWith('sort=')) : '') +
                        (window.location.search.includes('order=') ? '&' + window.location.search.split('&').find(param => param.startsWith('order=')) : '');
                } else {
                    window.location.href = window.location.pathname + '?error=1';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                window.location.href = window.location.pathname + '?error=1';
            });
        });
    });
    </script>

    <!-- Добавить перед закрывающим тегом body -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="cartToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <strong class="me-auto">Корзина</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body"></div>
        </div>
    </div>
  </body>
</html> 