<?php
require_once 'config.php';

try {
    // Create database
    $sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
    if (!$conn->query($sql)) {
        throw new Exception("Error creating database: " . $conn->error);
    }
    
    $conn->select_db(DB_NAME);
    
    // Read and execute SQL file
    $sql = file_get_contents('my_project-1745556693.sql');
    if ($conn->multi_query($sql)) {
        do {
            // Store first result set
            if ($result = $conn->store_result()) {
                $result->free();
            }
        } while ($conn->more_results() && $conn->next_result());
    }
    
    if ($conn->error) {
        throw new Exception("Error executing SQL: " . $conn->error);
    }
    
    echo "Database setup completed successfully!";
    
} catch (Exception $e) {
    die("Setup error: " . $e->getMessage());
}
?> 