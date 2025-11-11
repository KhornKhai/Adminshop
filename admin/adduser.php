<?php
// Database configuration
$host = 'localhost';
$username = 'root'; // replace with your database username
$password = ''; // replace with your database password
$dbname = 'shop_db';

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to add a user
function addUser($conn, $username, $email, $password, $type, $userImg) {
    $stmt = $conn->prepare("INSERT INTO users (username, email, password, type, user_img) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $username, $email, $password, $type, $userImg);

    if ($stmt->execute()) {
        echo "";
    } else {
        echo "Error adding user: " . $stmt->error;
    }

    $stmt->close();
}

// Function to update a user
function updateUser($conn, $id, $username, $email, $password, $type, $userImg) {
    $stmt = $conn->prepare("UPDATE users SET username = ?, email = ?, password = ?, type = ?, user_img = ? WHERE id = ?");
    $stmt->bind_param("sssssi", $username, $email, $password, $type, $userImg, $id);

    if ($stmt->execute()) {
        echo "";
    } else {
        echo "Error updating user: " . $stmt->error;
    }

    $stmt->close();
}

// Function to delete a user
function deleteUser($conn, $id) {
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "";
    } else {
        echo "Error deleting user: " . $stmt->error;
    }

    $stmt->close();
}

// Handle form submission for adding and updating users
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'update') {
        $id = $_POST['id'];
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $type = $_POST['type'];

        // Fetch existing user image
        $userImg = '';
        $query = $conn->prepare("SELECT user_img FROM users WHERE id = ?");
        $query->bind_param("i", $id);
        $query->execute();
        $query->bind_result($existingImg);
        $query->fetch();
        $query->close();
        $userImg = $existingImg; // Keep existing image if no new one is uploaded

        if (isset($_FILES['user_img']) && $_FILES['user_img']['error'] == 0) {
            $targetDir = "uploads/"; // Define a proper directory
            $targetFile = $targetDir . basename($_FILES["user_img"]["name"]);

            if (move_uploaded_file($_FILES["user_img"]["tmp_name"], $targetFile)) {
                $userImg = $targetFile; // Update image only if a new one is uploaded
            }
        }

        updateUser($conn, $id, $username, $email, $password, $type, $userImg);
        exit; // Exit after processing the form
    } elseif (isset($_POST['action']) && $_POST['action'] === 'delete') {
        $id = $_POST['id'];
        deleteUser($conn, $id);
        exit; // Exit after processing the form
    } else {
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $type = $_POST['type'];
        $userImg = '';

        if (isset($_FILES['user_img']) && $_FILES['user_img']['error'] == 0) {
            $targetDir = "";
            $targetFile = $targetDir . basename($_FILES["user_img"]["name"]);

            if (move_uploaded_file($_FILES["user_img"]["tmp_name"], $targetFile)) {
                $userImg = $targetFile;
            }
        }

        addUser($conn, $username, $email, $password, $type, $userImg);
        exit; // Exit after processing the form
    }
}


// Fetch users from the database
function fetchUsers($conn) {
    $result = $conn->query("SELECT * FROM users");
    return $result->fetch_all(MYSQLI_ASSOC);
}

