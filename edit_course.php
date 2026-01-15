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

// Fetch course details if ID is provided
if(isset($_GET['id'])) {
    $id = sanitizeData($_GET['id']);
    
    $sql = "SELECT * FROM courses WHERE course_id='$id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $course_name = $row['course_name'];
        $amount = $row['amount'];
        $course_detail = $row['course_detail'];
    } else {
        echo "No course found with the provided ID.";
        exit();
    }
}

// Update course
if(isset($_POST['edit_course'])) {
    $course_name = sanitizeData($_POST['course_name']);
    $amount = sanitizeData($_POST['amount']);
    $course_detail = sanitizeData($_POST['course_detail']);
    $id = sanitizeData($_POST['course_id']);

    $sql = "UPDATE courses SET course_name='$course_name', amount='$amount', course_detail='$course_detail' WHERE course_id='$id'";

    if ($conn->query($sql) === TRUE) {
        // Redirect to manage_courses.php after updating
        header("Location: course.php");
        exit();
    } else {
        echo "<div class='error-message'>Error updating course: " . $conn->error . "</div>";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course</title>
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
        textarea {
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
            border: 2px solid #007bff; /* Border color set to blue */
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
        <h2>Edit Course</h2>
        <form method="post" action="">
            <input type="hidden" name="course_id" value="<?php echo $id; ?>">
            <label>Course Name:</label><br>
            <input type="text" name="course_name" value="<?php echo isset($course_name) ? htmlspecialchars($course_name) : ''; ?>" required><br>
            <label>Amount:</label><br>
            <input type="number" name="amount" value="<?php echo isset($amount) ? htmlspecialchars($amount) : ''; ?>" required><br>
            <label>Course Detail:</label><br>
            <textarea name="course_detail"><?php echo isset($course_detail) ? htmlspecialchars($course_detail) : ''; ?></textarea><br>
            <button type="submit" name="edit_course">Update Course</button>
        </form>
    </div>
</body>
</html>
