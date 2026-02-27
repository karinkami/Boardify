<?php
require_once 'Database.php';

class User extends Database {
    private $lastTriggerMessage = '';
    private $lastError = null;

    public function createUser($username, $password) {
        try {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (user_name, password_hash) VALUES (?, ?)";
            $stmt = $this->prepare($sql);
            if (!$stmt) {
                throw new Exception("Ошибка prepare: " . $this->conn->error);
            }
            
            $stmt->bind_param("ss", $username, $password_hash);
            if (!$stmt->execute()) {
                throw new Exception("Ошибка execute: " . $stmt->error);
            }
            
            return true;
        } catch (Exception $e) {
            $this->lastError = $e->getMessage();
            return false;
        }
    }
    
    public function getUserByLogin($username) {
        $sql = "SELECT * FROM users WHERE user_name = ?";
        $stmt = $this->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    public function getUserById($id) {
        $sql = "SELECT * FROM users WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    public function updateUser($userId, $username, $password = null) {
        if ($password) {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET user_name = ?, password_hash = ? WHERE id = ?";
            $stmt = $this->prepare($sql);
            $stmt->bind_param("ssi", $username, $password_hash, $userId);
        } else {
            $sql = "UPDATE users SET user_name = ? WHERE id = ?";
            $stmt = $this->prepare($sql);
            $stmt->bind_param("si", $username, $userId);
        }
        return $stmt->execute();
    }
    
    public function deleteUser($userId) {
        $sql = "DELETE FROM users WHERE id = ?";
        $stmt = $this->prepare($sql);
        $stmt->bind_param("i", $userId);
        return $stmt->execute();
    }
    
    public function getUserCart($userId) {
        $sql = "SELECT g.* FROM Shopping_Cart sc 
                JOIN Bord_Games g ON sc.game_id = g.id 
                WHERE sc.user_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        return $stmt->get_result();
    }
    
    public function getUserRatings($userId) {
        $sql = "SELECT r.*, g.title FROM Ratings r 
                JOIN Bord_Games g ON r.game_id = g.id 
                WHERE r.user_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function login($username, $password) {
        $user = $this->getUserByLogin($username);
        if ($user && password_verify($password, $user['password_hash'])) {
            return $user;
        }
        return false;
    }

    public function getUserStatus($userId) {
        $userId = $this->escape($userId);
        
        // Сначала проверим существование колонки
        $checkColumn = $this->query("SHOW COLUMNS FROM users LIKE 'is_admin'");
        if ($checkColumn->num_rows == 0) {
            // Колонки нет, добавляем
            $this->query("ALTER TABLE users ADD COLUMN is_admin TINYINT(1) DEFAULT 0");
        }
        
        $sql = "SELECT is_admin FROM users WHERE id = '$userId'";
        $result = $this->query($sql);
        
        if ($result === false) {
            throw new Exception("Ошибка при выполнении запроса: " . $this->conn->error);
        }
        
        $row = $result->fetch_assoc();
        if ($row === null) {
            throw new Exception("Пользователь не найден");
        }
        
        return $row;
    }

    public function makeAdmin($userId) {
        $userId = $this->escape($userId);
        
        // Проверяем существование колонки
        $checkColumn = $this->query("SHOW COLUMNS FROM users LIKE 'is_admin'");
        if ($checkColumn->num_rows == 0) {
            // Колонки нет, добавляем
            $this->query("ALTER TABLE users ADD COLUMN is_admin TINYINT(1) DEFAULT 0");
        }
        
        $sql = "UPDATE users SET is_admin = 1 WHERE id = '$userId'";
        $result = $this->query($sql);
        
        if ($result === false) {
            throw new Exception("Ошибка при обновлении: " . $this->conn->error);
        }
        
        return $result;
    }

    public function getLastError() {
        return $this->lastError ?? $this->conn->error;
    }

    public function executeQuery($sql) {
        $result = $this->query($sql);
        if ($result === false) {
            throw new Exception("Ошибка при выполнении запроса: " . $this->conn->error);
        }
        return $result;
    }

    public function getLastTriggerMessage() {
        return $this->lastTriggerMessage;
    }

    public function getAllUsers() {
        $sql = "SELECT id, user_name, is_admin FROM users";
        $result = $this->query($sql);
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        return $users;
    }
}
?> 