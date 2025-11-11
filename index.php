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
            height: 100vh; /* Set body height to full viewport height */
        }

        .sidebar {
            width: 220px;
            background-color: #333;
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
            display: flex; /* Use flexbox for alignment */
            align-items: center; /* Center icons and text */
            transition: background-color 0.3s;
        }

        .sidebar ul li a:hover {
            background-color: #575757;
        }

        .sidebar ul li a i {
            margin-right: 10px; /* Space between icon and text */
        }

        .content {
            padding: 20px;
            flex-grow: 1;
            background-color: #f4f4f4;
        }

        .content h2 {
            margin-top: 0;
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
            <li><a href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="admin/addgategory.php"><i class="fas fa-th-list"></i> Categories</a></li>
            <li><a href="admin/addproducts.php"><i class="fas fa-box"></i> Products</a></li>
            <li><a href="admin/orders_detail.php"><i class="fas fa-shopping-cart"></i>Orders Details</a></li>
            <li><a href="admin/adduser.php"><i class="fas fa-users"></i> Users Managements</a></li>
        </ul>
    </div>
    <div class="content">
        <h2>Welcome to the Admin Panel</h2>
        <p>Select an option from the sidebar to get started.</p>
    </div>
</body>
</html>