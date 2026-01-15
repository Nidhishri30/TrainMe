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

// Add class time
if(isset($_POST['add_class'])) {
    $from_time = sanitizeData($_POST['from_time']);
    $to_time = sanitizeData($_POST['to_time']);
    $instructor = sanitizeData($_POST['instructor']);
  
    $sql = "INSERT INTO course_time (from_time, to_time, instructor_id) VALUES ('$from_time','$to_time', '$instructor')";

    if ($conn->query($sql) === TRUE) {
        echo "<div class='success-message'>Class time added successfully.</div>";
    } else {
        echo "<div class='error-message'>Error adding class time: " . $conn->error . "</div>";
    }
}

// Delete class time
if(isset($_GET['delete_course_time'])) {
    $id = $_GET['delete_course_time'];

    $sql = "DELETE FROM course_time WHERE id='$id'";

    if ($conn->query($sql) === TRUE) {
        echo "<div class='success-message'>Class time deleted successfully.</div>";
    } else {
        echo "<div class='error-message'>Error deleting class time: " . $conn->error . "</div>";
    }
}

// Fetch instructors
$sql = "SELECT * FROM admin WHERE role = 2";
$instructor_result = $conn->query($sql);

// Fetch class times
$sql = "SELECT course_time.id, course_time.from_time, course_time.to_time, admin.name 
        FROM course_time 
        INNER JOIN admin ON course_time.instructor_id = admin.admin_id";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Class Time</title>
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
        input[type="time"],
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
    <div class="container">
        <h2>Add Course Time</h2>
        <form method="post" action="">
            <label>From Time:</label>
            <input type="time" name="from_time" required><br>   
            <label>To Time:</label>
            <input type="time" name="to_time" required><br>           
            <label>Instructor:</label>
            <select name="instructor">
                <?php
                if ($instructor_result->num_rows > 0) {
                    while($row = $instructor_result->fetch_assoc()) {
                        echo "<option value='" . $row['admin_id'] . "'>" . $row['name'] . "</option>";
                    }
                }
                ?>
            </select>
            <button type="submit" name="add_class">Save</button>
        </form>

        <h2>Manage Course Time</h2>
        <table border="1">
            <tr>
                <th>From Time</th>
                <th>To Time</th>
                <th>Instructor</th>
                <th>Action</th>
            </tr>
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['from_time'] . "</td>";
                    echo "<td>" . $row['to_time'] . "</td>";
                    echo "<td>" . $row['name'] . "</td>";
                    echo "<td><a href='edit_course_time.php?id=" . $row['id'] . "'>Edit</a> | <a href='?delete_course_time=" . $row['id'] . "'>Delete</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No Class Times found</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>

<?php
$conn->close();
?>


