<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Content-Type: application/json; charset=UTF-8");

// Database connection
$host = "localhost";
$dbname = "shop_db";
$username = "root";
$password = "";

// Connect to MySQL
$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Database connection failed"]));
}

// Get JSON input
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data["username"]) || !isset($data["items"])) {
    echo json_encode(["status" => "error", "message" => "Invalid input"]);
    exit;
}

$username = $conn->real_escape_string($data["username"]);
$order_details = json_encode($data["items"]); // Store items as JSON
$total_price = 0;

// Calculate total price
foreach ($data["items"] as $item) {
    $price = floatval(str_replace("$", "", $item["price"])); // Convert "$10.99" to 10.99
    $total_price += $price * $item["quantity"];
}

// Insert order into database
$sql = "INSERT INTO orders_detail (username, order_details, total_price) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssd", $username, $order_details, $total_price);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Order placed successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to place order"]);
}

$stmt->close();
$conn->close();
?>
