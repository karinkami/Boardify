<?php
require_once 'auth.php';
require_once 'classes/User.php';

if (isLoggedIn()) {
    $user = new User();
    $userId = getCurrentUserId();
    $sql = "SELECT id, user_name, is_admin FROM users WHERE id = '$userId'";
    $result = $user->query($sql);
    $user = $result->fetch_assoc();
    
    echo "Текущий пользователь:<br>";
    echo "ID: " . $user['id'] . "<br>";
    echo "Имя: " . $user['user_name'] . "<br>";
    echo "Админ: " . ($user['is_admin'] ? 'Да' : 'Нет') . "<br>";
} else {
    echo "Пользователь не залогинен";
}

$user = new User();
$username = 'vova';

$userData = $user->getUserByLogin($username);

echo "Данные пользователя:\n";
if ($userData) {
    echo "ID: " . $userData['id'] . "\n";
    echo "Username: " . $userData['user_name'] . "\n";
    echo "Password hash: " . $userData['password_hash'] . "\n";
    
    // Проверяем пароль
    $test_password = '123';
    $is_valid = password_verify($test_password, $userData['password_hash']);
    echo "\nПроверка пароля '123': " . ($is_valid ? "OK" : "FAILED") . "\n";
} else {
    echo "Пользователь не найден\n";
}
?> 