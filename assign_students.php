<?php 

session_start();
include "registrationConfig.php";
include "functions.php";

check_login();
require_professor();



$professor_id = $_SESSION['id'];
$course_id = (int) ($_GET['course_id'] ?? 0);

//Messages
$message = "";
if(isset($_SESSION['message'])){
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}


//Check if it's professor's course
$stmt = $conn -> prepare("SELECT id 
                          FROM courses 
                          WHERE id = ? AND professor_id = ?");
$stmt-> bind_param("ii", $course_id, $professor_id);
$stmt-> execute();
$result_check = $stmt -> get_result();

if($result_check -> num_rows === 0){
    die("Forbidden Action");
}



//Assign student
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['student_id'])){
    $student_id = (int)($_POST['student_id']);

    //Check if student is already submitted
    $check = $conn->prepare("SELECT * FROM student_courses 
                             WHERE student_id = ? AND course_id = ?");
    $check -> bind_param("ii", $student_id, $course_id);
    $check->execute();
    $result_check = $check ->get_result();

    if($result_check->num_rows > 0){
        $_SESSION['message'] = "This student is already assigned to this course.";
        
    }
    else{

        $stmt_insert = $conn-> prepare("INSERT INTO student_courses (student_id, course_id) VALUES (?, ?)");
        $stmt_insert-> bind_param("ii", $student_id, $course_id);
         if($stmt_insert->execute()){
        $_SESSION['message'] = "Student assigned successfully!";
         }
         else{
            $_SESSION['message'] = "Database error: " . $stmt_insert->error;
         }
    }
    header("Location: assign_students.php?course_id=" . $course_id);
    exit;
}


//Fetch all students
$result_students = $conn-> query("SELECT id, username 
                                  FROM registrations WHERE role_id = 1");


//Already assigned students
$assigned = $conn->prepare("SELECT r.id, r.username 
                            FROM registrations r 
                            JOIN student_courses sc ON r.id = sc.student_id 
                            WHERE sc.course_id = ?");
$assigned -> bind_param("i", $course_id);
$assigned-> execute();
$result_assigned = $assigned-> get_result();


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign Students | CyberTech University</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body class="dashboard-body">

<div class="sidebar">
    <p>Welcome, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></p>

    <hr>
   <!-- Sidebar-->
    <nav>
        <a href="dashboard.php" id = "main-button" >Dashboard</a>
        <a href="professor_courses.php" class="active">Courses</a>
        <a href="professor_assignments.php">Assignments</a>
        <a href="main.php" id = "main-button">Explore Main page</a>

        <br><br>
        
        <a href="logout.php">Logout</a>
    </nav>
</div>

<div class="content">
     
    <!-- Assign Students-->
    <header>
        <h1>Assign Students to Course</h1>
    </header>

    <?php if($message): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <div class="form-container">
        <h3>Enroll New Student</h3>
    <form method="post" class="glass-form">
<div class="input-group">
        <label>Select Student:</label>
        <select name ="student_id" required>

            <?php while($student = $result_students -> fetch_assoc()): ?>
                <option value = "<?= $student['id'] ?>"><?= htmlspecialchars($student['username']) ?> </option>
            <?php endwhile; ?>

        </select>
            </div>
            <div class="form-buttons">
        <button type ="submit" class="main-btn" style="font-family:''Segoe UI', Tahoma, Geneva, Verdana, sans-serif">Assign Student</button>
        <a href="professor_courses.php" class="main-btn">Cancel</a>
            </div>

    </form>
            </div>
           <!-- List with enrolled students-->
            <h2 style="colore:#101b37; margin-top: 30px; ">Assigned Students </h2>
        <div style="margin-top: 20px;">
            <?php if($result_assigned->num_rows > 0): ?>
                
                <ul claas="assignment-list">
                    <?php while($student = $result_assigned->fetch_assoc()): ?>
                        <li class="assignment-item"><?= htmlspecialchars($student['username']) ?></li>
                    <?php endwhile; ?>
                </ul>

            <?php else: ?>
                <p>No students assigned yet.</p>

            <?php endif; ?>
        <div style="margin-top: 30px;">
            <a href="professor_courses.php" class="main-btn"> Back to Courses</a>
    </div>
    </div>
</body>
</html>