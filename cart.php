<?php
require_once 'auth.php';
require_once 'classes/Cart.php';
require_once 'database/db_connection.php';  // Добавляем подключение к БД

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$cart = new Cart();
$cartItems = $cart->getCartItems(getCurrentUserId());
$totalAmount = $cart->getCartTotal(getCurrentUserId());

$error = '';
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'empty_fields':
            $error = 'Пожалуйста, заполните все поля';
            break;
        case 'empty_cart':
            $error = 'Корзина пуста';
            break;
        case 'order_failed':
            $error = 'Ошибка при оформлении заказа';
            break;
    }
}

try {
    // Получаем количество товаров в корзине
    $stmt = $pdo->prepare("SELECT get_cart_items_count(?) as items_count");
    $stmt->execute([getCurrentUserId()]);
    $cartCount = $stmt->fetch(PDO::FETCH_ASSOC)['items_count'];
    
    // Получаем товары в корзине
    $stmt = $pdo->prepare("
        SELECT g.*, c.name_company, gn.name_genres, cp.name_complexity 
        FROM Shopping_Cart sc 
        JOIN Bord_Games g ON sc.game_id = g.id 
        JOIN Company_Manufacturer c ON g.company_id = c.id 
        JOIN Genres gn ON g.genre_id = gn.id 
        JOIN Complexity cp ON g.complexity_id = cp.id 
        WHERE sc.user_id = ?
    ");
    $stmt->execute([getCurrentUserId()]);
    $cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Считаем общую сумму
    $total = 0;
    foreach ($cartItems as $item) {
        $total += $item['price'];
    }
} catch (PDOException $e) {
    $error = 'Ошибка базы данных: ' . $e->getMessage();
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Boardify | Корзина</title>
    <link rel="icon" type="image/png" href="source/img/icon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="source/style/style.css">
    <link rel="stylesheet" href="source/style/footer.css">
    <style>
        .toast-container {
            z-index: 1050;
        }

        .toast {
            min-width: 250px;
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }

        .card {
            transition: all 0.3s ease;
        }

        .btn-close-white {
            filter: brightness(0) invert(1);
        }

        /* Анимация для карточек товаров */
        @keyframes slideOut {
            from {
                opacity: 1;
                transform: translateX(0);
            }
            to {
                opacity: 0;
                transform: translateX(20px);
            }
        }

        .card.removing {
            animation: slideOut 0.3s ease forwards;
        }
    </style>
</head>
<body>
    <!-- Шапка -->
    <header class="p-3 fixed-top">
        <div class="container">
            <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">
                <a href="index.php" class="d-flex align-items-center mb-2 mb-lg-0 text-white text-decoration-none">
                    <img src="source/img/icon.png" width="40" height="40" role="img" aria-label="Boardify">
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

    <div class="container mt-5 pt-5">
        <h1 class="text-center mb-4">Корзина</h1>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="alert alert-info">
            В корзине <?php echo $cartCount; ?> товаров на сумму <?php echo $total; ?> руб.
        </div>

        <?php if (empty($cartItems)): ?>
            <div class="alert alert-info">
                Ваша корзина пуста. <a href="games.php">Перейти к покупкам</a>
            </div>
        <?php else: ?>
            <div class="row">
                <div class="col-md-8">
                    <?php foreach ($cartItems as $item): ?>
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h5 class="card-title"><?php echo htmlspecialchars($item['title']); ?></h5>
                                        <p class="card-text">
                                            Цена: <?php echo $item['price']; ?> ₽
                                        </p>
                                    </div>
                                    <form action="cart_actions.php" method="POST" class="remove-form">
                                        <input type="hidden" name="action" value="remove">
                                        <input type="hidden" name="game_id" value="<?php echo $item['id']; ?>">
                                        <button type="submit" class="btn btn-danger">Удалить</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Итого</h5>
                            <p class="card-text">Сумма заказа: <?php echo number_format($totalAmount, 2); ?> ₽</p>
                            
                            <form action="cart_actions.php" method="POST" id="orderForm">
                                <input type="hidden" name="action" value="order">
                                
                                <div class="mb-3">
                                    <label for="name" class="form-label">Имя</label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="text" class="form-control" id="email" name="email" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Телефон</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="address" class="form-label">Адрес доставки</label>
                                    <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                                </div>
                                
                                <button type="submit" class="btn btn-primary w-100">Оформить заказ</button>
                            </form>
                            
                            <form action="cart_actions.php" method="POST" class="mt-3">
                                <input type="hidden" name="action" value="clear">
                                <button type="submit" class="btn btn-outline-danger w-100">Очистить корзину</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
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
                </div>
                <div class="d-flex flex-column flex-sm-row justify-content-between py-4 my-4 border-top">
                    <p>© 2025 Company, Inc. All rights reserved.</p>
                </div>
            </footer>
        </div>
    </footer>
    <!--FOOTER END-->

    <!-- Модальные окна для валидации -->
    <div class="modal fade" id="phoneValidationModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Проверка номера телефона</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="phoneValidationResult"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Подключаем jQuery перед Bootstrap -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Функция для обновления общей суммы и количества товаров
        function updateCartStats() {
            fetch('get_cart_stats.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Обновляем сумму
                        const totalElement = document.querySelector('.col-md-4 .card-text');
                        if (totalElement) {
                            totalElement.textContent = 'Сумма заказа: ' + data.total_sum + ' ₽';
                        }
                        
                        // Обновляем количество товаров
                        const cartInfo = document.querySelector('.alert-info');
                        if (cartInfo) {
                            cartInfo.textContent = 'В корзине ' + data.items_count + ' товаров на сумму ' + data.total_sum + ' ₽';
                        }
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        // Функция для показа уведомления
        function showToast(message, isSuccess = true) {
            const toast = document.getElementById('cartToast');
            const toastBody = toast.querySelector('.toast-body');
            
            toastBody.textContent = message;
            toast.classList.remove('bg-success', 'bg-danger');
            toast.classList.add(isSuccess ? 'bg-success' : 'bg-danger');
            
            const bsToast = new bootstrap.Toast(toast, {
                animation: true,
                autohide: true,
                delay: 3000
            });
            bsToast.show();
        }

        // Обработчик форм удаления
        document.querySelectorAll('.remove-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                fetch('cart_actions.php', {
                    method: 'POST',
                    body: new FormData(this)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const cartItem = this.closest('.card');
                        cartItem.style.transition = 'all 0.3s ease';
                        cartItem.style.opacity = '0';
                        cartItem.style.transform = 'translateX(20px)';
                        
                        setTimeout(() => {
                            cartItem.remove();
                            updateCartStats(); // Обновляем статистику корзины
                            showToast(data.message, true);
                            
                            if (data.stats && data.stats.total_items === 0) {
                                setTimeout(() => {
                                    window.location.reload();
                                }, 1000);
                            }
                        }, 300);
                    } else {
                        showToast(data.message || 'Ошибка при удалении товара', false);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Произошла ошибка при удалении товара', false);
                });
            });
        });

        // Обработчик очистки корзины
        document.querySelector('form[action="cart_actions.php"] input[name="action"][value="clear"]').closest('form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (confirm('Вы уверены, что хотите очистить корзину?')) {
                fetch('cart_actions.php', {
                    method: 'POST',
                    body: new FormData(this)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message, true);
                        updateCartStats(); // Обновляем статистику корзины
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000);
                    } else {
                        showToast(data.message || 'Ошибка при очистке корзины', false);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Произошла ошибка при очистке корзины', false);
                });
            }
        });

        // Обновляем статистику при загрузке страницы
        document.addEventListener('DOMContentLoaded', updateCartStats);

        // Обработчик отправки формы заказа
        document.getElementById('orderForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            formData.append('action', 'validate_order');
            
            fetch('cart_actions.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                console.log('Server response:', data);
                
                if (!data.success && !data.phone_valid) {
                    // Если AJAX запрос не success И телефон не валиден, показываем ошибку
                    showToast(data.phone_error || data.message || 'Ошибка при проверке данных телефона', false);
                    console.error('Validation error:', data.debug_error);
                    return;
                } else if (!data.success) {
                     // Другая ошибка AJAX запроса (например, заполните поля)
                     showToast(data.message || 'Ошибка при проверке данных', false);
                     console.error('AJAX error:', data.debug_error);
                     return;
                }

                // Показываем результат валидации телефона в модальном окне
                const phoneModal = document.getElementById('phoneValidationModal');
                const phoneModalInstance = new bootstrap.Modal(phoneModal);
                
                if (data.phone_valid) {
                    phoneModal.querySelector('.modal-body').innerHTML = '<p class="text-success">✓ Номер телефона валидный</p>';
                } else {
                    // Это условие по идее не должно достигаться благодаря предыдущему if, но на всякий случай
                    phoneModal.querySelector('.modal-body').innerHTML = '<p class="text-danger">✗ ' + (data.phone_error || data.debug_error || 'Невалидный номер телефона') + '</p>';
                }
                phoneModalInstance.show();

                // После закрытия модального окна телефона, если телефон валиден, отправляем форму
                phoneModal.addEventListener('hidden.bs.modal', function handler() {
                     // Удаляем этот слушатель, чтобы он не срабатывал снова
                     phoneModal.removeEventListener('hidden.bs.modal', handler);

                     if (data.phone_valid) {
                         // Телефон валиден, отправляем форму для окончательного оформления заказа
                         document.getElementById('orderForm').submit();
                     } else {
                         // Телефон не валиден, форма не отправляется, пользователь видит ошибку в тосте
                     }
                 }, { once: true }); // Опция once: true автоматически удаляет слушатель после срабатывания
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Произошла ошибка при проверке данных', false);
            });
        });
    </script>

    <!-- Добавить перед закрывающим тегом body -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="cartToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <!-- Здесь будет текст уведомления -->
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>
</body>
</html> 