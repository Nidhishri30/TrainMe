<?php
// Check if student_id is provided in the URL
if (isset($_GET['student_id'])) {
    // Establish connection to MySQL database
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "motor";

    $conn = new mysqli($servername, $username, $password, $database);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Check if form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Retrieve student_id from URL parameter
        $student_id = $_GET['student_id'];

        // Retrieve payment_status from the form
        $payment_status = $_POST['payment_status'];

        // Update payment_status in the database
        $sql = "UPDATE payments SET payment_status='$payment_status' WHERE student_id=$student_id";

        if ($conn->query($sql) === TRUE) {
            echo "Payment status updated successfully.";
        } else {
            echo "Error updating payment status: " . $conn->error;
        }

        // Close connection
        $conn->close();
    }

    // Retrieve student details from the database based on student_id
    $student_id = $_GET['student_id'];
    $sql = "SELECT * FROM student WHERE student_id=$student_id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Payment Status</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 400px;
            margin: 20px auto;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        label {
            display: block;
            margin-bottom: 10px;
        }
        select {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            box-sizing: border-box;
        }
        .btn {
            background-color: #007bff;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Payment Status</h2>
        <form method="post" action="">
            <label for="payment_status">Payment Status:</label>
            <select id="payment_status" name="payment_status" required>
                <option value="pending" <?php if ($row['payment_status'] == 'pending') echo 'selected'; ?>>Pending</option>
                <option value="completed" <?php if ($row['payment_status'] == 'completed') echo 'selected'; ?>>Completed</option>
            </select>
            <button type="submit" class="btn">Save</button>
        </form>
    </div>
</body>
</html>
<?php
    } else {
        echo "Student not found.";
    }
} else {
    echo "Student ID not provided.";
}
?>
