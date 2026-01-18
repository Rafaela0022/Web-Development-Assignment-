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


//Create - Edit Assignment
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assignment_name'])){
        $name = trim($_POST['assignment_name']);
        $course_id = isset($_POST['course_id']) ? (int)($_POST['course_id']) : 0;


        //Edit Assignment
        if(!empty($name)){
            if(isset($_POST['edit_assignment_id'])){
                $aid = (int)($_POST['edit_assignment_id']);
                $stmt = $conn->prepare("UPDATE assignments 
                                        SET assignment_name=? 
                                        WHERE id=? AND professor_id=?");
                $stmt->bind_param("sii", $name, $aid, $professor_id);

                if($stmt->execute()){
                    $_SESSION['message'] = "Assignment updated successfully!";
                }
                else{
                    $_SESSION['message'] = "Database error: " . $stmt->error;
                }
            
                
            //Create New Assignment
            } else {
                    $stmt = $conn->prepare("INSERT INTO assignments (assignment_name, course_id, professor_id) VALUES (?,?,?)");
                    $stmt->bind_param("sii", $name, $course_id, $professor_id);
                
                if($stmt->execute()){
                    $_SESSION['message'] = "Assignment created successfully!";
                }
                else{
                    $_SESSION['message'] = "Database error: " . $stmt->error;
                }
        }
                header("Location: professor_assignments.php");
                exit;
            }else{
                $_SESSION['message'] = "Assignment name cannot be empty!";
                header("Location: professor_assignments.php");
                exit;
            }
        }

