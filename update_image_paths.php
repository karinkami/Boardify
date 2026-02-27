<?php
require_once 'config.php';

try {
    $sql = file_get_contents('update_images.sql');
    if ($conn->multi_query($sql)) {
        do {
            if ($result = $conn->store_result()) {
                $result->free();
            }
        } while ($conn->more_results() && $conn->next_result());
    }
    
    if ($conn->error) {
        throw new Exception("Error executing SQL: " . $conn->error);
    }
    
    echo "Image paths updated successfully!";
    
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
?> 