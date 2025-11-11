<?php
// Database configuration
$host = 'localhost';
$username = 'root'; // Replace with your database username
$password = ''; // Replace with your database password
$dbname = 'shop_db';

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create 'orders_detail' table if it doesn't exist
$tableQuery = "CREATE TABLE IF NOT EXISTS orders_detail (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    order_details TEXT NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (!$conn->query($tableQuery)) {
    die("Error creating table: " . $conn->error);
}

// Function to fetch orders
function fetchOrders($conn) {
    $result = $conn->query("SELECT * FROM orders_detail ORDER BY id ASC");
    return $result->fetch_all(MYSQLI_ASSOC);
}

$orders = fetchOrders($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            height: 100vh;
        }

        .sidebar {
            width: 220px;
            background-color: #333;
            position: fixed;
            color: white;
            padding: 20px;
            height: 100%; /* Make sidebar full height */
        }

        .sidebar h1 {
            font-size: 24px;
            text-align: center;
        }

        .sidebar ul {
            list-style-type: none;
            padding: 0;
        }

        .sidebar ul li {
            margin: 15px 0;
        }

        .sidebar ul li a {
            color: white;
            text-decoration: none;
            padding: 10px;
            display: flex;
            align-items: center;
            transition: background-color 0.3s;
        }

        .sidebar ul li a:hover {
            background-color: #575757;
        }

        .sidebar ul li a i {
            margin-right: 10px;
        }

        .content {
            margin-left: 260px;
            padding: 20px;
            flex-grow: 1;
            background-color: #f4f4f4;
            overflow-y: auto;
        }

        .content h2 {
            margin-top: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #ddd;
        }

        @media (max-width: 800px) {
            body {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                text-align: center;
            }

            .sidebar ul {
                display: flex;
                justify-content: space-around;
            }

            .sidebar ul li {
                margin: 0;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h1>Admin Dashboard</h1>
        <ul>
            <li><a href="../index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="./addgategory.php"><i class="fas fa-th-list"></i> Categories</a></li>
            <li><a href="./addproducts.php"><i class="fas fa-box"></i> Products</a></li>
            <li><a href="./orders_detail.php"><i class="fas fa-shopping-cart"></i> Orders Details</a></li>
            <li><a href="./adduser.php"><i class="fas fa-users"></i> Users Managements</a></li>
        </ul>
    </div>

    <div class="content">
        <h1>Users Orders Details</h1>
        <table>
            <tr>
                <th>Order ID</th>
                <th>Username</th>
                <th>Order Details</th>
                <th>Total Price</th>
                <th>Order Date</th>
            </tr>
            <?php if (count($orders) > 0): ?>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?php echo $order['id']; ?></td>
                        <td><?php echo htmlspecialchars($order['username']); ?></td>
                        <td><?php echo htmlspecialchars($order['order_details']); ?></td>
                        <td>$<?php echo number_format($order['total_price'], 2); ?></td>
                        <td><?php echo $order['created_at']; ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">No orders found.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>