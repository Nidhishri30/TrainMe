<?php
// Establish database connection
$servername = "localhost"; // Your MySQL server name
$username = "root"; // Your MySQL username
$password = ""; // Your MySQL password
$database = "motor"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch students who have registered for courses with time slots between 9:00-10:00, 10:00-11:00, and 11:00-12:00
$sql = "SELECT * FROM student WHERE 
            course_time IN ('9.00-10.00', '10.00-11.00', '11.00-12.00')";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2 style='text-align: center;'>Student Details</h2>";
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<thead><tr style='background-color: #4CAF50; color: white;'>";
    echo "<th style='padding: 10px;'>First Name</th><th style='padding: 10px;'>Last Name</th><th style='padding: 10px;'>Email</th><th style='padding: 10px;'>Phone</th><th style='padding: 10px;'>Address</th><th style='padding: 10px;'>Date of Birth</th><th style='padding: 10px;'>Course</th><th style='padding: 10px;'>Course Time</th><th style='padding: 10px;'>Registration Date</th>";
    echo "</tr></thead>";
    echo "<tbody>";
    // Output data of each row
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td style='padding: 10px;'>" . $row["firstname"] . "</td>";
        echo "<td style='padding: 10px;'>" . $row["lastname"] . "</td>";
        echo "<td style='padding: 10px;'>" . $row["email"] . "</td>";
        echo "<td style='padding: 10px;'>" . $row["phone"] . "</td>";
        echo "<td style='padding: 10px;'>" . $row["address"] . "</td>";
        echo "<td style='padding: 10px;'>" . $row["dob"] . "</td>";
        echo "<td style='padding: 10px;'>" . $row["course"] . "</td>";
        echo "<td style='padding: 10px;'>" . $row["course_time"] . "</td>";
        echo "<td style='padding: 10px;'>" . $row["registration_date"] . "</td>";
        echo "</tr>";
    }
    echo "</tbody>";
    echo "</table>";
} else {
    echo "No students found.";
}

// Close connection
$conn->close();
?>
