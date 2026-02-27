<?php
require_once 'auth.php';
require_once 'classes/Order.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$orderId = $_GET['order_id'] ?? 0;
$order = new Order();
$orderDetails = $order->getOrderById($orderId);

if (!$orderDetails || $orderDetails['user_id'] != getCurrentUserId()) {
    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Boardify | Заказ оформлен</title>
    <link rel="icon" type="image/png" href="source/img/icon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="source/style/style.css">
    <link rel="stylesheet" href="source/style/footer.css">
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
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body text-center">
                        <h1 class="card-title mb-4">Заказ успешно оформлен!</h1>
                        <div class="alert alert-success">
                            <p class="mb-0">Спасибо за ваш заказ! Номер вашего заказа: #<?php echo $orderId; ?></p>
                        </div>
                        
                        <h4 class="mt-4">Детали заказа:</h4>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Игра</th>
                                        <th>Цена</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orderDetails['items'] as $item): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item['title']); ?></td>
                                        <td><?php echo $item['price']; ?> ₽</td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>Итого:</th>
                                        <th><?php echo $orderDetails['total_amount']; ?> ₽</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="mt-4">
                            <h4>Информация о доставке:</h4>
                            <p>
                                Имя: <?php echo htmlspecialchars($orderDetails['name']); ?><br>
                                Email: <?php echo htmlspecialchars($orderDetails['email']); ?><br>
                                Телефон: <?php echo htmlspecialchars($orderDetails['phone']); ?><br>
                                Адрес: <?php echo htmlspecialchars($orderDetails['address']); ?>
                            </p>
                        </div>

                        <div class="mt-4">
                            <a href="games.php" class="btn btn-primary">Продолжить покупки</a>
                            <a href="profile.php" class="btn btn-outline-primary ms-2">Мои заказы</a>
                        </div>
                    </div>
                </div>
            </div>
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
                </div>
                <div class="d-flex flex-column flex-sm-row justify-content-between py-4 my-4 border-top">
                    <p>© 2025 Company, Inc. All rights reserved.</p>
                </div>
            </footer>
        </div>
    </footer>
    <!--FOOTER END-->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 