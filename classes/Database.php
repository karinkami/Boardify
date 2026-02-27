<?php
class Database {
    protected $conn;
    
    public function __construct() {
        require_once __DIR__ . '/../config.php';
        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
    }
    
    protected function query($sql) {
        return $this->conn->query($sql);
    }
    
    protected function prepare($sql) {
        return $this->conn->prepare($sql);
    }
    
    protected function escape($value) {
        return $this->conn->real_escape_string($value);
    }
    
    protected function beginTransaction() {
        $this->conn->begin_transaction();
    }
    
    protected function commit() {
        $this->conn->commit();
    }
    
    protected function rollback() {
        $this->conn->rollback();
    }
    
    protected function getLastInsertId() {
        return $this->conn->insert_id;
    }
}
?> 