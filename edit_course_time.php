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

// Check if course ID is set
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Fetch course details
    $sql = "SELECT * FROM course_time WHERE id='$id'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $from_time = $row['from_time'];
        $to_time = $row['to_time'];
        $instructor_id = $row['instructor_id'];
    } else {
        echo "Class time not found.";
        exit();
    }
} else {
    echo "Class time ID not provided.";
    exit();
}

// Update course time details
if(isset($_POST['update_class_time'])) {
    $from_time = sanitizeData($_POST['from_time']);
    $to_time = sanitizeData($_POST['to_time']);
    $instructor_id = sanitizeData($_POST['instructor']);
  
    $sql = "UPDATE course_time SET from_time='$from_time', to_time='$to_time', instructor_id='$instructor_id' WHERE id='$id'";

    if ($conn->query($sql) === TRUE) {
        echo "<div class='success-message'>Class time updated successfully.</div>";
    } else {
        echo "<div class='error-message'>Error updating class time: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Class Time</title>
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
        input[type="time"],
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
            border: 1px solid #ccc; /* Add border to table */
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
        <h2>Edit Course Time</h2>
        <form method="post" action="">
            <label>From Time:</label>
            <input type="time" name="from_time" value="<?php echo $from_time; ?>" required><br>
            <label>To Time:</label>
            <input type="time" name="to_time" value="<?php echo $to_time; ?>" required><br>
            <label>Instructor:</label>
            <select name="instructor" required>
                <?php
                $instructor_query = "SELECT * FROM admin WHERE role = 2";
                $instructor_result = $conn->query($instructor_query);
                if ($instructor_result->num_rows > 0) {
                    while ($row = $instructor_result->fetch_assoc()) {
                        $selected = ($row['admin_id'] == $instructor_id) ? "selected" : "";
                        echo "<option value='" . $row['admin_id'] . "' $selected>" . $row['name'] . "</option>";
                    }
                }
                ?>
            </select><br>
            <button type="submit" name="update_class_time">Update Course Time</button>
        </form>
    </div>
</body>
</html>

<?php
$conn->close();
?>
