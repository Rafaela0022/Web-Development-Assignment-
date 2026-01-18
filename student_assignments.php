<?php

session_start();
include 'registrationConfig.php';
include 'functions.php';

check_login();
require_student();

$student_id = $_SESSION['id'];


//Messages
$message = "";
if(isset($_SESSION['message'])){
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}




//Submit Assignment
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset( $_FILES['submission_file'])){

if ($_FILES['submission_file']['size'] == 0) {
        $_SESSION['message'] = "Error: The file is empty.";
        header("Location: student_assignments.php");
        exit;
    }

    $assignment_id = (int)($_POST['assignment_id']);
   

    if(!isset($_FILES['submission_file']) || $_FILES['submission_file']['error'] !== UPLOAD_ERR_OK){
        $_SESSION['message'] = "File upload failed or no file selected. ";
        header("Location: student_assignments.php");
        exit;
    }

    $fileTemp = $_FILES['submission_file']['tmp_name'];

        //Check MIME type
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime_type = $finfo->file($fileTemp);

        if($mime_type !== 'application/pdf'){
            $_SESSION['message'] = "Only PDF files are allowed.";
            header("Location: student_assignments.php");
            exit;
        }

        //Read PDF file as binary for BLOB
        $pdfData = file_get_contents($fileTemp);

        //Check if submission exists already
        $check_stmt = $conn->prepare("SELECT id FROM student_submissions WHERE assignment_id=? AND student_id=?");
        $check_stmt->bind_param("ii", $assignment_id, $student_id);
        $check_stmt->execute();
        $result = $check_stmt->get_result();

        if($result->num_rows > 0){

        //Update existing submission
        $row = $result->fetch_assoc();
        $submission_id = $row['id'];

        $stmt = $conn->prepare("UPDATE student_submissions 
                                SET submission_file =? 
                                WHERE id = ?");
        $null = NULL;
        $stmt->bind_param("bi", $null, $submission_id);
        $stmt->send_long_data (0, $pdfData); // 0 = first parameter
        $action = "updated";
    }
     else{
            //Insert into database as BLOB
            $stmt = $conn->prepare("INSERT INTO student_submissions (assignment_id, student_id, submission_file) VALUES (?,?,?)");
            
            $null = NULL;
            $stmt-> bind_param("iib", $assignment_id, $student_id, $null);
            $stmt->send_long_data(2, $pdfData); // 2 means third parameter
            $action = "submitted";
        }

            if($stmt->execute()){
                $_SESSION['message'] = "Assignment submitted successfully!";
            }
            else{
                $_SESSION['message'] = "Database error: " . $stmt->error;
            }

            //We do REDIRECT to avoid RESUBMISSION
            header("Location: student_assignments.php");
            exit;
      
    }


//Fetch Assignments
$stmt = $conn->prepare("SELECT a.id, a.assignment_name, c.course_name, s.grade, s.id as submission_id
                        FROM assignments a
                        JOIN courses c ON a.course_id = c.id
                        JOIN student_courses sc ON c.id = sc.course_id
                        LEFT JOIN student_submissions s ON s.assignment_id = a.id AND s.student_id = ?
                        WHERE sc.student_id = ?
    ");
    $stmt->bind_param("ii", $student_id, $student_id);
    $stmt->execute();
    $assignments_result = $stmt->get_result();


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Student's Assignments | CyberTech University</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body class = "dashboard-body">


<!--Sidebar-->
<div class="sidebar">

    <p>Welcome, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></p>

    <hr>

    <nav>
        <a href="dashboard.php" id = "main-button" >Dashboard</a>
        <a href="student_courses.php">My Courses</a>
        <a href="student_assignments.php" class="active" > My Assignments</a>
        
        
        

        <a href="main.php" id = "main-button">Explore Main page</a>

        <br><br>
      
        <a href="logout.php"  >Logout</a>

    </nav>
</div>

<div class="content">
    <header> 
        <h1>My Assignments</h1>
    </header>

    <!-- Display Messages -->
    <?php if($message): ?>
        <div class="alert"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <div class="assignments-container">
    <?php if($assignments_result->num_rows > 0): ?>
        <?php while($row = $assignments_result->fetch_assoc()): ?>
            <div class="assignment-card">
            <h3><?= htmlspecialchars($row['course_name']) ?></h3>
            <p><?= htmlspecialchars($row['assignment_name']) ?></p>

            <!-- Show form to allow resubmission -->
            <form method="post" enctype="multipart/form-data" style="background: #fdfdfd; padding: 10px; border-radius: 5px;">
                <input type="hidden" name="assignment_id" value="<?= $row['id'] ?>">
                <label style="font-size: 0.8rem; color: #777;">Upload PDF Document:</label>
                <input type="file" name="submission_file" accept=".pdf, .docx, .png, .jpg, .zip" required>
                
                <button type="submit" class="main-btn"><?= $row['submission_id'] ? "Resubmit" : "Submit" ?></button>
            </form>
     
            <?php if($row['submission_id']): ?>
                <div class="grade-box">
                <p>Grade: <?= $row['grade'] ?? 'Not graded yet' ?></p>
            </div>

                
            <?php endif; ?>
        </div>
            <hr>

        <?php endwhile; ?> 
    <?php else: ?>
        <p class="empty-msg">No assignments found.</p>
    <?php endif; ?>
    </div>
    <br>

</div>

    
</body>
</html>