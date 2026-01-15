<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Motor Driving School Enrollment Form</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #f0f0f0;
            font-family: Arial, sans-serif;
            padding: 20px 10px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .back-btn {
            background-color: #007bff;
            color: #fff;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.3s;
            font-size: 14px;
            display: inline-block;
            margin-bottom: 15px;
        }

        .back-btn:hover {
            background-color: #0056b3;
        }

        .container {
            background-color: skyblue;
            max-width: 500px;
            padding: 20px;
            margin: 0 auto;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #000000;
            font-weight: bold;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            color: #000000;
            display: block;
            margin-bottom: 5px;
        }

        input[type="text"],
        input[type="email"],
        input[type="date"],
        select,
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            margin-bottom: 15px;
            font-family: Arial, sans-serif;
        }

        input[type="submit"] {
            background-color: #ffffff;
            color: #ff6b6b;
            padding: 10px 30px;
            border: 1px solid #ff6b6b;
            border-radius: 5px;
            cursor: pointer;
            display: block;
            margin: 20px auto 0;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #ff6b6b;
            color: #ffffff;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .wide-textarea {
            height: 100px;
            resize: vertical;
        }

        .error {
            color: red;
            font-size: 12px;
            margin-top: -10px;
            margin-bottom: 10px;
        }

        .enrollment-success {
            text-align: center;
            color: green;
            font-size: 18px;
            font-weight: bold;
            margin-top: 20px;
            padding: 15px;
            background-color: #e8f5e9;
            border-radius: 5px;
        }

        @media screen and (max-width: 768px) {
            .container {
                max-width: 100%;
                padding: 15px;
            }

            h2 {
                font-size: 20px;
            }

            input[type="text"],
            input[type="email"],
            input[type="date"],
            select,
            textarea {
                font-size: 16px;
            }
        }

        @media screen and (max-width: 480px) {
            body {
                padding: 10px;
            }

            .container {
                padding: 10px;
            }

            h2 {
                font-size: 18px;
            }

            .back-btn {
                width: 100%;
                padding: 12px;
            }

            input[type="submit"] {
                width: 100%;
                padding: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="index.html" class="back-btn">← Back to Home</a>
    </div>

    <div class="container">
        <h2>Enrollment Form</h2>
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <div class="form-group">
                <label for="firstname">First Name:</label>
                <input type="text" id="firstname" name="firstname" required>
            </div>

            <div class="form-group">
                <label for="lastname">Last Name:</label>
                <input type="text" id="lastname" name="lastname" required>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="address">Address:</label>
                <textarea id="address" name="address" required class="wide-textarea"></textarea>
            </div>

            <div class="form-group">
                <label for="phone">Phone:</label>
                <input type="text" id="phone" name="phone" pattern="[0-9]{10}" placeholder="10 digit number" required>
            </div>

            <div class="form-group">
                <label for="dob">Date of Birth:</label>
                <input type="date" id="dob" name="dob" required>
                <span class="error" id="dobError"></span>
            </div>

            <div class="form-group">
                <label for="course">Course:</label>
                <select id="course" name="course" required>
                    <option value="">Select Course</option>
                    <?php
                    // Database connection
                    $servername = "localhost";
                    $username = "root";
                    $password = "";
                    $database = "motor";

                    // Create connection
                    $conn = new mysqli($servername, $username, $password, $database);

                    // Check connection
                    if ($conn->connect_error) {
                        // Display error in user-friendly way
                        echo "<!-- Database connection error: " . htmlspecialchars($conn->connect_error) . " -->";
                    } else {
                        // Fetch courses from the database
                        $sql = "SELECT * FROM courses";
                        $result = $conn->query($sql);

                        if ($result && $result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo "<option value='" . htmlspecialchars($row["course_name"]) . "'>" . htmlspecialchars($row["course_name"]) . "</option>";
                            }
                        }
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="coursetime">Course Time:</label>
                <select id="coursetime" name="coursetime" required>
                    <option value="">Select Time Slot</option>
                    <?php 
                        if ($conn->connect_error) {
                            echo "<!-- Database connection error -->";
                        } else {
                            // Fetch course times from the database
                            $sql = "SELECT * FROM course_time";
                            $result = $conn->query($sql);

                            if ($result && $result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    $from_time = date('H:i', strtotime($row['from_time']));
                                    $to_time = date('H:i', strtotime($row['to_time']));
                                    echo "<option value='" . htmlspecialchars($row['id']) . "'>" . htmlspecialchars($from_time) . "-" . htmlspecialchars($to_time) . "</option>";
                                }
                            }
                        }
                    ?>
                </select>
            </div>

            <input type="submit" value="Enroll">
        </form>

        <?php
        // Process form submission
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Retrieve and sanitize form data
            $firstname = htmlspecialchars($_POST['firstname']);
            $lastname = htmlspecialchars($_POST['lastname']);
            $email = htmlspecialchars($_POST['email']);
            $phone = htmlspecialchars($_POST['phone']);
            $address = htmlspecialchars($_POST['address']);
            $dob = htmlspecialchars($_POST['dob']);
            $course = htmlspecialchars($_POST['course']);
            $coursetime = htmlspecialchars($_POST['coursetime']);

            // Check if user is 18 years or older
            $dob_date = new DateTime($dob);
            $today = new DateTime();
            $age = $dob_date->diff($today)->y;
            if ($age < 18) {
                echo "<div class='error' style='background-color: #ffebee; padding: 10px; border-radius: 5px;'>You must be at least 18 years old to enroll.</div>";
            } else {
                if ($conn->connect_error) {
                    echo "<div class='error' style='background-color: #ffebee; padding: 10px; border-radius: 5px;'>Database connection failed.</div>";
                } else {
                    // Prepare SQL query with proper escaping
                    $firstname_esc = $conn->real_escape_string($firstname);
                    $lastname_esc = $conn->real_escape_string($lastname);
                    $email_esc = $conn->real_escape_string($email);
                    $phone_esc = $conn->real_escape_string($phone);
                    $address_esc = $conn->real_escape_string($address);
                    $dob_esc = $conn->real_escape_string($dob);
                    $course_esc = $conn->real_escape_string($course);
                    $coursetime_esc = $conn->real_escape_string($coursetime);

                    $sql = "INSERT INTO student (firstname, lastname, email, phone, address, dob, course, course_time_id) 
                            VALUES ('$firstname_esc', '$lastname_esc', '$email_esc', '$phone_esc', '$address_esc', '$dob_esc', '$course_esc', '$coursetime_esc')";

                    if ($conn->query($sql) === TRUE) {
                        // Send email notification
                        $subject = "Enrollment Confirmation - Alpha Motor Driving School";
                        $message = "Dear $firstname,\n\nThank you for enrolling with Alpha Motor Driving School!\n\nYour enrollment details:\nCourse: $course\nCourse Time ID: $coursetime\n\nWe will contact you soon with further details.\n\nBest regards,\nAlpha Motor Driving School";
                        $headers = "From: noreply@alphaschool.com";

                        // Send email
                        if(mail($email, $subject, $message, $headers)) {
                            echo "<div class='enrollment-success'>✓ Enrollment successful! A confirmation email has been sent to your email address.</div>";
                        } else {
                            echo "<div class='enrollment-success'>✓ Enrollment successful! (Email notification could not be sent)</div>";
                        }
                    } else {
                        echo "<div class='error' style='background-color: #ffebee; padding: 10px; border-radius: 5px;'>Error: Could not complete enrollment. Please try again.</div>";
                    }
                }
            }
        }

        // Close connection
        if (!$conn->connect_error) {
            $conn->close();
        }
        ?>
    </div>
</body>
</html>


