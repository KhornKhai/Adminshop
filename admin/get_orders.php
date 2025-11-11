<?php
// Database configuration
$host = 'localhost';
$username = 'root'; 
$password = ''; 
$dbname = 'shop_db';

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

// Fetch orders
$query = "SELECT * FROM orders_detail ORDER BY id ASC";
$result = $conn->query($query);

$orders = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
}

// Return JSON response
header('Content-Type: application/json');
echo json_encode($orders);

$conn->close();
?>
