<?php

session_start();
include '../functions.php';

$passed = 0;
$total = 0;

//Counts passed vs. no passed tests - Helper Function run_test
function run_test($result, $name) {
    global $passed, $total;
    $total++;
    if ($result) {
        echo "<span style ='color:green;'>PASSED: </span> $name<br>";
        $passed++;
    } else {
        echo "<span style ='color:red;'>FAILED: </span> $name<br>";
    }
}

//Tests for Strong Password
echo "<h2>Strong Password Tests</h2>";

run_test(strong_password("Aa1!aaaa") === true, "strong_password valid");
run_test(strong_password("Aa1!") === false, "strong_password too short");
run_test(strong_password("aa1!aaaa") === false, "strong_password no uppercase");
run_test(strong_password("Aa!aaaa") === false, "strong_password no number");
run_test(strong_password("Aa1aaaaa") === false, "strong_password no special char");

echo "<hr>";

//Tests for Role Check
echo "<h2>Role Check Tests</h2>";

$_SESSION['role_id'] = 1;
run_test(role_check_student() === true, "role_check_student true");

$_SESSION['role_id'] = 2;
run_test(role_check_student() === false, "role_check_student false");


$_SESSION['role_id'] = 2;
run_test(role_check_professor() === true, "role_check_professor true");

$_SESSION['role_id'] = 1;
run_test(role_check_professor() === false, "role_check_professor false");

echo "<hr>";

//Tests for Empty Fields - Registration
echo "<h2>Empty Fields Tests</h2>";

run_test(is_empty_registration("", "a@b.com", "Pass1!", "CODE") === true, "Empty fields detected");
run_test(is_empty_registration("user", "a@b.com", "Pass1!", "CODE") === false, "No empty fields");

echo "<hr>";

//Tests for Correct Registration Code
echo "<h2>Correct Registration Code Tests</h2>";

run_test(valid_registration_code(1, "STUD2025") === true, "Valid student code");
run_test(valid_registration_code(1, "WRONG") === false, "Invalid student code");
run_test(valid_registration_code(2, "PROF2025") === true, "Valid professor code");
run_test(valid_registration_code(2, "WRONG") === false, "Invalid professor code");

echo "<hr>";

//Tests for Valid Email
echo "<h2>Valid Email Tests</h2>";

run_test(valid_email("test@example.com") === true, "Valid email");
run_test(valid_email("test@@example") === false, "Invalid email");

echo "<hr>";

//Tests for Valid File Type (PDF)
echo "<h2>Valid File Type Tests</h2>";

run_test(is_pdf('application/pdf') === true, "PDF MIME valid");
run_test(is_pdf('image/png') === false, "PDF MIME invalid");

echo "<hr>";

//Tests for Grade
echo "<h2>Grade Tests</h2>";

run_test(normalize_grade(-5) === 0, "Grade lower bound");
run_test(normalize_grade(156) === 100, "Grade upper bound");
run_test(normalize_grade(85) === 85, "Grade normal value");

echo "<hr>";

//Print passed vs. no passed tests
echo "<br><strong>Score: $passed / $total</strong>";


?>