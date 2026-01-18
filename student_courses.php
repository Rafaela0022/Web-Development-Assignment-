<?php

session_start();
include 'registrationConfig.php';
include 'functions.php';

check_login();
require_student();

$student_id = $_SESSION['id'];



//Fetch enrolled courses
$stmt = $conn -> prepare(" SELECT c.id, c.course_name, c.course_description
                            FROM courses c
                            JOIN student_courses sc ON c.id = sc.course_id
                            WHERE sc.student_id = ?");

$stmt -> bind_param("i", $student_id);
$stmt -> execute();
$result = $stmt -> get_result();


            
?>
        
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student's Courses | CyberTech University</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body class="dashboard-body">


<!--Sidebar-->
<div class="sidebar">
    <p>Welcome, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></p>

    <hr>

    <nav>
        <a href="dashboard.php" id = "main-button">Dashboard</a>
        <a href="student_courses.php" class="active">My Courses</a>
        <a href="student_assignments.php"  > My Assignments</a>
        
        
        

        <a href="main.php" id = "main-button">Explore Main page</a>

        <br><br>
      
        <a href="logout.php" >Logout</a>
        
    </nav>
</div>


<!--View All Courses-->
<div class="content">

    <header>
        <h1>My Courses</h1>
    </header>

    <div class="courses-grid">
        <?php if($result->num_rows > 0): ?>
            <?php while ($course = $result->fetch_assoc()): ?>
                
                <div class="course-card">
                    <h3><?= htmlspecialchars($course['course_name']) ?></h3>
                    <p><?= htmlspecialchars($course['course_description']) ?></p>
                    <a href="student_assignments.php?course_id=<?= $course['id'] ?>" class="main-btn">View Assignments</a>
                </div>
            

            <?php endwhile; ?>
        <?php else: ?>

            <p class="empty-msg">No courses found.</p>

        <?php endif; ?>
    </div>
</div>
                    
</body>
</html>