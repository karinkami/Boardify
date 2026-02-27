<?php
require_once 'Database.php';

class Order extends Database {
    // Добавляем свойство для хранения последней ошибки
    private $lastError = '';

    public function createOrder($userId, $name, $email, $address, $phone, $totalAmount) {
        $sql = "INSERT INTO Orders (user_id, name, email, address, phone, total_amount, status) 
                VALUES (?, ?, ?, ?, ?, ?, 'pending')";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("issssd", $userId, $name, $email, $address, $phone, $totalAmount);
        
        // Сбрасываем предыдущую ошибку перед новой операцией
        $this->lastError = '';

        try {
            // Включаем режим исключений для mysqli
            // Это должно заставить mysqli выбрасывать исключения на ошибки, включая ошибки триггеров
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

            // Пытаемся выполнить запрос
            $stmt->execute();
            
            // Если выполнение дошло сюда без исключения, значит INSERT прошел (возможно, триггеры не сработали или данные были валидны)
            return $this->conn->insert_id;
            
        } catch (mysqli_sql_exception $e) {
            // Если mysqli_sql_exception выброшено, это, вероятно, ошибка триггера
            // Сохраняем текст ошибки в свойство класса
            $this->lastError = $e->getMessage();
            return false; // Возвращаем false, чтобы показать, что заказ не создан
        } catch (Exception $e) {
            // Перехватываем другие возможные исключения
            $this->lastError = "Произошла внутренняя ошибка: " . $e->getMessage();
            return false;
        } finally {
             // Важно: Здесь можно было бы сбросить mysqli_report, если бы не было других операций,
             // но пока оставим включенным для всех операций Order класса
             // mysqli_report(MYSQLI_REPORT_OFF);
        }
    }
    
    public function addOrderItem($orderId, $gameId, $price) {
        $sql = "INSERT INTO Order_Items (order_id, game_id, price) VALUES (?, ?, ?)";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iid", $orderId, $gameId, $price);
        return $stmt->execute();
    }
    
    public function getOrderById($orderId) {
        // Получаем основную информацию о заказе
        $sql = "SELECT o.*, u.user_name 
                FROM Orders o 
                JOIN users u ON o.user_id = u.id 
                WHERE o.id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
        $result = $stmt->get_result();
        $order = $result->fetch_assoc();
        
        if (!$order) {
            return null;
        }
        
        // Получаем товары заказа
        $sql = "SELECT oi.*, g.title 
                FROM Order_Items oi 
                JOIN Bord_Games g ON oi.game_id = g.id 
                WHERE oi.order_id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $items = [];
        while ($item = $result->fetch_assoc()) {
            $items[] = $item;
        }
        
        $order['items'] = $items;
        return $order;
    }
    
    public function getUserOrders($userId) {
        $sql = "SELECT o.*, 
                (SELECT COUNT(*) FROM Order_Items WHERE order_id = o.id) as items_count
                FROM Orders o 
                WHERE o.user_id = ? 
                ORDER BY o.created_at DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        return $stmt->get_result();
    }
    
    public function updateOrderStatus($orderId, $status) {
        $sql = "UPDATE Orders SET status = ? WHERE id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $status, $orderId);
        return $stmt->execute();
    }

    // Метод для получения последней сохраненной ошибки
    public function getLastError() {
        // Возвращаем ошибку, которая была явно сохранена
        return $this->lastError;
    }

    public function deleteOrder($orderId) {
        // Сначала удаляем связанные записи
        $sql = "DELETE FROM Order_Items WHERE order_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
        
        // Затем удаляем сам заказ
        $sql = "DELETE FROM Orders WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $orderId);
        return $stmt->execute();
    }
}
?> 