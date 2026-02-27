<?php
require_once 'auth.php';
require_once 'classes/User.php';

// Проверяем, является ли пользователь админом
if (!isAdmin()) {
    die('Доступ запрещен');
}

$userObj = new User();
$sql = "SELECT cl.*, u.user_name 
        FROM Cart_Logs cl 
        JOIN users u ON cl.user_id = u.id 
        ORDER BY cl.created_at DESC";
try {
    $result = $userObj->executeQuery($sql);
} catch (Exception $e) {
    die('Ошибка при получении логов: ' . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cart Logs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2>История изменений корзины</h2>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Пользователь</th>
                    <th>Действие</th>
                    <th>Количество товаров</th>
                    <th>Сумма</th>
                    <th>Дата</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['id']); ?></td>
                        <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                        <td><?php echo $row['action'] === 'add' ? 'Добавление' : 'Удаление'; ?></td>
                        <td><?php echo htmlspecialchars($row['total_items']); ?></td>
                        <td><?php echo number_format($row['total_sum'], 2); ?> ₽</td>
                        <td><?php echo date('d.m.Y H:i:s', strtotime($row['created_at'])); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html> 