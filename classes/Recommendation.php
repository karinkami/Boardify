<?php
require_once 'Database.php';

class Recommendation extends Database {
    public function getRecommendations($genre, $age, $complexity) {
        $genre = $this->escape($genre);
        $age = $this->escape($age);
        $complexity = $this->escape($complexity);
        
        // Сначала получим ID жанра и сложности
        $genreSql = "SELECT id FROM Genres WHERE name_genres = '$genre'";
        $complexitySql = "SELECT id FROM Complexity WHERE name_complexity = '$complexity'";
        
        $genreResult = $this->query($genreSql);
        $complexityResult = $this->query($complexitySql);
        
        if (!$genreResult || !$complexityResult) {
            return [];
        }
        
        $genreRow = $genreResult->fetch_assoc();
        $complexityRow = $complexityResult->fetch_assoc();
        
        if (!$genreRow || !$complexityRow) {
            return [];
        }
        
        $genreId = $genreRow['id'];
        $complexityId = $complexityRow['id'];
        
        // Добавляем отладочную информацию
        error_log("Genre ID: $genreId, Complexity ID: $complexityId, Age: $age");
        
        $sql = "SELECT g.*, c.name_company, gn.name_genres, cp.name_complexity,
                (SELECT AVG(rating) FROM Ratings WHERE game_id = g.id) as rating
                FROM Bord_Games g 
                JOIN Company_Manufacturer c ON g.company_id = c.id 
                JOIN Genres gn ON g.genre_id = gn.id 
                JOIN Complexity cp ON g.complexity_id = cp.id 
                WHERE g.genre_id = '$genreId' 
                AND g.age <= '$age' 
                AND g.complexity_id = '$complexityId'
                ORDER BY rating DESC 
                LIMIT 6";
                
        // Добавляем отладочную информацию
        error_log("SQL Query: $sql");
        
        $result = $this->query($sql);
        
        if (!$result) {
            error_log("SQL Error: " . $this->error);
            return [];
        }
        
        $recommendations = [];
        
        while ($game = $result->fetch_assoc()) {
            $recommendations[] = [
                'id' => $game['id'],
                'title' => $game['title'],
                'description' => $game['description'],
                'image' => 'source/img/gameImg/' . strtolower(str_replace(' ', '_', $game['title'])) . '.webp',
                'rating' => $game['rating'] ?? 0
            ];
        }
        
        return $recommendations;
    }
    
    public function createRequest($userId, $genre, $age, $complexity) {
        $userId = $this->escape($userId);
        $genre = $this->escape($genre);
        $age = $this->escape($age);
        $complexity = $this->escape($complexity);
        
        $stmt = $this->prepare("INSERT INTO Recomendation_Requests (user_id, genre, age, complexity) 
                               VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiis", $userId, $genre, $age, $complexity);
        return $stmt->execute();
    }
    
    public function getRequestRecommendations($requestId) {
        $requestId = $this->escape($requestId);
        $sql = "SELECT g.*, c.name_company, gn.name_genres, cp.name_complexity 
                FROM Recommendations r 
                JOIN Bord_Games g ON r.game_id = g.id 
                JOIN Company_Manufacturer c ON g.company_id = c.id 
                JOIN Genres gn ON g.genre_id = gn.id 
                JOIN Complexity cp ON g.complexity_id = cp.id 
                WHERE r.request_id = '$requestId'";
        return $this->query($sql);
    }
    
    public function generateRecommendations($requestId) {
        $requestId = $this->escape($requestId);
        
        // Get request details
        $sql = "SELECT * FROM Recomendation_Requests WHERE id = '$requestId'";
        $request = $this->query($sql)->fetch_assoc();
        
        if (!$request) {
            return false;
        }
        
        // Find matching games
        $sql = "SELECT g.*, c.name_company, gn.name_genres, cp.name_complexity 
                FROM Bord_Games g 
                JOIN Company_Manufacturer c ON g.company_id = c.id 
                JOIN Genres gn ON g.genre_id = gn.id 
                JOIN Complexity cp ON g.complexity_id = cp.id 
                WHERE g.genre_id = '{$request['genre']}' 
                AND g.age <= '{$request['age']}' 
                AND g.complexity_id = '{$request['complexity']}'
                ORDER BY g.average_rating DESC 
                LIMIT 5";
                
        $games = $this->query($sql);
        
        // Add recommendations
        while ($game = $games->fetch_assoc()) {
            $stmt = $this->prepare("INSERT INTO Recommendations (request_id, game_id) VALUES (?, ?)");
            $stmt->bind_param("ii", $requestId, $game['id']);
            $stmt->execute();
        }
        
        return true;
    }
    
    public function getUserRecommendations($userId) {
        $userId = $this->escape($userId);
        $sql = "SELECT r.*, g.title, g.description, g.average_rating 
                FROM Recomendation_Requests rr 
                JOIN Recommendations r ON rr.id = r.request_id 
                JOIN Bord_Games g ON r.game_id = g.id 
                WHERE rr.user_id = '$userId' 
                ORDER BY rr.id DESC";
        return $this->query($sql);
    }
}
?> 