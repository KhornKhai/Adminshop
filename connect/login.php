<?php
header('Content-Type: application/json');

// Database credentials
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "shop_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Connection failed: " . $conn->connect_error]));
}

// Get the raw input
$rawInput = file_get_contents("php://input");
if (empty($rawInput)) {
    echo json_encode(["status" => "error", "message" => "No input received."]);
    exit();
}

// Decode JSON input as an object
$data = json_decode($rawInput);
if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode(["status" => "error", "message" => "Invalid JSON input."]);
    exit();
}

// Access username and password using object notation
$username = $data->username ?? null;
$password = $data->password ?? null;

if (is_null($username) || is_null($password)) {
    echo json_encode(["status" => "error", "message" => "Username or password not set."]);
    exit();
}

// Prepare and bind
$stmt = $conn->prepare("SELECT password, type FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    if ($row['password'] === $password) {
        echo json_encode(["status" => "success", "type" => $row['type']]);
    } else {
        echo json_encode(["status" => "error", "message" => "Invalid password."]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "User not found."]);
}

$stmt->close();
$conn->close();
?>
