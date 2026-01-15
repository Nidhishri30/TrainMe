<!DOCTYPE html>
<html>
<head>
    <title>Instructor Registration</title>
    <style>
        body {
            background-color: #f0f0f0;
            font-family: Arial, sans-serif;
        }
        .container {
            background-color: #fff;
            max-width: 400px;
            padding: 20px;
            margin: 0 auto;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            color: #000000;
            font-weight: bold;
        }
        label {
            font-weight: bold;
            color: #000000;
        }
        input[type="text"],
        input[type="password"] {
            width: calc(50% - 5px); /* Adjusted width for side by side */
            padding: 10px;
            border: none;
            border-radius: 5px;
            box-sizing: border-box;
            margin-bottom: 10px;
            display: inline-block;
        }
        input[type="submit"] {
            background-color: #4CAF50; /* Green */
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            display: block;
            margin: 0 auto;
        }
        input[type="submit"]:hover {
            background-color: #45a049; /* Darker green */
        }
        .success {
            color: green;
            font-weight: bold;
            text-align: center;
        }
        .error {
            color: red;
            font-weight: bold;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Instructor Registration</h2>
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <input type="text" id="username" name="username" placeholder="Username" required>
            <input type="password" id="password" name="password" placeholder="Password" required><br><br>
            <input type="submit" value="Register">
        </form>

        <?php
        // Establish database connection
        $servername = "localhost"; // Assuming your MySQL server is on localhost
        $username = "root"; // Your MySQL username
        $password = ""; // Your MySQL password
        $database = "motor"; // Your database name

        // Create connection
        $conn = new mysqli($servername, $username, $password, $database);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Fixed username and password
        $fixed_username = "abc";
        $fixed_password = "123";

        // Process form submission
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Retrieve form data
            $username = $_POST['username'];
            $password = $_POST['password'];

            // Check if username and password match the fixed values
            if ($username === $fixed_username && $password === $fixed_password) {
                // SQL to insert data into the table
                $sql = "INSERT INTO instructor (ins_username, ins_password) VALUES (?, ?)";

                // Prepare and bind parameters
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ss", $username, $password);

                // Execute the statement
                if ($stmt->execute()) {
                    echo "<div class='success'>Registration successful!</div>";
                    // Redirect to another page
                    header("Location: instructor1.html");
                    exit(); // Ensure subsequent code is not executed after redirection
                } else {
                    echo "<div class='error'>Error: " . $sql . "<br>" . $conn->error . "</div>";
                }

                // Close statement
                $stmt->close();
            } else {
                echo "<div class='error'>Invalid username or password.</div>";
            }
        }

        // Close connection
        $conn->close();
        ?>
    </div>
</body>
</html>
