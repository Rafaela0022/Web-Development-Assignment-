<?php 

//Login Check
function check_login(){
    if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}
}


//Role Check
function role_check_professor(){
    return (isset($_SESSION['role_id']) && $_SESSION['role_id'] == 2);
}

function role_check_student(){
    return (isset($_SESSION['role_id']) && $_SESSION['role_id'] == 1);
}

//Empty Fields - Registration
function is_empty_registration($username, $email, $password, $secretCode) {
    return empty($username) || empty($email) || empty($password) || empty($secretCode);
}


//Valid Registration Code
function valid_registration_code($role_id, $secretCode) {
    $roleCodes = [
        1 => 'STUD2025',
        2 => 'PROF2025'
    ];

    return isset($roleCodes[$role_id]) && $roleCodes[$role_id] === $secretCode;
}


//Valid Email
function valid_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

            

//Password
function strong_password($password){
    if(strlen($password) < 8){
        return false;
    }

    if(!preg_match('/[A-Z]/', $password)){
        return false;
    }
    if(!preg_match('/[a-z]/', $password)){
        return false;
    }
    if(!preg_match('/[0-9]/', $password)){
        return false;
    }
    if(!preg_match('/[\W]/', $password)){
        return false;
    }

    return true;
}


//Require Professor
function require_professor(){
    if(!role_check_professor()){
        die("Forbidden Action");
    }
}


//Require Student
function require_student(){
    if(!role_check_student()){
        die("Forbidden Action");
    }
}


//Required File Type - PDF
function is_pdf($mime) {
    return $mime === 'application/pdf';
}


//Checks Grade
function normalize_grade($grade) {
    if ($grade < 0) {
        return 0;
    }
    elseif ($grade > 100){
        return 100;
    }else{
    return $grade;
}
}


?>