$users = fetchUsers($conn);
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

        /* Table styles */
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

        button {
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

        /* Modal styles */
        .modal {
            display: none; 
            position: fixed; 
            z-index: 1; 
            left: 0;
            top: 0;
            width: 100%; 
            height: 100%; 
            background-color: rgba(0, 0, 0, 0.4); 
            padding-top: 60px;
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto; 
            padding: 20px;
            border: 1px solid #888;
            border-radius: 8px; 
            width: 300px; 
            text-align: center; 
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2); 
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
            margin-bottom: 5px; 
            font-weight: bold; 
        }

        input[type="text"], input[type="email"], input[type="password"], select {
            width: 93%; 
            padding: 10px; 
            margin-bottom: 15px; 
            border: 1px solid #ccc; 
            border-radius: 4px; 
        }

        input[type="file"] {
            margin-top: 5px;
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
            <li><a href="./adduser.php"><i class="fas fa-users"></i> Users Management</a></li>
        </ul>
    </div>
    <div class="content">
        <h1 id="panding">User Management Page</h1>
        <button id="addUserBtn">Add User</button>

        <!-- The Modal for Adding -->
        <div id="userModal" class="modal">
            <div class="modal-content">
                <span class="close" id="closeUserModal">&times;</span>
                <h2>User</h2>
                <form id="addUserForm" enctype="multipart/form-data">
                    <input type="hidden" id="userId" name="id">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required>

                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>

                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>

                    <label for="type">User Type:</label>
                    <select id="type" name="type" required>
                        <option value="Admin">Admin</option>
                        <option value="User">User</option>
                    </select>

                    <label for="user_img">User Image:</label>
                    <input type="file" id="user_img" name="user_img">

                    <button type="submit">Submit</button>
                </form>
            </div>
        </div>

        <h2>User List</h2>
        <table>
            <tr>
                <th>User ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Type</th>
                <th>User Image</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?php echo $user['id']; ?></td>
                <td><?php echo htmlspecialchars($user['username']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td><?php echo htmlspecialchars($user['type']); ?></td>
                <td>
                    <?php if ($user['user_img']): ?>
                        <img src="<?php echo htmlspecialchars($user['user_img']); ?>" alt="User Image" style="width: 50px; height: 50px;">
                    <?php else: ?>
                        No Image
                    <?php endif; ?>
                </td>
                <td>
                    <button onclick="showEditModal(<?php echo $user['id']; ?>, '<?php echo addslashes($user['username']); ?>', '<?php echo addslashes($user['email']); ?>', '<?php echo addslashes($user['type']); ?>')">Edit</button>
                    <button onclick="showDeleteModal(<?php echo $user['id']; ?>)">Delete</button>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>

        <!-- The Modal for Deletion Confirmation -->
        <div id="deleteModal" class="modal">
            <div class="modal-content">
                <span class="close" id="closeDeleteModal">&times;</span>
                <h2>Delete User</h2>
                <p>Are you sure you want to delete this user?</p>
                <button id="confirmDeleteBtn">Yes, Delete</button>
                <button id="cancelDeleteBtn">Cancel</button>
            </div>
        </div>
    </div>

    <script>
        let currentUserId;

        document.addEventListener("DOMContentLoaded", function() {
            const modal = document.getElementById("userModal");
            const deleteModal = document.getElementById("deleteModal");
            const addUserBtn = document.getElementById("addUserBtn");
            const closeUserModal = document.getElementById("closeUserModal");
            const closeDeleteModal = document.getElementById("closeDeleteModal");

            addUserBtn.onclick = function() {
                modal.style.display = "block";
                document.getElementById("addUserForm").reset();
                document.getElementById("userId").value = ""; // Clear user ID
            }

            closeUserModal.onclick = function() {
                modal.style.display = "none";
            }

            closeDeleteModal.onclick = function() {
                deleteModal.style.display = "none";
            }

            window.onclick = function(event) {
                if (event.target == modal) {
                    modal.style.display = "none";
                }
                if (event.target == deleteModal) {
                    deleteModal.style.display = "none";
                }
            }

            document.getElementById("addUserForm").onsubmit = function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                formData.append("action", document.getElementById("userId").value ? "update" : "add");

                fetch('', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.text())
                .then(data => {
                    alert(data);
                    modal.style.display = "none";
                    document.getElementById("addUserForm").reset();
                    location.reload(); // Reload the page to show the new user
                })
                .catch(error => console.error('Error:', error));
            }

            document.querySelectorAll("button").forEach(btn => {
                if (btn.innerText === "Delete") {
                    btn.onclick = function(event) {
                        event.stopPropagation(); // Prevent the row click event
                        currentUserId = this.closest("tr").cells[0].innerText; // Get the User ID from the row
                        deleteModal.style.display = "block"; // Show delete confirmation modal
                    }
                }
            });

            document.getElementById("confirmDeleteBtn").onclick = function() {
                fetch('', {
                    method: 'POST',
                    body: new URLSearchParams({ action: 'delete', id: currentUserId })
                })
                .then(response => response.text())
                .then(data => {
                    alert(data);
                    deleteModal.style.display = "none";
                    location.reload(); // Reload the page to reflect changes
                })
                .catch(error => console.error('Error:', error));
            };
        });

        function showEditModal(id, username, email, type) {
            document.getElementById("userId").value = id;
            document.getElementById("username").value = username;
            document.getElementById("email").value = email;
            document.getElementById("type").value = type;

            document.getElementById("userModal").style.display = "block"; // Show the modal
        }

        function showDeleteModal(id) {
            currentUserId = id;
            document.getElementById("deleteModal").style.display = "block"; // Show delete confirmation modal
        }
    </script>
</body>
</html>