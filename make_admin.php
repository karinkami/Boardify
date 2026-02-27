<?php
require_once 'auth.php';
require_once 'classes/User.php';

if (isLoggedIn()) {
    $userObj = new User();
    $userId = getCurrentUserId();
    
    try {
        // Проверяем текущий статус
        $userStatus = $userObj->getUserStatus($userId);
        echo "Текущий статус админа: " . ($userStatus['is_admin'] ? 'Да' : 'Нет') . "<br>";
        
        // Пробуем сделать админом
        if ($userObj->makeAdmin($userId)) {
            // Проверяем новый статус
            $newStatus = $userObj->getUserStatus($userId);
            
            if ($newStatus['is_admin']) {
                echo "Пользователь успешно назначен админом!<br>";
                echo "Теперь вы можете <a href='view_cart_logs.php'>просматривать логи корзины</a>";
            } else {
                echo "Ошибка: статус админа не изменился";
            }
        }
    } catch (Exception $e) {
        echo "Произошла ошибка: " . $e->getMessage() . "<br>";
        echo "Попробуйте сначала открыть <a href='check_and_add_column.php'>check_and_add_column.php</a>";
    }
} else {
    echo "Пользователь не залогинен";
} 