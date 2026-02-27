<?php
require_once 'auth.php';
require_once 'database/db_connection.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Not authorized']);
    exit;
}

try {
    // Получаем количество товаров
    $stmt = $pdo->prepare("SELECT get_cart_items_count(?) as items_count");
    $stmt->execute([getCurrentUserId()]);
    $itemsCount = $stmt->fetch(PDO::FETCH_ASSOC)['items_count'];
    
    // Получаем общую сумму
    $stmt = $pdo->prepare("
        SELECT SUM(g.price) as total_sum
        FROM Shopping_Cart sc 
        JOIN Bord_Games g ON sc.game_id = g.id 
        WHERE sc.user_id = ?
    ");
    $stmt->execute([getCurrentUserId()]);
    $totalSum = $stmt->fetch(PDO::FETCH_ASSOC)['total_sum'] ?? 0;
    
    echo json_encode([
        'success' => true,
        'items_count' => $itemsCount,
        'total_sum' => number_format($totalSum, 2)
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
} 