<?php

session_start();
include 'registrationConfig.php';
include 'functions.php';

check_login();
require_professor();

$professor_id = $_SESSION['id'];


//Messages
$message = "";
if(isset($_SESSION['message'])){
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}



//Create Courses
if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['action'])){

    $name = trim($_POST['course_name']);
    $description = trim($_POST['course_description']);
  
    if($_POST['action'] === "create"){

    if(empty($name)){
        $_SESSION['message'] = "Course name is required.";
    }
    else{
        $stmt = $conn -> prepare("INSERT INTO courses (course_name, course_description, professor_id) VALUES (?, ?, ?)");
        $stmt -> bind_param("ssi", $name, $description, $professor_id);
        if($stmt -> execute()){
            $_SESSION['message'] = "Course created successfully!";
        }
        else{
            $_SESSION['message'] = "Database error: " . $stmt->error;
        }
    }
    header("Location: professor_courses.php");
            exit;
}
//Edit - Save Changes
elseif($_POST['action'] === "edit"){

    $edit_id = (int)($_POST['edit_id']);
    
    if(empty($name)){
        $_SESSION['message'] = "Course name cannot be empty.";
    }else{
        $stmt = $conn->prepare("UPDATE courses 
                                SET course_name = ?, course_description = ? 
                                WHERE id = ? AND professor_id = ?");
        $stmt -> bind_param("ssii", $name, $description, $edit_id, $professor_id);
        if($stmt->execute()){
            $_SESSION['message'] = "Course updated successfully!";
        }
        else{
            $_SESSION['message'] = "Database error: " . $stmt->error;
        }
    }
     header('Location: professor_courses.php');
            exit;
    
}
}

//Delete Courses
if (isset($_GET['delete_id'])){

    $delete_id = (int)($_GET['delete_id']);

    $stmt = $conn->prepare("DELETE 
                            FROM courses 
                            WHERE id = ? AND professor_id = ?");
    $stmt -> bind_param("ii", $delete_id, $professor_id);

    if($stmt ->execute()){
        $_SESSION['message'] = "Course deleted successfully!";
    }
    else{
        $_SESSION['message'] = "Database error: " . $stmt->error;
    }
    header("Location: professor_courses.php");
        exit;
}


//Edit Courses From Profile
$edit_course = null;

if(isset($_GET['edit_id'])){
    $edit_id = (int)($_GET['edit_id']);
    $stmt = $conn->prepare("SELECT id, course_name, course_description
                            FROM courses 
                            WHERE id = ? AND professor_id = ?");
    $stmt -> bind_param("ii", $edit_id, $professor_id);
    $stmt-> execute();
    $result = $stmt -> get_result();
    $edit_course = $result -> fetch_assoc();
   
}


//Fetch Courses
$stmt = $conn-> prepare("SELECT id, course_name, course_description 
                              FROM courses 
                              WHERE professor_id = ?");
$stmt-> bind_param("i", $professor_id);
$stmt-> execute();
$result = $stmt-> get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Professor's Courses | CyberTech University</title>
    <link rel="stylesheet" href="dashboard.css">
</head>

<body class="dashboard-body">


<!--Sidebar-->
<div class="sidebar">
    <p>Welcome, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></p>

    <hr>

    <nav >

        <a href="dashboard.php" id = "main-button" >Dashboard</a>
        
        <a href="professor_courses.php" class="active">Courses</a>
        <a href="professor_assignments.php">Assignments</a>
        <a href="main.php" id = "main-button">Explore Main page</a>

        <br><br>
        
        <a href="logout.php" >Logout</a>
    </nav>
</div>

<div class="content">
    <!--Courses management-->
    <header>
        <h1>Course Management</h1>
    </header>

    <?php if ($message): ?>
        <div class="alert"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <div class="form-container">

        <h2 style="margin-bottom: 20px;"><?= $edit_course ? 'Edit Course' : 'Create New Course' ?></h2>

        <form method="post" class="glass-form">
            <input type="hidden" name="action" value="<?= $edit_course ? 'edit' : 'create' ?>">

            <?php if($edit_course): ?>
                <input type="hidden" name="edit_id" value="<?= $edit_course['id'] ?>">
            <?php endif; ?>

            <div class="input-group">
                <label>Course Name</label>
                <input type="text" name="course_name" value="<?= $edit_course ? htmlspecialchars($edit_course['course_name']) : '' ?>" required>
            </div>

            <div class="input-group">
                <label>Description</label>
                <textarea name="course_description" rows="4"><?= $edit_course ? htmlspecialchars($edit_course['course_description']) : '' ?></textarea>
            </div>

            <div class="form-buttons">
                <button type="submit" class="main-btn"><?= $edit_course ? 'Save Changes' : 'Create Course' ?></button>
                <?php if($edit_course): ?>
                    <a href="professor_courses.php" class="main-btn">Cancel</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <h2 style="margin-top: 40px; margin-bottom: 40px; color: #101b37;">My Courses</h2>

    <div class="courses-grid">
        <?php if($result->num_rows > 0): ?>
            <?php while ($course = $result->fetch_assoc()): ?>
                
                <div class="course-card">
                    <h3><?= htmlspecialchars($course['course_name']) ?></h3>
                    <p><?= htmlspecialchars($course['course_description']) ?></p>
                    
                    <div class="card-actions">
                            <a href="assign_students.php?course_id=<?= $course['id'] ?>" class="action-link">Students</a>
                            <a href="professor_courses.php?edit_id=<?= $course['id'] ?>" class="action-link edit">Edit</a>
                            <a href="professor_courses.php?delete_id=<?= $course['id'] ?>" class="action-link delete" onclick="return confirm('Are you sure you want to delete this course?')">Delete</a>
                            
                            <a href="professor_assignments.php?course_id=<?= $course['id'] ?>" class="main-btn">View Assignments</a>

                            
                        

                    </div>

                     
                </div>

            <?php endwhile; ?>
        <?php else: ?>

            <p class="empty-msg">No courses found.</p>

        <?php endif; ?>
    </div>
</div>
    
</body>
</html>