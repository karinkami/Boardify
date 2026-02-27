<?php
require_once 'auth.php';
require_once 'classes/Rating.php';

if (!isLoggedIn()) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Необходимо авторизоваться']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $gameId = $_POST['game_id'] ?? 0;
    $rating = $_POST['rating'] ?? 0;
    
    if ($gameId && $rating) {
        $ratingObj = new Rating();
        if ($ratingObj->addRating(getCurrentUserId(), $gameId, $rating)) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Рейтинг успешно обновлен']);
            exit;
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Ошибка при обновлении рейтинга']);
    exit;
}

header('Content-Type: application/json');
echo json_encode(['success' => false, 'message' => 'Неверный метод запроса']);
exit;
?> 