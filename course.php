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

// Add course
if(isset($_POST['add_course'])) {
    $course_name = sanitizeData($_POST['course_name']);
    $amount = sanitizeData($_POST['amount']);
    $course_detail = sanitizeData($_POST['course_detail']); // Added course detail

    $sql = "INSERT INTO courses (course_name, amount, course_detail) VALUES ('$course_name', '$amount', '$course_detail')";

    if ($conn->query($sql) === TRUE) {
        echo "<div class='success-message'>Course added successfully.</div>";
    } else {
        echo "<div class='error-message'>Error adding course: " . $conn->error . "</div>";
    }
}

// Edit course
if(isset($_POST['edit_course'])) {
    $id = $_POST['course_id'];
    $course_name = sanitizeData($_POST['course_name']);
    $amount = sanitizeData($_POST['amount']);
    $course_detail = sanitizeData($_POST['course_detail']); // Added course detail

    $sql = "UPDATE courses SET course_name='$course_name', amount='$amount', course_detail='$course_detail' WHERE course_id='$id'";

    if ($conn->query($sql) === TRUE) {
        echo "<div class='success-message'>Course updated successfully.</div>";
    } else {
        echo "<div class='error-message'>Error updating course: " . $conn->error . "</div>";
    }
}

// Delete course
if(isset($_GET['delete_course'])) {
    $id = $_GET['delete_course'];

    $sql = "DELETE FROM courses WHERE course_id='$id'";

    if ($conn->query($sql) === TRUE) {
        echo "<div class='success-message'>Course deleted successfully.</div>";
    } else {
        echo "<div class='error-message'>Error deleting course: " . $conn->error . "</div>";
    }
}

// Fetch courses
$sql = "SELECT * FROM courses";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Courses</title>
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
    <div class="container">
        <h2>Add Course</h2>
        <form method="post" action="">
            <label>Course Name:</label>
            <input type="text" name="course_name" required><br>
            <label>Amount:</label>
            <input type="number" name="amount" required><br>
            <label>Course Detail:</label> <!-- Added course detail input -->
            <textarea name="course_detail"></textarea><br>
            <button type="submit" name="add_course">Add Course</button>
        </form>

        <h2>Manage Courses</h2>
        <table>
            <tr>
                <th>Course Name</th>
                <th>Amount</th>
                <th>Actions</th>
            </tr>
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['course_name'] . "</td>";
                    echo "<td>" . $row['amount'] . "</td>";
                    echo "<td><a href='edit_course.php?id=" . $row['course_id'] . "'>Edit</a> | <a href='?delete_course=" . $row['course_id'] . "'>Delete</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='3'>No courses found</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>

<?php
$conn->close();
?>


