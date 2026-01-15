<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Student Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
        }
        .sidebar {
            width: 250px;
            background-color: #333;
            padding-top: 20px;
        }
        .sidebar a {
            padding: 10px;
            text-decoration: none;
            color: #fff;
            display: block;
            border-bottom: 1px solid #555;
            transition: background-color 0.3s;
        }
        .sidebar a:hover {
            background-color: #555;
        }
        .content {
            flex: 1;
            padding: 20px;
        }
        /* Style for table and edit link */
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .edit-link {
            color: blue;
            text-decoration: underline;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <a href="#">Dashboard</a>
        <a href="studentdetails.php">Students</a>
        <a href="course.php">Courses</a>
        <a href="payment.php">Payments</a>
    </div>

    <!-- Content -->
    <div class="content">
        
    <?php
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

    // Retrieve student and payment details from the database
    $sql = "SELECT student.student_id, CONCAT(student.firstname, ' ', student.lastname) AS student_name, student.email, student.phone, 
    student.registration_date, payments.amount, payments.payment_date, payments.payment_method, payments.payment_status, 
    course_time.from_time, course_time.to_time 
    FROM student 
    LEFT JOIN payments ON student.student_id = payments.student_id
    INNER JOIN course_time ON student.course_time_id = course_time.id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Output table
        echo "<table>";
        echo "<tr><th colspan='10'>Student Details</th></tr>";
        echo "<tr><th>Student ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Registration Date</th><th>Amount</th><th>Payment Date</th><th>Payment Method</th><th>Payment Status</th><th>Time</th><th>Action</th></tr>";

        // Output data of each row
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["student_id"] . "</td>";
            echo "<td>" . $row["student_name"] . "</td>";
            echo "<td>" . $row["email"] . "</td>";
            echo "<td>" . $row["phone"] . "</td>";
            echo "<td>" . $row["registration_date"] . "</td>";
            echo "<td>" . $row["amount"] . "</td>";
            echo "<td>" . $row["payment_date"] . "</td>";
            echo "<td>" . $row["payment_method"] . "</td>";
            echo "<td>" . $row["payment_status"] . "</td>";
            echo "<td>" .'('.$row["from_time"].'-'.$row['to_time'].')'."</td>";
            echo "<td><a class='edit-link' href='edit_payment.php?student_id=" . $row['student_id'] . "'>Edit</a></td>";
            echo "</tr>";
            
            // Send email if payment status is pending
            if($row["payment_status"] == "pending") {
                $to = $row["email"];
                $subject = "Payment Reminder";
                $message = "Dear " . $row["student_name"] . ",\r\n\r\nYour payment is pending. Please make the payment at your earliest convenience.\r\n\r\nThank you.";
                $headers = "From: shettythanishka@gmail.com";

                // Send email
                mail($to, $subject, $message, $headers);
            }
        }
        echo "</table>";
    } else {
        echo "0 results";
    }

    // Close connection
    $conn->close();
    ?>
</body>
</html>
