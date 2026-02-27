<?php
require_once 'auth.php';
require_once 'classes/Game.php';

header('Content-Type: application/json');

$gameId = $_GET['id'] ?? null;
if (!$gameId) {
    echo json_encode(['success' => false, 'message' => 'ID игры не указан']);
    exit;
}

$gameObj = new Game();
$game = $gameObj->getGameById($gameId);

if (!$game) {
    echo json_encode(['success' => false, 'message' => 'Игра не найдена']);
    exit;
}

// Используем путь к изображению из базы данных
$game['image_path'] = $game['image'];

echo json_encode([
    'success' => true,
    'game' => $game
]); 