//Grade for Submission
if(isset($_POST['submission_id'], $_POST['grade'])){
    $submission_id = (int)($_POST['submission_id']);
    $grade = max(0, min(100, (int)($_POST['grade'])));
    $stmt = $conn->prepare("UPDATE student_submissions 
                            SET grade=? 
                            WHERE id=?");
    $stmt->bind_param("ii", $grade, $submission_id);
    $stmt->execute();

    $_SESSION['message'] = "Grade updated successfully!";
    header("Location: professor_assignments.php");
    exit;
 }

 

//Delete Assignment
if(isset($_GET['delete_assignment'])){
    $aid = (int)($_GET['delete_assignment']);
    $stmt = $conn->prepare("DELETE FROM assignments 
                            WHERE id=? AND professor_id=?");
    $stmt->bind_param("ii", $aid, $professor_id);
    $stmt->execute();
    $_SESSION['message'] = "Assignment deleted successfully!";
    header("Location: professor_assignments.php");
    exit;
    }

//Delete Student's Submission
if(isset($_GET['delete_submission'])){
    $sid = (int)($_GET['delete_submission']);

    //Check that the submission belongs to professor
    $check_stmt = $conn->prepare("SELECT s.id 
                                  FROM student_submissions s
                                  JOIN assignments a ON s.assignment_id = a.id
                                  WHERE s.id=? AND a.professor_id=?");
    $check_stmt->bind_param("ii", $sid, $professor_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if($check_result->num_rows > 0){
       //Delete submission
        $del_stmt = $conn->prepare("DELETE FROM student_submissions WHERE id=?");
        $del_stmt->bind_param("i", $sid);
        if($del_stmt->execute()){
            $_SESSION['message'] = "Student submission deleted successfully!";
        } else {
            $_SESSION['message'] = "Database error: " . $del_stmt->error;
        }
    } else {
        $_SESSION['message'] = "Forbidden Action or submission not found.";
    }

    header("Location: professor_assignments.php");
    exit;
}


// Edit Assignment
$edit_assignment = null;
    
if(isset($_GET['edit_assignment'])){
    $aid = (int)($_GET['edit_assignment']);
    $stmt = $conn->prepare("SELECT id, assignment_name 
                            FROM assignments 
                            WHERE id=? AND professor_id=?");
    $stmt->bind_param("ii", $aid, $professor_id);
    $stmt->execute();
    $edit_assignment = $stmt->get_result()->fetch_assoc();
    }


// Courses - List
$stmt_courses = $conn->prepare("SELECT id, course_name 
                                FROM courses 
                                WHERE professor_id=?");
$stmt_courses->bind_param("i", $professor_id);
$stmt_courses->execute();
$courses_result = $stmt_courses->get_result();

    
// Assignments - List
$stmt_assignments = $conn->prepare("SELECT a.id, a.assignment_name, a.course_id, c.course_name 
                                    FROM assignments a
                                    Join courses c ON a.course_id = c.id
                                    WHERE a.professor_id=?");
$stmt_assignments->bind_param("i", $professor_id);
$stmt_assignments->execute();
$assignments_result = $stmt_assignments->get_result();

    
// Submissions - List
$stmt_submissions = $conn->prepare("SELECT s.id, r.username, s.grade, a.assignment_name
                                    FROM student_submissions s
                                    JOIN assignments a ON s.assignment_id = a.id
                                    JOIN registrations r ON s.student_id = r.id
                                    WHERE a.professor_id = ?");
$stmt_submissions->bind_param("i", $professor_id);
$stmt_submissions->execute();
$submissions_result = $stmt_submissions->get_result();



?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Professor's Assignments | CyberTech University</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body class="dashboard-body">

<!--Sidebar-->
<div class="sidebar">
    <p>Welcome, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></p>

    <hr>

    <nav>
        <a href="dashboard.php" id = "main-button" >Dashboard</a>
        <a href="professor_courses.php">Courses</a>
        <a href="professor_assignments.php" class="active">Assignments</a>
        <a href="main.php" id = "main-button">Explore Main page</a>

        <br><br>
        
        <a href="logout.php" >Logout</a>

    </nav>
</div>

<div class="content">
     
    <!--Assignments Management-->
    <header>
        <h1>Assignments Management</h1>
    </header>

    <?php if ($message): ?>
        <div class="alert"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>


<div class ="form-container">
    <!-- Create/Edit Assignments -->
    <h2 style="margin-bottom: 20px;"><?= $edit_assignment ? "Edit Assignment" : "Create Assignment" ?></h2>

    <form method="post">

        <?php if($edit_assignment): ?>
            <input type="hidden" name="edit_assignment_id" value="<?= $edit_assignment['id'] ?>">
        <?php endif; ?>
       <div class = "input-group">
        <label>Assignment's Name</label>
        <input type="text" name="assignment_name" value="<?= $edit_assignment ? htmlspecialchars($edit_assignment['assignment_name']) : '' ?>" required>
        </div>

        <?php if(!$edit_assignment): ?>
            <div class ="input-group">
            <select name="course_id" required>

                <?php while($course = $courses_result->fetch_assoc()): ?>
                    <option value="<?= $course['id'] ?>"><?= htmlspecialchars($course['course_name']) ?></option>
                <?php endwhile; ?>
            </select>
                </div>

        <?php endif; ?>
<div class = "form-buttons">
        <button type="submit" class="main-btn"><?= $edit_assignment ? "Save" : "Create" ?></button>
        <?php if($edit_assignment): ?>
            <a href="professor_assignments.php" class="main-btn">Cancel</a>
        <?php endif; ?>
        </div>
    </form>
        </div>

    <hr>
<br>
    <!-- Assignments List -->
    <h2 style="color: #101b37;">Assignments</h2>
    <div class="assignment-list">
    
        <?php while($assignment = $assignments_result->fetch_assoc()): ?>
            <div class ="assignment-item">
                <div>
                <?= htmlspecialchars($assignment['assignment_name']) ?> | Course: <?= htmlspecialchars($assignment['course_name']) ?>
        </div>
        <div class = "card-actions" style="border:none; padding:0;">
                <a href="?edit_assignment=<?= $assignment['id'] ?>" class="main-btn">Edit</a>
                <a href="?delete_assignment=<?= $assignment['id'] ?>" class="main-btn" onclick="return confirm('Are you sure you want to delete this assignment?')">Delete</a>
        </div>
        </div>
        <?php endwhile; ?>
        </div>
<br>
    <hr>

    <!-- Students Submissions -->
    <h2 style="margin-top: 20px; color: #101b37;">Student Submissions</h2>
    <br>
<div class="table">
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Assignment</th>
            <th>Student</th>
            <th>File</th>
            <th>Grade</th>
            <th>Actions</th>

        </tr>

        <?php while($sub = $submissions_result->fetch_assoc()): ?>
            <tr>
                <td><?= $sub['id'] ?></td>
                <td><?= htmlspecialchars($sub['assignment_name']) ?></td>
                <td><?= htmlspecialchars($sub['username']) ?></td>
                <td>
                    <a href="download_submission.php?id=<?= $sub['id'] ?>" class="main-btn">Download PDF</a>
                </td>
                <td>
                    <form method="post" style="display:flex gap:5px; align-items:center;">
                        <input type="hidden" name="submission_id" value="<?= $sub['id'] ?>">
                        <input type="number" name="grade" value="<?= $sub['grade'] ?? '' ?>" min="0" max="100" required>
                        <button type="submit" class="btn-save">Save</button>
                    </form>
                </td>
                <td>
                    <a href="?delete_submission=<?= $sub['id'] ?>" onclick="return confirm('Are you sure you want to delete this submission?')" class="main-btn">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>
        </div>


</body>
</html>