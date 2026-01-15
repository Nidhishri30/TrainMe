<!DOCTYPE html>
<html>
<head>
    <title>Student Enrollment and Assigned Instructors</title>
    <!-- Your CSS styles -->
</head>
<body>
    <div class="container">
        <h2>Students Enrolled and Assigned Instructors</h2>
        <table>
            <tr>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Course Time</th>
                <th>Instructor</th>
            </tr>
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

            // SQL query to fetch students and their assigned instructors
            $sql = "SELECT s.firstname, s.lastname, s.email, s.course, s.course_time, i.instructor_name 
                    FROM student s
                    LEFT JOIN instructor i ON s.course_time = i.course_time";

            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row["firstname"] . "</td>";
                    echo "<td>" . $row["lastname"] . "</td>";
                    echo "<td>" . $row["email"] . "</td>";
                    echo "<td>" . $row["course"] . "</td>";
                    echo "<td>" . $row["course_time"] . "</td>";
                    echo "<td>" . $row["instructor_name"] . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No records found</td></tr>";
            }

            $conn->close();
            ?>
        </table>
    </div>
</body>
</html>
