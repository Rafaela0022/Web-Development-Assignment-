<?php
session_start();
include 'registrationConfig.php';
include 'functions.php';

check_login();


if(!isset($_GET['id'])){
    die("No submission specified.");
}

$submission_id = (int)($_GET['id']);
$user_id = $_SESSION['id'];


//Student can download their own submission
//Professor can download any submission
if(role_check_student()){
    $stmt = $conn->prepare("SELECT submission_file
                            FROM student_submissions
                            WHERE id = ? AND student_id = ?");
    $stmt->bind_param("ii", $submission_id, $user_id);
}
else{
    $stmt = $conn->prepare("SELECT submission_file
                            FROM student_submissions 
                            WHERE id = ?");
    $stmt->bind_param("i", $submission_id);
}

$stmt->execute();
$stmt -> store_result();

if($stmt->num_rows === 0){
    die("Submission not found or access denied.");
}

$stmt->bind_result($pdfData);
$stmt->fetch();


//Send all the headers to browser
header("Content-Type: application/pdf");
header("Content-Disposition: attachment; filename=submission_$submission_id.pdf");
header("Content-Length: " . strlen($pdfData));

echo $pdfData;

$stmt->close();
$conn->close();

?>