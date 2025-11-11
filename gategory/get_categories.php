<?php
$host = "localhost"; // or your host
$username = "root"; // your database username
$password = ""; // your database password
$dbname = "shop_db";

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(['status' => 'error', 'message' => "Connection failed: " . $conn->connect_error]));
}

// Example query
$sql = "SELECT * FROM gategory";
$result = $conn->query($sql);

// Set header for JSON response
header('Content-Type: application/json');

if ($result->num_rows > 0) {
    $data = array();
    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode(['status' => 'success', 'data' => $data]);
} else {
    echo json_encode(['status' => 'success', 'data' => []]);
}

$conn->close();
?>