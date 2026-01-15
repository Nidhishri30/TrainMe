<?php
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $time_slot = $_POST['time_slot'];
    $instructor_id = $_POST['instructor'];

    // Validate form data (you may add more validation as needed)
    if (empty($time_slot) || empty($instructor_id)) {
        echo "Please select both time slot and instructor.";
    } else {
        // Database connection
        $servername = "localhost";
        $username = "root";
        $password = "";
        $database = "motor";

        // Create connection
        $conn = new mysqli($servername, $username, $password, $database);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Prepare SQL query to insert into the table
        $sql = "INSERT INTO assigned_instructors (instructor_id, time_slot) VALUES ('$instructor_id', '$time_slot')";

        if ($conn->query($sql) === TRUE) {
            echo "Instructor assigned successfully.";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }

        // Close connection
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign Instructor</title>
</head>
<body>
    <h2>Assign Instructor</h2>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <label for="time_slot">Time Slot:</label>
        <select id="time_slot" name="time_slot" required>
            <option value="">Select Time Slot</option>
            <option value="9-12">9:00 AM - 12:00 PM</option>
            <option value="2-5">2:00 PM - 5:00 PM</option>
        </select><br><br>

        <label for="instructor">Instructor:</label>
        <select id="instructor" name="instructor" required>
            <option value="">Select Instructor</option>
            <?php
            // Fetch instructors from the database
            $conn = new mysqli($servername, $username, $password, $database);
            $sql = "SELECT * FROM instructors";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<option value='" . $row["instructor_id"] . "'>" . $row["instructor_name"] . "</option>";
                }
            }
            ?>
        </select><br><br>

        <input type="submit" value="Assign">
    </form>
</body>
</html>
