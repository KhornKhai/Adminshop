<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

// Database connection
$conn = new mysqli("localhost", "root", "", "shop_db");

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Connection failed: " . $conn->connect_error]));
}

$data = json_decode(file_get_contents("php://input"));

if (isset($data->id) && isset($data->username) && isset($data->email) && isset($data->type)) {
    $id = $conn->real_escape_string($data->id);
    $username = $conn->real_escape_string($data->username);
    $email = $conn->real_escape_string($data->email);
    $userType = $conn->real_escape_string($data->type);

    // Prepare the base SQL update statement
    $sql = "UPDATE users SET username='$username', email='$email', type='$userType' WHERE id='$id'";
    
    // If password is provided, include it in the update without hashing
    if (isset($data->password) && !empty($data->password)) {
        $password = $conn->real_escape_string($data->password); // Store password as plain text
        $sql = "UPDATE users SET username='$username', email='$email', password='$password', type='$userType' WHERE id='$id'";
    }

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["status" => "success", "message" => "User updated successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error updating record: " . $conn->error]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid input"]);
}

$conn->close();
?>