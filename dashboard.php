<?php

session_start();
include 'registrationConfig.php';
include 'functions.php';

check_login();


$user_id = $_SESSION['id'];
$username = $_SESSION['username'];



//Fetch courses based on role

// Student
if (role_check_student()) {
    $stmt = $conn->prepare("
        SELECT c.id, c.course_name, c.course_description
        FROM courses c
        JOIN student_courses sc ON c.id = sc.course_id
        WHERE sc.student_id = ?
    ");
    $stmt->bind_param("i", $user_id);
}

// Professor
elseif (role_check_professor()) {
    $stmt = $conn->prepare("
        SELECT id, course_name, course_description
        FROM courses
        WHERE professor_id = ?
    ");
    $stmt->bind_param("i", $user_id);
}

else {
    die("Forbidden Action");
}

$stmt->execute();
$result = $stmt->get_result();

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | CyberTech University</title>
    <link rel="stylesheet" href="dashboard.css">
</head>

<body class = "dashboard-body">
 <!--Sidebar-->
<div class = "sidebar">
       <p>Welcome, <strong><?= htmlspecialchars($username) ?></strong></p>

       <hr>

        <nav>
            <a href="dashboard.php" id = "main-button" class="active">Dashboard</a>
           
            <!--Professor-->
            <?php if (role_check_professor()): ?>
            <a href="professor_courses.php">Courses</a>
            <a href="professor_assignments.php">Assignments</a>

       <!--Student-->
        <?php elseif (role_check_student()): ?>
            <a href="student_courses.php">My Courses</a>
            <a href="student_assignments.php">My Assignments</a>
        <?php endif; ?>
        

        <a href="main.php" id = "main-button">Explore Main page</a>

        <br><br>

        <a href="logout.php" >Logout</a>

        </nav>
</div>

        <div class = "content">
            <header> 
                <h1>My Courses</h1>
            </header>

        

<div class = "courses">
<?php if ($result->num_rows > 0): ?>
    
        <?php while ($course = $result->fetch_assoc()): ?>
            
                <div class = "course-card">

                <h3><strong><?= htmlspecialchars($course['course_name']) ?></strong></h3><br>
                <p><?= htmlspecialchars($course['course_description']) ?></p><br><br>


                <?php if (role_check_student()): ?>
                    <a href="student_courses.php?course_id=<?= $course['id'] ?>" class="main-btn">View courses</a>
                <?php elseif (role_check_professor()): ?>
                <a href="professor_courses.php?course_id=<?= $course['id'] ?>" class="main-btn">
                    View courses
                    
                </a>
                <?php endif; ?>

                

                </div>
            
            
        <?php endwhile; ?>
    
        <?php else: ?>
            <p id = "no-courses-found">No courses found.</p>
        <?php endif; ?>

</div>
</div>

</body>
</html>