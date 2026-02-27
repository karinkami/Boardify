<?php
require_once 'auth.php';
require_once 'classes/Cart.php';
require_once 'classes/Order.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Необходима авторизация']);
    exit;
}

$action = $_POST['action'] ?? '';
$gameId = $_POST['game_id'] ?? 0;

// Добавим отладочную информацию
error_log("Cart action: " . $action . ", game_id: " . $gameId);

$cart = new Cart();
$order = new Order();

// В начале файла, где обрабатываются ошибки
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
        case 'invalid_phone':
            $error = 'Невалидный номер телефона. Номер должен содержать 11 цифр и начинаться с 7 или 8';
            break;
        // Убираем обработку ошибки email
        // case 'invalid_email':
        //     $error = 'Невалидный email адрес';
        //     break;
    }
}

try {
    switch ($action) {
        case 'validate_order':
            // Получаем данные формы
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? ''; // Оставляем поле, т.к. оно в форме
            $phone = $_POST['phone'] ?? '';
            $address = $_POST['address'] ?? '';

            // Отладочная информация
            error_log("Validate order attempt - Phone: $phone, Email: $email");

            // Проверяем заполнение всех полей (кроме email, если он не обязателен для заказа)
            // Если email все еще обязателен в форме, оставьте эту проверку
            if (empty($name) || empty($phone) || empty($address)) {
                 echo json_encode([
                     'success' => false,
                     'message' => 'Пожалуйста, заполните все обязательные поля',
                     'phone_valid' => false,
                     'email_valid' => true // Email всегда валиден с точки зрения этой проверки
                 ]);
                 exit;
             }

            try {
                // Создаем временный заказ для проверки триггера телефона
                error_log("Attempting to create order with phone: '$phone' and email: '$email'");
                
                $tempOrderId = $order->createOrder(
                    getCurrentUserId(),
                    $name,
                    $email,
                    $address,
                    $phone,
                    0 // Временная сумма
                );

                $error = $order->getLastError(); // Получаем ошибку, которая была сохранена в createOrder
                error_log("Order creation result - ID: " . ($tempOrderId ? $tempOrderId : 'null') . ", Error: " . ($error ? $error : 'none'));

                $phoneValid = true;
                $phoneError = '';

                // Если createOrder вернул false И есть сохраненная ошибка
                if (!$tempOrderId && $error) {
                     // Проверяем только ошибку триггера телефона
                     if (strpos($error, 'Невалидный номер телефона') !== false) {
                         $phoneValid = false;
                         $phoneError = $error;
                         error_log("Phone validation failed: " . $error);
                     } else {
                         // Если есть ошибка, но она не от телефонного триггера
                         // Это может быть другая ошибка MySQL
                         error_log("Other MySQL error: " . $error);
                         // Можно отправить это как общую ошибку
                         $phoneError = 'Ошибка базы данных: ' . $error; // Или просто $error
                         $phoneValid = false;
                     }
                } else if ($tempOrderId) {
                    // Если заказ создан, даже временный, удаляем его
                    $order->deleteOrder($tempOrderId);
                    error_log("Temporary order deleted");
                    // Здесь phoneValid остается true по умолчанию
                }

                $response = [
                    'success' => true, // Указываем true, т.к. сам AJAX запрос выполнен успешно, даже если валидация провалилась
                    'phone_valid' => $phoneValid,
                    'email_valid' => true, // Email всегда валиден с точки зрения этой AJAX проверки
                    'phone_error' => $phoneError,
                    'email_error' => '', // Ошибок email не ожидаем
                    'debug_error' => $error // debug_error теперь точно содержит ошибку из триггера телефона, если она была
                ];
                error_log("Sending response: " . json_encode($response));
                echo json_encode($response);
            } catch (Exception $e) {
                // Этот блок перехватывает исключения, которые не являются mysqli_sql_exception
                error_log("Exception in validate_order: " . $e->getMessage());
                echo json_encode([
                    'success' => false,
                    'message' => 'Ошибка при проверке данных: ' . $e->getMessage(),
                    'debug_error' => $e->getMessage()
                ]);
            }
            break;

        case 'add':
            // Проверяем существование игры
            if (!$gameId) {
                throw new Exception("ID игры не указан");
            }
            
            // Пробуем добавить в корзину
            if ($cart->addToCart(getCurrentUserId(), $gameId)) {
                // Получаем обновленную статистику
                $stats = $cart->getCartStats(getCurrentUserId());
                echo json_encode([
                    'success' => true,
                    'message' => 'Товар успешно добавлен в корзину',
                    'stats' => $stats
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Товар уже есть в корзине'
                ]);
            }
            break;
            
        case 'remove':
            if ($cart->removeFromCart(getCurrentUserId(), $gameId)) {
                $stats = $cart->getCartStats(getCurrentUserId());
                echo json_encode([
                    'success' => true,
                    'message' => 'Товар удален из корзины',
                    'stats' => $stats
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Ошибка при удалении товара'
                ]);
            }
            break;
            
        case 'order':
            // Проверяем наличие товаров в корзине
            $cartItems = $cart->getCartItems(getCurrentUserId());
            if ($cartItems->num_rows === 0) {
                header('Location: cart.php?error=empty_cart');
                exit;
            }

            // Получаем данные формы
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $address = $_POST['address'] ?? '';

            // Проверяем заполнение всех полей
            if (empty($name) || empty($email) || empty($phone) || empty($address)) {
                header('Location: cart.php?error=empty_fields');
                exit;
            }

            // Получаем общую сумму заказа
            $totalAmount = $cart->getCartTotal(getCurrentUserId());

            // Создаем заказ
            $orderId = $order->createOrder(
                getCurrentUserId(),
                $name,
                $email,
                $address,
                $phone,
                $totalAmount
            );

            if (!$orderId) {
                // Здесь обрабатываем ошибки при финальном оформлении заказа
                $error = $order->getLastError();
                if (strpos($error, 'Невалидный номер телефона') !== false) {
                    header('Location: cart.php?error=invalid_phone');
                } else {
                    // Для других ошибок (например, email валидации, если бы она была) показываем общую ошибку
                    header('Location: cart.php?error=order_failed');
                }
                exit;
            }

            // Добавляем товары в заказ
            $cartItems = $cart->getCartItems(getCurrentUserId());
            $success = true;
            
            while ($item = $cartItems->fetch_assoc()) {
                if (!$order->addOrderItem($orderId, $item['id'], $item['price'])) {
                    $success = false;
                    break;
                }
            }

            if ($success) {
                // Очищаем корзину
                $cart->clearCart(getCurrentUserId());
                // Перенаправляем на страницу заказа
                header('Location: order.php?id=' . $orderId);
                exit;
            } else {
                header('Location: cart.php?error=order_failed');
                exit;
            }
            break;
        
        case 'clear':
            if ($cart->clearCart(getCurrentUserId())) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Корзина очищена'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Ошибка при очистке корзины'
                ]);
            }
            break;
        
        default:
            echo json_encode([
                'success' => false,
                'message' => 'Неизвестное действие'
            ]);
    }
} catch (Exception $e) {
    error_log("Cart action error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Ошибка: ' . $e->getMessage()
    ]);
}
?> 