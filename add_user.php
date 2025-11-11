<?php
include 'connect/db.php'; // Include your database connection file

$data = json_decode(file_get_contents("php://input"));

if (isset($data->username) && isset($data->email) && isset($data->password) && isset($data->type)) {
    $username = $data->username;
    $email = $data->email;
    $password = $data->password; // Store as plain text (not secure)
    $type = $data->type;

    // Prepare the SQL statement
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password, type) VALUES (?, ?, ?, ?)");

    // Execute the statement and handle the result
    if ($stmt->execute([$username, $email, $password, $type])) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to insert user']);
    }
} else {
    echo json_encode(['status' => 'invalid input', 'message' => 'Required fields missing']);
}

// Close the database connection (optional)
$pdo = null;
?>