<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "motor";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to sanitize input data
function sanitizeData($data) {
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars($data));
}

// Check if instructor ID is set
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Fetch instructor details
    $sql = "SELECT * FROM admin WHERE admin_id='$id'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $name = $row['name'];
        $email = $row['username'];
        // You can fetch more details if needed
    } else {
        echo "Instructor not found.";
        exit();
    }
} else {
    echo "Instructor ID not provided.";
    exit();
}

// Update instructor details
if(isset($_POST['update_instructor'])) {
    $name = sanitizeData($_POST['name']);
    $email = sanitizeData($_POST['email']);
    // You can sanitize and fetch more details if needed
  
    $sql = "UPDATE admin SET name='$name', username='$email' WHERE admin_id='$id'";

    if ($conn->query($sql) === TRUE) {
        echo "<div class='success-message'>Instructor updated successfully.</div>";
    } else {
        echo "<div class='error-message'>Error updating instructor: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Instructor</title>
    <style>
        /* CSS styles for table border */
        .container {
            border: 1px solid #ccc;
            padding: 20px;
            border-radius: 5px;
            width: 300px; /* Adjust the width as needed */
            margin: auto; /* Center the container */
        }

        label {
            display: block;
            margin-bottom: 10px;
        }

        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            box-sizing: border-box;
        }

        button {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Instructor</h2>
        <form method="post" action="">
            <label>Name:</label>
            <input type="text" name="name" value="<?php echo $name; ?>" required><br>
            <label>Email:</label>
            <input type="email" name="email" value="<?php echo $email; ?>" required><br>
            <!-- You can add more fields here for additional details if needed -->
            <button type="submit" name="update_instructor">Update Instructor</button>
        </form>
    </div>
</body>
</html>
