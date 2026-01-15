<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instructor Login</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .header {
            position: absolute;
            top: 20px;
            left: 20px;
        }

        .back-btn {
            background-color: #fff;
            color: #667eea;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 14px;
            font-weight: bold;
        }

        .back-btn:hover {
            background-color: #f0f0f0;
            transform: translateX(-3px);
        }

        .container {
            max-width: 450px;
            width: 100%;
            background-color: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 28px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            color: #555;
            font-size: 14px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
        }

        button[type="submit"] {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
            transition: transform 0.2s;
        }

        button[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .error-message {
            color: #d32f2f;
            font-size: 14px;
            margin-top: 10px;
            padding: 10px;
            background-color: #ffebee;
            border-radius: 5px;
            text-align: center;
        }

        @media screen and (max-width: 480px) {
            .header {
                position: static;
                margin-bottom: 20px;
                width: 100%;
            }

            .back-btn {
                width: 100%;
            }

            .container {
                padding: 20px;
                margin-top: 20px;
            }

            h1 {
                font-size: 22px;
                margin-bottom: 20px;
            }

            input[type="text"],
            input[type="password"] {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="index.html" class="back-btn">← Back to Home</a>
    </div>

    <div class="container">
        <h1>Instructor Login</h1>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit">Login</button>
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
                echo "<div class='error-message'>❌ Connection failed. Please try again later.</div>";
            } else {
                // Retrieve data from form
                $entered_username = htmlspecialchars($_POST['username']);
                $entered_password = htmlspecialchars($_POST['password']);

                // Check if entered username and password are provided
                if ($entered_username != '' && $entered_password != '') {
                    // Prepare SQL query to check credentials
                    $sql = "SELECT admin_id, role, password FROM `admin` WHERE username='" . $conn->real_escape_string($entered_username) . "'";
                    $result = $conn->query($sql);

                    if ($result && $result->num_rows > 0) {
                        $row = $result->fetch_assoc();
                        // Verify password
                        if (password_verify($entered_password, $row['password'])) {
                            // Only instructors can login here
                            if($row['role'] == 'instructor') {
                                // Redirect to the instructor dashboard page
                                header("Location: instructor_dashboard.php?id=" . htmlspecialchars($row['admin_id']));
                                exit();
                            } else {
                                echo "<div class='error-message'>❌ Instructors only. Please use the admin portal.</div>";
                            }
                        } else {
                            echo "<div class='error-message'>❌ Invalid username or password.</div>";
                        }
                    } else {
                        echo "<div class='error-message'>❌ Invalid username or password.</div>";
                    }
                } else {
                    echo "<div class='error-message'>⚠️ Please enter both username and password.</div>";
                }

                // Close connection
                $conn->close();
            }
        }

            // Check if entered username and password match the fixed values
            if ($entered_username != '' && $entered_password != '') {
                // Prepare SQL query to insert data into database
                $sql = "SELECT admin_id,role,password FROM `admin` where username='".$entered_username."'";
                $result = $conn->query($sql);
                $row = $result->fetch_assoc();

                if ($result->num_rows > 0 && password_verify($entered_password, $row['password'])) {

                    if($row['role'] == 'admin')
                    {
                        // Redirect to the dashboard page
                        header("Location: dashboard.php");
                        exit();
                    } else {
                        // Redirect to the dashboard page
                        header("Location: instructor_dashboard.php?id=".$row['admin_id']);
                        exit();
                    }
                } else {
                    echo "Enter Valid USername or Password";
                }
            } else {
                echo "Enter username and password!";
            }

            // Close connection
            $conn->close();
        }
        ?>
    </div>
</body>
</html>
