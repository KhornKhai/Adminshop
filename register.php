<?php
header("Content-Type: application/json");
$host = "localhost"; 
$db_user = "root";  
$db_pass = "";      
$db_name = "shop_db"; 

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die(json_encode(["error" => true, "message" => "Database connection failed: " . $conn->connect_error]));
}

$response = [];

// Get the raw JSON input
$data = json_decode(file_get_contents("php://input"));

if (!$data) {
    echo json_encode(["error" => true, "message" => "Invalid JSON input"]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $data->username ?? '';
    $email = $data->email ?? '';
    $password = $data->password ?? ''; // ⚠️ Storing raw password (NOT RECOMMENDED)
    $user_type = $data->type ?? 'User';  

    if (empty($username) || empty($email) || empty($password)) {
        echo json_encode(["error" => true, "message" => "All fields are required."]);
        exit;
    }

    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
    $stmt->bind_param("ss", $email, $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo json_encode(["error" => true, "message" => "Username or Email already exists."]);
        exit;
    }
    $stmt->close();

    // Insert raw password (⚠️ Security risk)
    $stmt = $conn->prepare("INSERT INTO users (username, email, password, type) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $email, $password, $user_type);

    if ($stmt->execute()) {
        echo json_encode(["error" => false, "message" => "User registered successfully."]);
    } else {
        echo json_encode(["error" => true, "message" => "Database error. Try again."]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(["error" => true, "message" => "Invalid request method."]);
}
?>
