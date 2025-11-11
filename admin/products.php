<?php
header('Content-Type: application/json');

// Database configuration
$host = 'localhost';
$username = 'root'; // Replace with your database username
$password = ''; // Replace with your database password
$dbname = 'shop_db';

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

// Query to select products
$sql = "SELECT id, pro_name, pro_price, pro_img FROM products"; // Use `id` instead of `gate_id`
$result = $conn->query($sql);

// Check for query errors
if (!$result) {
    die(json_encode(["error" => "Query failed: " . $conn->error]));
}

// Initialize an array to hold product data
$products = [];

// Check if any products were returned
if ($result->num_rows > 0) {
    // Fetch each product
    while ($row = $result->fetch_assoc()) {
        $products[] = [
            "id" => $row['id'], // Use `id` instead of `gate_id`
            "pro_name" => $row['pro_name'], // Get product name from the database
            "pro_price" => $row['pro_price'], // Get product price from the database
            "pro_img" => $row['pro_img'] // Get image filename from the database
        ];
    }
} else {
    // No products found
    echo json_encode(["data" => []]);
    exit;
}

// Close the database connection
$conn->close();

// Return data as JSON
echo json_encode(["data" => $products]);
?>