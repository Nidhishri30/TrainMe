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

    if(!$_GET['id'])
    {
        echo 'Please Login '; die;
    }

    // Retrieve student and payment details from the database
    $sql = "SELECT student.student_id, CONCAT(student.firstname, ' ', student.lastname) AS student_name, student.email, student.phone, 
    student.registration_date, 
    course_time.from_time, course_time.to_time, admin.name as instructor_name
    FROM student 
    LEFT JOIN payments ON student.student_id = payments.student_id
    INNER JOIN course_time ON student.course_time_id = course_time.id
    INNER JOIN admin ON course_time.instructor_id = admin.admin_id
    WHERE course_time.instructor_id=".$_GET['id'];

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Output table
        echo "<table>";
        echo "<tr><th colspan='10'>Student Details</th></tr>";
        echo "<tr><th>Student ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Registration Date</th><th>Time</th><th>Instructor</th></tr>";

        // Output data of each row
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["student_id"] . "</td>";
            echo "<td>" . $row["student_name"] . "</td>";
            echo "<td>" . $row["email"] . "</td>";
            echo "<td>" . $row["phone"] . "</td>";
            echo "<td>" . $row["registration_date"] . "</td>";
           
            echo "<td>" .'('.$row["from_time"].'-'.$row['to_time'].')'."</td>";
            echo "<td>" . $row["instructor_name"] . "</td>";
           
            echo "</tr>";
            
          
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
