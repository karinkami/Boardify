<?php
require_once 'auth.php';
require_once 'classes/Order.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$orderId = $_GET['id'] ?? 0;
if (!$orderId) {
    header('Location: profile.php');
    exit;
}

$order = new Order();
$orderInfo = $order->getOrderById($orderId);

// Проверяем, принадлежит ли заказ текущему пользователю
if (!$orderInfo || $orderInfo['user_id'] != getCurrentUserId()) {
    header('Location: profile.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Boardify | Заказ #<?php echo $orderId; ?></title>
    <link rel="icon" type="image/png" href="source/img/icon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="source/style/style.css">
    <link rel="stylesheet" href="source/style/footer.css">
</head>
<body>
    <!-- Шапка сайта (та же, что и в других файлах) -->
    
    <div class="container mt-5 pt-5">
        <h1 class="text-center mb-4">Заказ #<?php echo $orderId; ?></h1>
        
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Информация о заказе</h5>
                        <p><strong>Статус:</strong> <?php echo $orderInfo['status']; ?></p>
                        <p><strong>Дата:</strong> <?php echo date('d.m.Y H:i', strtotime($orderInfo['created_at'])); ?></p>
                        <p><strong>Сумма заказа:</strong> <?php echo number_format($orderInfo['total_amount'], 2); ?> ₽</p>
                        
                        <h5 class="mt-4">Данные для доставки</h5>
                        <p><strong>Имя:</strong> <?php echo htmlspecialchars($orderInfo['name']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($orderInfo['email']); ?></p>
                        <p><strong>Телефон:</strong> <?php echo htmlspecialchars($orderInfo['phone']); ?></p>
                        <p><strong>Адрес:</strong> <?php echo htmlspecialchars($orderInfo['address']); ?></p>
                        
                        <h5 class="mt-4">Товары в заказе</h5>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Товар</th>
                                        <th>Цена</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orderInfo['items'] as $item): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($item['title']); ?></td>
                                            <td><?php echo number_format($item['price'], 2); ?> ₽</td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <div class="text-center">
                    <a href="profile.php" class="btn btn-primary">Вернуться в профиль</a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Футер сайта (тот же, что и в других файлах) -->
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 