<?php
require_once 'config.php';

// Check Orders table
$sql = "SELECT * FROM Orders";
$result = $conn->query($sql);

echo "Orders table contents:\n";
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "Order ID: " . $row['id'] . "\n";
        echo "User ID: " . $row['user_id'] . "\n";
        echo "Name: " . $row['name'] . "\n";
        echo "Email: " . $row['email'] . "\n";
        echo "Address: " . $row['address'] . "\n";
        echo "Phone: " . $row['phone'] . "\n";
        echo "Total Amount: $" . $row['total_amount'] . "\n";
        echo "Status: " . $row['status'] . "\n";
        echo "Created at: " . $row['created_at'] . "\n";
        echo "------------------------\n";
    }
} else {
    echo "No orders found\n";
}

// Check Order_Items table
$sql = "SELECT oi.*, g.title 
        FROM Order_Items oi 
        JOIN Bord_Games g ON oi.game_id = g.id";
$result = $conn->query($sql);

echo "\nOrder Items table contents:\n";
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "Order ID: " . $row['order_id'] . "\n";
        echo "Game: " . $row['title'] . "\n";
        echo "Price: $" . $row['price'] . "\n";
        echo "------------------------\n";
    }
} else {
    echo "No order items found\n";
}
?> 