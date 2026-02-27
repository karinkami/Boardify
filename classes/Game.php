<?php
require_once 'Database.php';

class Game extends Database {
    public function getAllGames($sort = 'title', $order = 'asc') {
        $sort = $this->escape($sort);
        $order = $this->escape($order);
        
        $sql = "SELECT g.*, c.name_company, gn.name_genres, cp.name_complexity, 
                COALESCE(AVG(r.rating), 0) as average_rating
                FROM Bord_Games g 
                LEFT JOIN Company_Manufacturer c ON g.company_id = c.id 
                LEFT JOIN Genres gn ON g.genre_id = gn.id 
                LEFT JOIN Complexity cp ON g.complexity_id = cp.id
                LEFT JOIN Ratings r ON g.id = r.game_id
                GROUP BY g.id, g.title, g.genre_id, g.company_id, g.complexity_id, 
                         g.min_players, g.max_players, g.age, g.price, g.description, 
                         g.average_rating, g.image, c.name_company, gn.name_genres, cp.name_complexity
                ORDER BY g.$sort $order";
        return $this->query($sql);
    }
    
    public function getGameById($id) {
        $id = $this->escape($id);
        $sql = "SELECT g.*, c.name_company, gn.name_genres, cp.name_complexity,
                (SELECT COALESCE(AVG(rating), 0) FROM Ratings WHERE game_id = g.id) as average_rating
                FROM Bord_Games g 
                JOIN Company_Manufacturer c ON g.company_id = c.id 
                JOIN Genres gn ON g.genre_id = gn.id 
                JOIN Complexity cp ON g.complexity_id = cp.id 
                WHERE g.id = '$id'";
        return $this->query($sql)->fetch_assoc();
    }
    
    public function addGame($data) {
        $stmt = $this->prepare("INSERT INTO Bord_Games (title, genre_id, company_id, complexity_id, 
            min_players, max_players, age, price, description, average_rating) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
        $stmt->bind_param("siiiiiiids", 
            $data['title'],
            $data['genre_id'],
            $data['company_id'],
            $data['complexity_id'],
            $data['min_players'],
            $data['max_players'],
            $data['age'],
            $data['price'],
            $data['description'],
            $data['average_rating']
        );
        
        return $stmt->execute();
    }
    
    public function updateGame($id, $data) {
        $stmt = $this->prepare("UPDATE Bord_Games SET 
            title = ?, 
            genre_id = ?, 
            company_id = ?, 
            complexity_id = ?, 
            min_players = ?, 
            max_players = ?, 
            age = ?, 
            price = ?, 
            description = ?, 
            average_rating = ? 
            WHERE id = ?");
            
        $stmt->bind_param("siiiiiiidsi", 
            $data['title'],
            $data['genre_id'],
            $data['company_id'],
            $data['complexity_id'],
            $data['min_players'],
            $data['max_players'],
            $data['age'],
            $data['price'],
            $data['description'],
            $data['average_rating'],
            $id
        );
        
        return $stmt->execute();
    }
    
    public function deleteGame($id) {
        $id = $this->escape($id);
        return $this->query("DELETE FROM Bord_Games WHERE id = '$id'");
    }
    
    public function searchGames($query) {
        $query = $this->escape($query);
        $sql = "SELECT g.*, c.name_company, gn.name_genres, cp.name_complexity 
                FROM Bord_Games g 
                JOIN Company_Manufacturer c ON g.company_id = c.id 
                JOIN Genres gn ON g.genre_id = gn.id 
                JOIN Complexity cp ON g.complexity_id = cp.id 
                WHERE g.title LIKE '%$query%' 
                OR g.description LIKE '%$query%'";
        return $this->query($sql);
    }

    public function rateGame($gameId, $userId, $rating) {
        $sql = "INSERT INTO Ratings (game_id, user_id, rating) 
                VALUES (?, ?, ?) 
                ON DUPLICATE KEY UPDATE rating = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iiii", $gameId, $userId, $rating, $rating);
        return $stmt->execute();
    }

    public function getAverageRating($gameId) {
        $sql = "SELECT COALESCE(AVG(rating), 0) as average_rating 
                FROM Ratings 
                WHERE game_id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $gameId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        return round($row['average_rating'], 1);
    }

    public function getUserRating($gameId, $userId) {
        $sql = "SELECT rating 
                FROM Ratings 
                WHERE game_id = ? AND user_id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $gameId, $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        return $row ? $row['rating'] : 0;
    }

    public function getRandomGame() {
        $sql = "SELECT g.*, 
                COALESCE(AVG(r.rating), 0) as avg_rating,
                c.name_complexity,
                cm.name_company,
                gn.name_genres
                FROM Bord_Games g
                LEFT JOIN Ratings r ON g.id = r.game_id
                LEFT JOIN Complexity c ON g.complexity_id = c.id
                LEFT JOIN Company_Manufacturer cm ON g.company_id = cm.id
                LEFT JOIN Genres gn ON g.genre_id = gn.id
                GROUP BY g.id
                ORDER BY RAND()
                LIMIT 1";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    protected function escape($value) {
        return $this->conn->real_escape_string($value);
    }
}
?> 