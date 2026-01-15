<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "motor";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to sanitize input data
function sanitizeData($data) {
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars($data));
}

// Add instructor
if(isset($_POST['add_instructor'])) {
    $name = sanitizeData($_POST['name']);
    $username = sanitizeData($_POST['username']);
    $password = sanitizeData($_POST['password']); // Added instructor detail
    $password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO admin (name, username, role, password) VALUES ('$name', '$username', 2, '$password')";

    if ($conn->query($sql) === TRUE) {
        echo "<div class='success-message'>Instructor added successfully.</div>";
    } else {
        echo "<div class='error-message'>Error adding Instructor: " . $conn->error . "</div>";
    }
}

// Delete instructor
if(isset($_GET['delete_instructor'])) {
    $id = $_GET['delete_instructor'];

    $sql = "DELETE FROM admin WHERE admin_id='$id'";

    if ($conn->query($sql) === TRUE) {
        echo "<div class='success-message'>Instructor deleted successfully.</div>";
    } else {
        echo "<div class='error-message'>Error deleting instructor: " . $conn->error . "</div>";
    }
}

// Fetch instructors
$sql = "SELECT * FROM admin WHERE role=2";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Instructors</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f3f3f3;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        h2 {
            color: #333;
        }
        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        textarea,
        select {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }
        button {
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            padding: 10px 20px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #0056b3;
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
            background-color: #f2f2f2;
        }
        .success-message {
            background-color: #dff0d8;
            color: #3c763d;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #d6e9c6;
            border-radius: 5px;
        }
        .error-message {
            background-color: #f2dede;
            color: #a94442;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ebccd1;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    
   <?php require_once('sidebar.php'); ?>
    <div class="container">
        <h2>Add Instructor</h2>
        <form method="post" action="">
            <label>Name:</label>
            <input type="text" name="name" required><br>
            <label>Email Id:</label>
            <input type="email" name="username" required><br>
            <label>Password</label> <!-- Added instructor detail input -->
            <input type="password" name="password" required><br>
            <button type="submit" name="add_instructor">Save</button>
        </form>

        <h2>Manage Instructors</h2>
        <table>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['name'] . "</td>";
                    echo "<td>" . $row['username'] . "</td>";
                    echo "<td><a href='edit_instructor.php?id=" . $row['admin_id'] . "'>Edit</a> | <a href='?delete_instructor=" . $row['admin_id'] . "' onclick='return confirm(\"Are you sure you want to delete this instructor?\")'>Delete</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='3'>No Data found</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>

<?php
$conn->close();
?>
