<?php
require_once 'auth.php';
require_once 'classes/User.php';

$user = new User();
$karinaData = $user->getUserByEmail('karina');

if ($karinaData) {
    $userId = $karinaData['id'];
    try {
        if ($user->makeAdmin($userId)) {
            echo "Пользователь karina успешно назначен админом!<br>";
            echo "Теперь она может <a href='view_cart_logs.php'>просматривать логи корзины</a>";
        } else {
            echo "Ошибка при назначении админа: " . $user->getLastError();
        }
    } catch (Exception $e) {
        echo "Произошла ошибка: " . $e->getMessage() . "<br>";
        echo "Попробуйте сначала открыть <a href='check_and_add_column.php'>check_and_add_column.php</a>";
    }
} else {
    echo "Пользователь karina не найден";
}
?>