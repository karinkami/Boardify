<?php
require_once 'Database.php';

class Cart extends Database {
    public function addToCart($userId, $gameId) {
        try {
            $userId = $this->escape($userId);
            $gameId = $this->escape($gameId);
            
            // Проверяем существование игры
            $checkGame = $this->query("SELECT id FROM Bord_Games WHERE id = '$gameId'");
            if ($checkGame->num_rows === 0) {
                throw new Exception("Игра не найдена");
            }
            
            // Проверяем, есть ли уже в корзине
            $check = $this->query("SELECT * FROM Shopping_Cart WHERE user_id = '$userId' AND game_id = '$gameId'");
            if ($check->num_rows > 0) {
                return false; // Товар уже в корзине
            }
            
            // Добавляем в корзину
            $stmt = $this->prepare("INSERT INTO Shopping_Cart (user_id, game_id) VALUES (?, ?)");
            if (!$stmt) {
                throw new Exception("Ошибка подготовки запроса: " . $this->conn->error);
            }
            
            $stmt->bind_param("ii", $userId, $gameId);
            $result = $stmt->execute();
            
            if (!$result) {
                throw new Exception("Ошибка при добавлении в корзину: " . $stmt->error);
            }
            
            return true;
        } catch (Exception $e) {
            error_log("Add to cart error: " . $e->getMessage());
            throw $e;
        }
    }
    
    public function removeFromCart($userId, $gameId) {
        $userId = $this->escape($userId);
        $gameId = $this->escape($gameId);
        
        // Проверяем существование записи
        $check = $this->query("SELECT * FROM Shopping_Cart WHERE user_id = '$userId' AND game_id = '$gameId'");
        if ($check->num_rows === 0) {
            throw new Exception("Товар не найден в корзине");
        }
        
        // Удаляем из корзины
        $sql = "DELETE FROM Shopping_Cart WHERE user_id = '$userId' AND game_id = '$gameId'";
        $result = $this->query($sql);
        
        if (!$result) {
            throw new Exception("Ошибка при удалении из корзины: " . $this->conn->error);
        }
        
        return $result;
    }
    
    public function getCartItems($userId) {
        $userId = $this->escape($userId);
        $sql = "SELECT g.*, c.name_company 
                FROM Shopping_Cart sc 
                JOIN Bord_Games g ON sc.game_id = g.id 
                JOIN Company_Manufacturer c ON g.company_id = c.id 
                WHERE sc.user_id = '$userId'";
        return $this->query($sql);
    }
    
    public function clearCart($userId) {
        $userId = $this->escape($userId);
        return $this->query("DELETE FROM Shopping_Cart WHERE user_id = '$userId'");
    }
    
    public function getCartTotal($userId) {
        $userId = $this->escape($userId);
        $sql = "SELECT SUM(g.price) as total 
                FROM Shopping_Cart sc 
                JOIN Bord_Games g ON sc.game_id = g.id 
                WHERE sc.user_id = '$userId'";
        $result = $this->query($sql);
        return $result->fetch_assoc()['total'] ?? 0;
    }
    
    public function getCartStats($userId) {
        $userId = $this->escape($userId);
        $sql = "SELECT 
                COUNT(*) as total_items,
                COALESCE(SUM(g.price), 0) as total_sum
                FROM Shopping_Cart sc 
                LEFT JOIN Bord_Games g ON sc.game_id = g.id 
                WHERE sc.user_id = '$userId'";
        $result = $this->query($sql);
        if (!$result) {
            throw new Exception("Ошибка при получении статистики корзины: " . $this->conn->error);
        }
        return $result->fetch_assoc();
    }
    
    // Добавим метод для получения последней ошибки
    public function getLastError() {
        return $this->conn->error;
    }
}
?> 