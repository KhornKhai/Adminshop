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


// Handle file upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['image']) && isset($_POST['gate_name'])) {
    // Check for upload errors
    if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        echo "File upload error: " . $_FILES['image']['error'];
        exit;
    }

    // Get the image file name and prepare the target file path
    $imageName = basename($_FILES['image']['name']);
    $targetFilePath = $targetDir . $imageName;

    // Move the uploaded file to the target directory
    if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFilePath)) {
        // Get gate name from the form
        $gateName = $_POST['gate_name'];

        // Check if the gate name already exists
        $checkSql = "SELECT * FROM category WHERE gate_name = ?";
        $checkStmt = $conn->prepare($checkSql);
        $checkStmt->bind_param("s", $gateName);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();

        if ($checkResult->num_rows > 0) {
            echo "The gate name '$gateName' already exists. Please use a different name.";
        } else {
            // Prepare an SQL statement to insert the image path and gate name
            $sql = "INSERT INTO category (gate_name, gate_img) VALUES (?, ?)";
            $stmt = $conn->prepare($sql);

            if (!$stmt) {
                echo "SQL prepare error: " . $conn->error;
                exit;
            }

            // Bind the gate name and image path to the statement
            $stmt->bind_param("ss", $gateName, $targetFilePath);

            // Execute the statement and check for errors
            if ($stmt->execute()) {
                echo "";
            } else {
                echo "Error: " . $stmt->error;
            }

            // Close the statement
            $stmt->close();
        }

        // Close the check statement
        $checkStmt->close();
    } else {
        echo "Error moving the uploaded file.";
    }
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_gate_name'])) {
    $id = $_POST['id'];
    $editGateName = $_POST['edit_gate_name'];

    if (isset($_FILES['edit_image']) && $_FILES['edit_image']['error'] === UPLOAD_ERR_OK) {
        $editImageName = basename($_FILES['edit_image']['name']);
        $editTargetFilePath = $targetDir . $editImageName;

        if (move_uploaded_file($_FILES['edit_image']['tmp_name'], $editTargetFilePath)) {
            $sql = "UPDATE category SET gate_name = ?, gate_img = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssi", $editGateName, $editTargetFilePath, $id);
        }
    } else {
        $sql = "UPDATE category SET gate_name = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $editGateName, $id);
    }

    if (!$stmt) {
        echo "SQL prepare error: " . $conn->error;
        exit;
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

    $sql = "DELETE FROM category WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $deleteId);

    if ($stmt->execute()) {
        echo ".";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}

// Fetch images
$sql = "SELECT id, gate_name, gate_img FROM category";
$result = $conn->query($sql);
$images = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $images[] = $row; // Store both gate name and image path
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

        input[type="text"], input[type="file"] {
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
        <h1 id="panding">Management Category Page</h1>
        <button id="addCategoryBtn">Add Category</button>

        <!-- The Modal for Adding -->
        <div id="myModal" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <h2>Add New Category</h2>
                <form action="" method="post" enctype="multipart/form-data">
                    <label for="gate_name">Gate Name:</label>
                    <input type="text" name="gate_name" id="gate_name" required>
                    <label for="image">Select Image:</label>
                    <input type="file" name="image" id="image" required>
                    <button type="submit">Upload</button>
                </form>
            </div>
        </div>

        <!-- The Modal for Editing -->
        <div id="editModal" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <h2>Edit Category</h2>
                <form id="editForm" action="" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id" id="edit_id">
                    <label for="edit_gate_name">Gate Name:</label>
                    <input type="text" name="edit_gate_name" id="edit_gate_name" required>
                    <label for="edit_image">Select New Image:</label>
                    <input type="file" name="edit_image" id="edit_image">
                    <button type="submit">Update</button>
                </form>
            </div>
        </div>

        <div class="image-container">
            <?php if (!empty($images)): ?>
                <?php foreach ($images as $image): ?>
                    <div>
                        <h3><?php echo htmlspecialchars($image['gate_name']); ?></h3>
                        <img src="<?php echo htmlspecialchars($image['gate_img']); ?>" alt="Uploaded Image">
                        <div class="overlay" data-id="<?php echo htmlspecialchars($image['id']); ?>" data-name="<?php echo htmlspecialchars($image['gate_name']); ?>" data-img="<?php echo htmlspecialchars($image['gate_img']); ?>">
                            <button class="editBtn">Edit</button>
                            <button class="deleteBtn">Delete</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No images uploaded yet.</p>
            <?php endif; ?>
        </div>
    </div>

    <script>
        var addModal = document.getElementById("myModal");
        var editModal = document.getElementById("editModal");
        var addBtn = document.getElementById("addCategoryBtn");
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
        overlay.addEventListener('mouseenter', function() {
            overlay.style.opacity = '1';
        });
        overlay.addEventListener('mouseleave', function() {
            overlay.style.opacity = '0';
        });

        overlay.querySelector('.editBtn').onclick = function() {
            var id = overlay.getAttribute('data-id');
            var name = overlay.getAttribute('data-name');

            document.getElementById('edit_id').value = id;
            document.getElementById('edit_gate_name').value = name;

            editModal.style.display = "block";
        };

        overlay.querySelector('.deleteBtn').onclick = function() {
            if (confirm("Are you sure you want to delete this image?")) {
                var id = overlay.getAttribute('data-id');

                var form = new FormData();
                form.append('delete_id', id);

                fetch('', {
                    method: 'POST',
                    body: form,
                })
                .then(response => response.text())
                .then(() => {
                    location.reload(); // Refresh the page to see changes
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
            location.reload(); // Refresh the page to see changes
        })
        .catch(error => console.error('Error:', error));
    };

    </script>
</body>
</html>