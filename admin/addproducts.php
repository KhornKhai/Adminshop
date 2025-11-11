<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "localhost"; // Your database server
$username = "root"; // Your database username
$password = ""; // Your database password
$dbname = "shop_db"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Directory to store uploaded images
$targetDir = "";



// Fetch categories for gate_id
$categories = [];
$catSql = "SELECT id, gate_name FROM category";
$catResult = $conn->query($catSql);

if ($catResult) {
    while ($row = $catResult->fetch_assoc()) {
        $categories[] = $row; // Store category details
    }
}

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['pro_img']) && isset($_POST['pro_name']) && isset($_POST['pro_price'])) {
    if ($_FILES['pro_img']['error'] !== UPLOAD_ERR_OK) {
        echo "File upload error: " . $_FILES['pro_img']['error'];
        exit;
    }

    $imageName = basename($_FILES['pro_img']['name']);
    $targetFilePath = $targetDir . $imageName;

    if (move_uploaded_file($_FILES['pro_img']['tmp_name'], $targetFilePath)) {
        $proName = $_POST['pro_name'];
        $proPrice = $_POST['pro_price'];
        $gateId = $_POST['gate_id'];

        // Insert product
        $sql = "INSERT INTO products (gate_id, pro_name, pro_price, pro_img) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isds", $gateId, $proName, $proPrice, $targetFilePath);

        if ($stmt->execute()) {
            echo "";
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Error moving the uploaded file.";
    }
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_pro_name'])) {
    $id = $_POST['id'];
    $editProName = $_POST['edit_pro_name'];
    $editProPrice = $_POST['edit_pro_price'];
    $editGateId = $_POST['edit_gate_id'];

    if (isset($_FILES['edit_pro_img']) && $_FILES['edit_pro_img']['error'] === UPLOAD_ERR_OK) {
        $editImageName = basename($_FILES['edit_pro_img']['name']);
        $editTargetFilePath = $targetDir . $editImageName;

        if (move_uploaded_file($_FILES['edit_pro_img']['tmp_name'], $editTargetFilePath)) {
            $sql = "UPDATE products SET gate_id = ?, pro_name = ?, pro_price = ?, pro_img = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("isdsi", $editGateId, $editProName, $editProPrice, $editTargetFilePath, $id);
        }
    } else {
        $sql = "UPDATE products SET gate_id = ?, pro_name = ?, pro_price = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isdi", $editGateId, $editProName, $editProPrice, $id);
    }

    if ($stmt->execute()) {
        echo "";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}

// Handle deletion
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_id'])) {
    $deleteId = $_POST['delete_id'];

    $sql = "DELETE FROM products WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $deleteId);

    if ($stmt->execute()) {
        echo "";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}

// Fetch products
$sql = "SELECT id, gate_id, pro_name, pro_price, pro_img FROM products";
$result = $conn->query($sql);
$products = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row; // Store product details
    }
}

