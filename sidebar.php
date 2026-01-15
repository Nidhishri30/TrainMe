 
 <style>
      .sidebar {
            height: 100%;
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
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
            margin-left: 250px;
            padding: 20px;
        }
 </style>
 <div class="sidebar">
        <a href="#">Dashboard</a>
        <a href="studentdetails.php">Students</a>
        <a href="course.php">Courses</a>
        <a href="payment.php">Payments</a> 
        <a href="add_instructor.php">Add Instructor</a> 
        <a href="add_class.php">Add Course time</a> 
    </div>