<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Payment Status and Amount</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
        }
        .container {
            max-width: 400px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        form {
            margin-top: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        select, input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }
        .btn {
            width: 100%;
            background-color: #007bff;
            color: #fff;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .btn:hover {
            background-color: #0056b3;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            margin-top: 20px;
            border-radius: 5px;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            margin-top: 20px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Payment Status and Amount</h2>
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

                // Check if form is submitted and payment_status and amount are set
                if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['payment_status']) && isset($_POST['amount'])) {
                    // Retrieve student_id from URL parameter
                    $student_id = $_GET['student_id'];

                    // Retrieve payment_status and amount from the form
                    $payment_status = $_POST['payment_status'];
                    $amount = $_POST['amount'];

                    // Update payment_status and amount in the database
                    $sql = "UPDATE payments SET payment_status='$payment_status', amount=$amount WHERE student_id=$student_id";

                    if ($conn->query($sql) === TRUE) {
                        echo '<div class="success">Payment status and amount updated successfully.</div>';
                    } else {
                        echo '<div class="error">Error updating payment status and amount: ' . $conn->error . '</div>';
                    }
                }

                // Retrieve student details from the database based on student_id
                $student_id = $_GET['student_id'];
                $sql = "SELECT * FROM student WHERE student_id=$student_id";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    $row = $result->fetch_assoc();
        ?>
        <form method="post" action="">
            <label for="payment_status">Payment Status:</label>
            <select id="payment_status" name="payment_status" required>
                <option value="pending" <?php if (isset($row['payment_status']) && $row['payment_status'] == 'pending') echo 'selected'; ?>>Pending</option>
                <option value="completed" <?php if (isset($row['payment_status']) && $row['payment_status'] == 'completed') echo 'selected'; ?>>Completed</option>
            </select>

            <label for="amount">Amount:</label>
            <input type="number" id="amount" name="amount" value="<?php echo isset($row['amount']) ? $row['amount'] : ''; ?>" required>

            <button type="submit" class="btn">Save</button>
        </form>
        <?php
                } else {
                    echo '<div class="error">Student not found.</div>';
                }

                // Close connection
                $conn->close();
            } else {
                echo '<div class="error">Student ID not provided.</div>';
            }
        ?>
    </div>
</body>
</html>

