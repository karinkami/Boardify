<?php
require_once 'Database.php';

class Rating extends Database {
    public function addRating($userId, $gameId, $rating) {
        $userId = $this->escape($userId);
        $gameId = $this->escape($gameId);
        $rating = $this->escape($rating);
        
        // Check if user already rated this game
        $check = $this->query("SELECT * FROM Ratings WHERE user_id = '$userId' AND game_id = '$gameId'");
        if ($check->num_rows > 0) {
            return $this->updateRating($userId, $gameId, $rating);
        }
        
        $stmt = $this->prepare("INSERT INTO Ratings (user_id, game_id, rating) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $userId, $gameId, $rating);
        $result = $stmt->execute();
        
        if ($result) {
            $this->updateGameAverageRating($gameId);
        }
        
        return $result;
    }
    
    public function updateRating($userId, $gameId, $rating) {
        $userId = $this->escape($userId);
        $gameId = $this->escape($gameId);
        $rating = $this->escape($rating);
        
        $stmt = $this->prepare("UPDATE Ratings SET rating = ? WHERE user_id = ? AND game_id = ?");
        $stmt->bind_param("iii", $rating, $userId, $gameId);
        $result = $stmt->execute();
        
        if ($result) {
            $this->updateGameAverageRating($gameId);
        }
        
        return $result;
    }
    
    public function deleteRating($userId, $gameId) {
        $userId = $this->escape($userId);
        $gameId = $this->escape($gameId);
        
        $result = $this->query("DELETE FROM Ratings WHERE user_id = '$userId' AND game_id = '$gameId'");
        
        if ($result) {
            $this->updateGameAverageRating($gameId);
        }
        
        return $result;
    }
    
    public function getGameRatings($gameId) {
        $gameId = $this->escape($gameId);
        $sql = "SELECT r.*, u.user_name 
                FROM Ratings r 
                JOIN Users u ON r.user_id = u.id 
                WHERE r.game_id = '$gameId'";
        return $this->query($sql);
    }
    
    public function getUserRating($userId, $gameId) {
        $userId = $this->escape($userId);
        $gameId = $this->escape($gameId);
        $sql = "SELECT * FROM Ratings WHERE user_id = '$userId' AND game_id = '$gameId'";
        $result = $this->query($sql);
        return $result->fetch_assoc();
    }
    
    private function updateGameAverageRating($gameId) {
        $gameId = $this->escape($gameId);
        $sql = "UPDATE Bord_Games 
                SET average_rating = (
                    SELECT AVG(rating) 
                    FROM Ratings 
                    WHERE game_id = '$gameId'
                ) 
                WHERE id = '$gameId'";
        return $this->query($sql);
    }
}
?> 