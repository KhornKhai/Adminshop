<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

// Database credentials
$servername = "localhost";
$username = "root"; // Change to your actual database username
$password = ""; // Change to your actual database password
$dbname = "shop_db"; // Change to your actual database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Database connection failed."]));
}

// Get JSON input
$rawInput = file_get_contents("php://input");
$data = json_decode($rawInput, true);

if (!$data || !isset($data['username'])) {
    echo json_encode(["status" => "error", "message" => "Invalid input."]);
    exit();
}

$username = $conn->real_escape_string($data['username']);

// Fetch user details
$sql = "SELECT username, user_img FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    
    echo json_encode([
        "status" => "success",
        "username" => $row["username"],
        "user_img" => $row["user_img"] // Ensure this contains a valid URL or path
    ]);
} else {
    echo json_encode(["status" => "error", "message" => "User not found."]);
}

$stmt->close();
$conn->close();
?>
