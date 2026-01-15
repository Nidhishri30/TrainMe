<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Meta tags -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Title -->
    <title>Make Payment</title>
    <!-- CSS Styling -->
    <style>
        /* CSS styles for body */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        /* CSS styles for payment form */
        .payment-form {
            border: 2px solid green;
            padding: 20px;
            max-width: 400px;
            margin: 0 auto;
            text-align: center;
            font-family: "Times New Roman", Times, serif;
        }
        /* Updated CSS styles for labels */
        label {
            display: block;
            margin-bottom: 5px;
            font-size: 18px; /* Adjusting font size */
            font-weight: bold; /* Making font bold */
        }
        /* CSS styles for input fields and select */
        input[type="text"],
        input[type="date"],
        select,
        input[type="submit"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            box-sizing: border-box;
        }
        /* CSS styles for submit button */
        input[type="submit"] {
            border: 2px solid green;
            background-color: transparent;
            color: green;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: green;
            color: white;
        }
        /* CSS styles for table */
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
            border: 2px solid green;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        /* CSS styles for success message */
        .success-message {
            font-size: 18px;
            color: green;
            font-weight: bold;
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <h2 style="text-align: center;">Make Payment</h2>
    <form class="payment-form" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
        <label for="student_id">Student ID:</label><br>
        <input type="text" id="student_id" name="student_id" required><br>
        
        <label for="amount">Amount:</label><br>
        <input type="text" id="amount" name="amount" required><br>
        
        <label for="payment_date">Payment Date:</label><br>
        <input type="date" id="payment_date" name="payment_date" required><br>
        
        <label for="payment_method">Payment Method:</label><br>
        <input type="text" id="payment_method" name="payment_method" required><br>
        
        <label for="payment_status">Payment Status:</label><br>
        <select id="payment_status" name="payment_status" required>
            <option value="pending">Pending</option>
            <option value="completed">Completed</option>
        </select><br>
        
        <input type="submit" value="Submit Payment">
    </form>
    
    <?php
    // Check if the form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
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

        // Retrieve data from form
        $student_id = $_POST['student_id'];
        $amount = $_POST['amount'];
        $payment_date = $_POST['payment_date'];
        $payment_method = $_POST['payment_method'];
        $payment_status = $_POST['payment_status']; // New attribute

        // Prepare SQL query to insert payment data into database
        $sql = "INSERT INTO payments (student_id, amount, payment_date, payment_method, payment_status) 
                VALUES ('$student_id', '$amount', '$payment_date', '$payment_method', '$payment_status')";

        if ($conn->query($sql) === TRUE) {
            echo "<div class='success-message'>Payment processed successfully</div>";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }

        // Close connection
        $conn->close();
    }
    ?>
</body>
</html>