// Close the database connection
$conn->close();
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
            height: 100vh; /* Set body height to full viewport height */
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
            margin-left: 260px;
            padding: 20px;
            flex-grow: 1;
            background-color: #f4f4f4;
            overflow-y: auto;
        }

        .content h2 {
            margin-top: 0;
        }

        /* Modal styles */
        .modal {
            display: none; /* Hidden by default */
            position: fixed; /* Stay in place */
            z-index: 1; /* Sit on top */
            left: 0;
            top: 0;
            width: 100%; /* Full width */
            height: 100%; /* Full height */
            overflow: auto; /* Enable scroll if needed */
            background-color: rgba(0, 0, 0, 0.4); /* Black w/ opacity */
            padding-top: 60px;
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto; /* Center modal vertically and horizontally */
            padding: 20px;
            border: 1px solid #888;
            border-radius: 8px; /* Rounded corners */
            width: 300px; /* Adjust width as needed */
            text-align: center; /* Center the content */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2); /* Soft shadow */
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        label {
            display: block;
            margin-bottom: 5px; /* Space between label and input */
            font-weight: bold; /* Make labels bold */
        }

        input[type="text"], input[type="file"], input[type="number"], select {
            width: 93%; /* Full width */
            padding: 10px; /* Padding inside inputs */
            margin-bottom: 15px; /* Space below inputs */
            border: 1px solid #ccc; /* Border color */
            border-radius: 4px; /* Rounded input corners */
        }

        .image-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center; /* Center the images */
        }

        .image-container div {
            margin: 10px;
            text-align: center;
            position: relative; /* Position for the overlay */
        }

        img {
            max-width: 200px; /* Set a max width for images */
            border-radius: 4px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
        }

        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .image-container div:hover .overlay {
            opacity: 1;
        }
        button {
            margin: 5px;
            padding: 10px 15px;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-bottom: 20px; 
        }

        button:hover {
            background-color: #0056b3;
        }
        #panding{
            margin-top: -10px;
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
            <li><a href="./orders_detail.php"><i class="fas fa-shopping-cart"></i>Orders Details</a></li>
            <li><a href="./adduser.php"><i class="fas fa-users"></i> Users Managements</a></li>
        </ul>
    </div>

    <div class="content">
        <h1 id="panding">Product Management Page</h1>
        <button id="addProductBtn" class="btn btn-primary">Add Product</button>

        <!-- The Modal for Adding -->
        <div id="myModal" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <h2>Add New Product</h2>
                <form action="" method="post" enctype="multipart/form-data">
                    <label for="gate_id">Select Category:</label>
                    <select name="gate_id" id="gate_id" required>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo htmlspecialchars($category['id']); ?>">
                                <?php echo htmlspecialchars($category['gate_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <label for="pro_name">Product Name:</label>
                    <input type="text" name="pro_name" id="pro_name" required>
                    <label for="pro_price">Product Price:</label>
                    <input type="number" step="0.01" name="pro_price" id="pro_price" required>
                    <label for="pro_img">Select Image:</label>
                    <input type="file" name="pro_img" id="pro_img" required>
                    <button type="submit" class="btn btn-success">Upload</button>
                </form>
            </div>
        </div>

        <!-- The Modal for Editing -->
        <div id="editModal" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <h2>Edit Product</h2>
                <form id="editForm" action="" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id" id="edit_id">
                    <label for="edit_gate_id">Select Category:</label>
                    <select name="edit_gate_id" id="edit_gate_id" required>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo htmlspecialchars($category['id']); ?>">
                                <?php echo htmlspecialchars($category['gate_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <label for="edit_pro_name">Product Name:</label>
                    <input type="text" name="edit_pro_name" id="edit_pro_name" required>
                    <label for="edit_pro_price">Product Price:</label>
                    <input type="number" step="0.01" name="edit_pro_price" id="edit_pro_price" required>
                    <label for="edit_pro_img">Select New Image:</label>
                    <input type="file" name="edit_pro_img" id="edit_pro_img">
                    <button type="submit" class="btn btn-warning">Update</button>
                </form>
            </div>
        </div>

        <div class="image-container">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                    <div>
                        <img src="<?php echo htmlspecialchars($product['pro_img']); ?>" alt="Product Image">
                        <h3><?php echo htmlspecialchars($product['pro_name']); ?></h3>
                        <p>Price: $<?php echo htmlspecialchars($product['pro_price']); ?></p>
                        <div class="overlay" data-id="<?php echo htmlspecialchars($product['id']); ?>" data-name="<?php echo htmlspecialchars($product['pro_name']); ?>" data-price="<?php echo htmlspecialchars($product['pro_price']); ?>" data-img="<?php echo htmlspecialchars($product['pro_img']); ?>" data-gate-id="<?php echo htmlspecialchars($product['gate_id']); ?>">
                            <button class="editBtn btn btn-info">Edit</button>
                            <button class="deleteBtn btn btn-danger">Delete</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No products available yet.</p>
            <?php endif; ?>
        </div>
    </div>

    <script>
        var addModal = document.getElementById("myModal");
        var editModal = document.getElementById("editModal");
        var addBtn = document.getElementById("addProductBtn");
        var closeButtons = document.querySelectorAll(".close");

        addBtn.onclick = function() {
            addModal.style.display = "block";
        }

        closeButtons.forEach(function(span) {
            span.onclick = function() {
                addModal.style.display = "none";
                editModal.style.display = "none";
            }
        });

        window.onclick = function(event) {
            if (event.target == addModal || event.target == editModal) {
                addModal.style.display = "none";
                editModal.style.display = "none";
            }
        }

        document.querySelectorAll('.overlay').forEach(function(overlay) {
        overlay.querySelector('.editBtn').onclick = function() {
            var id = overlay.getAttribute('data-id');
            var name = overlay.getAttribute('data-name');
            var price = overlay.getAttribute('data-price');
            var gateId = overlay.getAttribute('data-gate-id');

            document.getElementById('edit_id').value = id;
            document.getElementById('edit_pro_name').value = name;
            document.getElementById('edit_pro_price').value = price;
            document.getElementById('edit_gate_id').value = gateId;

            editModal.style.display = "block";
        };

        overlay.querySelector('.deleteBtn').onclick = function() {
            if (confirm("Are you sure you want to delete this product?")) {
                var id = overlay.getAttribute('data-id');

                var form = new FormData();
                form.append('delete_id', id);

                fetch('', {
                    method: 'POST',
                    body: form,
                })
                .then(response => response.text())
                .then(() => {
                    location.reload(); // Reload the page without showing an alert
                })
                .catch(error => console.error('Error:', error));
            }
        };
    });

    document.getElementById('editForm').onsubmit = function(event) {
        event.preventDefault();

        var formData = new FormData(this);

        fetch('', {
            method: 'POST',
            body: formData,
        })
        .then(response => response.text())
        .then(() => {
            location.reload(); // Reload the page without showing an alert
        })
        .catch(error => console.error('Error:', error));
    };

    </script>
</body>
</html>